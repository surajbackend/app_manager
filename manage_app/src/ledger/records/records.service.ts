import {
  Injectable,
  BadRequestException,
  NotFoundException,
} from '@nestjs/common';
import mongoose from 'mongoose';
import { InjectModel } from '@nestjs/mongoose';
import { Model } from 'mongoose';
import { encrypt, decrypt } from 'src/helpers/crypto.helper';

@Injectable()
export class RecordsService {
  constructor(
    @InjectModel('Record') private recordModel: Model<any>,
    @InjectModel('Book') private bookModel: Model<any>,
    @InjectModel('Category') private categoryModel: Model<any>,
  ) {}

  // ✅ ADD RECORD
  async addRecord(bookId: string, body: any, user: any) {
    try {
      const { category_id, type, amount, date, remarks } = body;

      if (!mongoose.Types.ObjectId.isValid(bookId)) {
        throw new BadRequestException('Invalid book ID');
      }

      const book = await this.bookModel.findOne({
        _id: bookId,
        user_id: user.id,
        is_deleted: false,
      });

      if (!book) throw new NotFoundException('Book not found');

      if (category_id) {
        if (!mongoose.Types.ObjectId.isValid(category_id)) {
          throw new BadRequestException('Invalid category ID');
        }

        const category = await this.categoryModel.findOne({
          _id: category_id,
          book_id: bookId,
          is_deleted: false,
        });

        if (!category) throw new NotFoundException('Category not found');
      }

      if (!['in', 'out'].includes(type)) {
        throw new BadRequestException("Type must be 'in' or 'out'");
      }

      if (!amount || amount <= 0) {
        throw new BadRequestException('Amount must be greater than 0');
      }

      const record = await this.recordModel.create({
        book_id: bookId,
        category_id: category_id || null,
        type,
        amount: encrypt(amount.toString()),
        date: date || Date.now(),
        remarks: remarks || '',
      });

      await this.bookModel.findByIdAndUpdate(bookId, {
        updatedAt: Date.now(),
      });

      return {
        status: 1,
        message: 'Record added successfully',
        data: record,
      };
    } catch (error) {
      throw error;
    }
  }

  // ✅ LIST RECORDS
  async listRecords(bookId: string, query: any, user: any) {
    try {
      const { page, limit = 10, category_id, type, from, to, remarks } = query;
      
      if (!mongoose.Types.ObjectId.isValid(bookId)) {
        throw new BadRequestException('Invalid book ID');
      }

      const book = await this.bookModel.findOne({
        _id: bookId,
        user_id: user.id,
        is_deleted: false,
      });

      if (!book) throw new NotFoundException('Book not found');

      const filter: any = {
        book_id: book._id,
        is_deleted: false,
      };

      if (category_id && mongoose.Types.ObjectId.isValid(category_id)) {
        filter.category_id = new mongoose.Types.ObjectId(category_id);
      }

      if (type) filter.type = type;

      if (from || to) {
        filter.date = {};
        if (from) filter.date.$gte = new Date(from);
        if (to) filter.date.$lte = new Date(to);
      }

      if (remarks) {
        filter.remarks = { $regex: remarks, $options: 'i' };
      }

      let records = await this.recordModel
        .find(filter)
        .populate('category_id', 'name')
        .sort({ date: -1 })
        .lean(); // ⚡ performance

      // decrypt
      records = records.map((r: any) => ({
        ...r,
        amount: parseFloat(decrypt(r.amount)),
      }));

      // pagination
      let paginated = [...records];
      if (page) {
        const skip = (page - 1) * limit;
        paginated = records.slice(skip, skip + Number(limit));
      }

      // totals
      let totalIncome = 0,
        totalExpense = 0;

      records.forEach((r) => {
        if (r.type === 'in') totalIncome += r.amount;
        if (r.type === 'out') totalExpense += r.amount;
      });

      return {
        status: 1,
        data: paginated,
        totals: {
          totalIncome,
          totalExpense,
          netBalance: totalIncome - totalExpense,
        },
      };
    } catch (error) {
      throw error;
    }
  }

  // ✅ UPDATE
  async updateRecord(
    bookId: string,
    recordId: string,
    body: any,
    user: any,
  ) {
    try {
      if (
        !mongoose.Types.ObjectId.isValid(bookId) ||
        !mongoose.Types.ObjectId.isValid(recordId)
      ) {
        throw new BadRequestException('Invalid ID');
      }

      const record = await this.recordModel.findOne({
        _id: recordId,
        book_id: bookId,
        is_deleted: false,
      });

      if (!record) throw new NotFoundException('Record not found');

      if (body.amount) record.amount = encrypt(body.amount);
      if (body.type) record.type = body.type;
      if (body.remarks !== undefined) record.remarks = body.remarks;

      await record.save();

      return { status: 1, message: 'Updated successfully', data: record };
    } catch (error) {
      throw error;
    }
  }

  // ✅ DELETE (SOFT)
  async deleteRecord(bookId: string, recordId: string, user: any) {
    try {
      const record = await this.recordModel.findOne({
        _id: recordId,
        book_id: bookId,
        is_deleted: false,
      });

      if (!record) throw new NotFoundException('Record not found');

      record.is_deleted = true;
      await record.save();

      return { status: 1, message: 'Deleted successfully' };
    } catch (error) {
      throw error;
    }
  }
}