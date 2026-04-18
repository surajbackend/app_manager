import {
  Injectable,
  BadRequestException,
  NotFoundException,
} from '@nestjs/common';
import { InjectModel } from '@nestjs/mongoose';
import { Category, CategoryDocument } from './category.schema';
import { Book, BookDocument } from '../book/book.schema';
import { Model, Types } from 'mongoose';

@Injectable()
export class CategoryService {
  constructor(
    @InjectModel(Category.name)
    private categoryModel: Model<CategoryDocument>,

    @InjectModel(Book.name)
    private bookModel: Model<BookDocument>,
  ) {}

  // 🔐 Common Book Check (reuse everywhere)
  private async validateBook(userId: string, bookId: string) {
    if (!Types.ObjectId.isValid(bookId)) {
      throw new BadRequestException('Invalid book ID');
    }

    const book = await this.bookModel.exists({
      _id: bookId,
      user_id: userId,
      is_deleted: false,
    });

    if (!book) {
      throw new NotFoundException('Book not found');
    }
  }

  // 📘 Add Category
  async addCategory(userId: string, bookId: string, body: any) {
    const { name } = body;

    if (!name?.trim()) {
      throw new BadRequestException('Category name is required');
    }

    await this.validateBook(userId, bookId);

    // case-insensitive check
    const existing = await this.categoryModel.findOne({
      book_id: bookId,
      name: { $regex: new RegExp(`^${name}$`, 'i') },
    }).lean();

    if (existing) {
      return {
        status: 0,
        message: 'Category already exists or deleted. Restore to reuse.',
        data: existing,
      };
    }

    const category = await this.categoryModel.create({
      book_id: bookId,
      name: name.trim(),
    });

    return {
      status: 1,
      message: 'Category added successfully',
      data: category,
    };
  }

  // 📦 Bulk Add Categories (Optimized)
  async addBulkCategories(userId: string, bookId: string, body: any) {
    const { categories } = body;

    if (!Array.isArray(categories) || !categories.length) {
      throw new BadRequestException('Categories array required');
    }

    await this.validateBook(userId, bookId);

    const cleanNames = [
      ...new Set(
        categories.map(c => (c || '').trim()).filter(Boolean),
      ),
    ];

    if (!cleanNames.length) {
      throw new BadRequestException('No valid categories');
    }

    const existing = await this.categoryModel.find({
      book_id: bookId,
      name: { $in: cleanNames },
    }).select('name');

    const existingSet = new Set(
      existing.map(c => c.name.toLowerCase()),
    );

    const toInsert = cleanNames
      .filter(n => !existingSet.has(n.toLowerCase()))
      .map(name => ({ book_id: bookId, name }));

    const inserted = toInsert.length
      ? await this.categoryModel.insertMany(toInsert)
      : [];

    return {
      status: 1,
      message: 'Bulk category processed',
      added_count: inserted.length,
      skipped_count: existing.length,
      added: inserted,
      skipped: [...existingSet],
    };
  }

  // 📗 List Categories
  async listCategories(
    userId: string,
    bookId: string,
    page?: number,
    limit?: number,
  ) {
    await this.validateBook(userId, bookId);

    const filter = { book_id: bookId, is_deleted: false };

    // no pagination
    if (!page) {
      const data = await this.categoryModel
        .find(filter)
        .sort({ createdAt: -1 })
        .lean();

      return {
        status: 1,
        message: 'Categories retrieved',
        data,
      };
    }

    const skip = (page - 1) * (limit || 10);

    const [data, total] = await Promise.all([
      this.categoryModel
        .find(filter)
        .sort({ createdAt: -1 })
        .skip(skip)
        .limit(limit || 10)
        .lean(),

      this.categoryModel.countDocuments(filter),
    ]);

    return {
      status: 1,
      message: 'Categories retrieved',
      data,
      pagination: {
        total,
        page,
        limit,
        totalPages: Math.ceil(total / (limit || 10)),
      },
    };
  }

  // ✏️ Update Category
  async updateCategory(
    userId: string,
    bookId: string,
    categoryId: string,
    body: any,
  ) {
    if (!Types.ObjectId.isValid(categoryId)) {
      throw new BadRequestException('Invalid category ID');
    }

    await this.validateBook(userId, bookId);

    const category = await this.categoryModel.findOne({
      _id: categoryId,
      book_id: bookId,
      is_deleted: false,
    });

    if (!category) {
      throw new NotFoundException('Category not found');
    }

    if (body.name?.trim()) {
      category.name = body.name.trim();
    }

    await category.save();

    return {
      status: 1,
      message: 'Category updated successfully',
      data: category,
    };
  }

  // ❌ Soft Delete (Optimized)
  async deleteCategory(
    userId: string,
    bookId: string,
    categoryId: string,
  ) {
    if (!Types.ObjectId.isValid(categoryId)) {
      throw new BadRequestException('Invalid category ID');
    }

    await this.validateBook(userId, bookId);

    const result = await this.categoryModel.updateOne(
      {
        _id: categoryId,
        book_id: bookId,
        is_deleted: false,
      },
      { $set: { is_deleted: true } },
    );

    if (!result.modifiedCount) {
      throw new NotFoundException('Category not found');
    }

    return {
      status: 1,
      message: 'Category deleted successfully',
    };
  }

  // 🔄 Get Deleted Categories
  async getDeletedCategories(userId: string, bookId: string) {
    await this.validateBook(userId, bookId);

    const data = await this.categoryModel
      .find({ book_id: bookId, is_deleted: true })
      .sort({ createdAt: -1 })
      .lean();

    return {
      status: 1,
      data,
    };
  }

  // 🔄 Restore Categories (🔥 Fully Optimized)
  async restoreCategories(
    userId: string,
    bookId: string,
    body: any,
  ) {
    const { categories } = body;

    if (!Array.isArray(categories) || !categories.length) {
      throw new BadRequestException('Categories array required');
    }

    await this.validateBook(userId, bookId);

    const validIds = categories.filter(id =>
      Types.ObjectId.isValid(id),
    );

    const existing = await this.categoryModel.find({
      _id: { $in: validIds },
      book_id: bookId,
      is_deleted: true,
    }).select('_id');

    const existingIds = existing.map(c => c._id.toString());

    if (existingIds.length) {
      await this.categoryModel.updateMany(
        { _id: { $in: existingIds } },
        { $set: { is_deleted: false } },
      );
    }

    const notFound = validIds.filter(
      id => !existingIds.includes(id),
    );

    return {
      status: 1,
      message: 'Categories restored successfully',
      restored_count: existingIds.length,
      not_found_count: notFound.length,
      restored: existingIds,
      not_found: notFound,
    };
  }
}