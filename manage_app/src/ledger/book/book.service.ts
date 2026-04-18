import {
  Injectable,
  BadRequestException,
  NotFoundException,
} from '@nestjs/common';
import { InjectModel } from '@nestjs/mongoose';
import { Model, Types } from 'mongoose';
import { Book, BookDocument } from './book.schema';
import { Category, CategoryDocument } from '../category/category.schema';

@Injectable()
export class BookService {
  constructor(
    @InjectModel(Book.name)
    private readonly bookModel: Model<BookDocument>,

    @InjectModel(Category.name)
    private readonly categoryModel: Model<CategoryDocument>,
  ) {}

  // Helper: Validate ObjectId
  private validateObjectId(id: string, message = 'Invalid ID') {
    if (!Types.ObjectId.isValid(id)) {
      throw new BadRequestException(message);
    }
  }

  // Add Book
  async addBook(userId: string, body: any) {
    const title = body.title?.trim();

    if (!title) {
      throw new BadRequestException('Title is required');
    }

    const book = await this.bookModel.create({
      user_id: new Types.ObjectId(userId),
      title,
      description: body.description?.trim(),
    });

    return {
      status: 1,
      message: 'Book created successfully',
      data: book,
    };
  }

  // List Books (Paginated)
  async listBooks(userId: string, page = 1, limit = 12) {
    const skip = (page - 1) * limit;
    const filter = {
      user_id: new Types.ObjectId(userId),
      is_deleted: false,
    };

    const [data, total] = await Promise.all([
      this.bookModel
        .find(filter, { title: 1, description: 1, updatedAt: 1 })
        .sort({ updatedAt: -1 })
        .skip(skip)
        .limit(limit)
        .lean(),
      this.bookModel.countDocuments(filter),
    ]);

    return {
      status: 1,
      message: 'Books retrieved successfully',
      data,
      pagination: {
        total,
        page,
        limit,
        totalPages: Math.ceil(total / limit),
      },
    };
  }

  // Get Books with Categories
  async getBooks(userId: string, id?: string) {
    try {
      const filter: any = {
        user_id: new Types.ObjectId(userId),
        is_deleted: false,
      };

      if (id) {
        this.validateObjectId(id, 'Invalid book ID');
        filter._id = new Types.ObjectId(id);
      }

      const books = await this.bookModel
        .find(filter)
        .sort({ createdAt: -1 })
        .lean();

      if (!books.length) {
        return {
          status: 1,
          message: 'No books found',
          data: [],
        };
      }

      // Group Categories by Book
      const bookIds = books.map((b) => b._id);
      const categories = await this.categoryModel
        .find({
          book_id: { $in: bookIds },
          is_deleted: false,
        })
        .sort({ name: 1 })
        .lean();

      const categoriesByBook: Record<string, any[]> = {};
      for (const cat of categories) {
        const key = cat.book_id.toString();
        if (!categoriesByBook[key]) categoriesByBook[key] = [];
        categoriesByBook[key].push(cat);
      }

      const finalBooks = books.map((book) => ({
        ...book,
        categories: categoriesByBook[book._id.toString()] || [],
      }));

      return {
        status: 1,
        data: finalBooks,
      };
    } catch (error) {
      return {
        status: 0,
        message: error.message,
      };
    }
  }

  // Update Book
  async updateBook(userId: string, id: string, body: any) {
    this.validateObjectId(id, 'Invalid book ID');

    const updateData: any = {};
    if (body.title !== undefined) updateData.title = body.title.trim();
    if (body.description !== undefined) updateData.description = body.description.trim();

    if (!Object.keys(updateData).length) {
      throw new BadRequestException('No valid fields to update');
    }

    const book = await this.bookModel
      .findOneAndUpdate(
        {
          _id: id,
          user_id: new Types.ObjectId(userId),
          is_deleted: false,
        },
        { $set: updateData },
        { new: true, runValidators: true },
      )
      .lean();

    if (!book) {
      throw new NotFoundException('Book not found');
    }

    return {
      status: 1,
      message: 'Book updated successfully',
      data: book,
    };
  }

  // Soft Delete Book
  async deleteBook(userId: string, id: string) {
    this.validateObjectId(id, 'Invalid book ID');

    const result = await this.bookModel.updateOne(
      {
        _id: id,
        user_id: new Types.ObjectId(userId),
        is_deleted: false,
      },
      {
        $set: {
          is_deleted: true,
          updatedAt: new Date(),
        },
      },
    );

    if (!result.modifiedCount) {
      throw new NotFoundException('Book not found or already deleted');
    }

    return {
      status: 1,
      message: 'Book deleted successfully',
    };
  }

  // Get Latest Book
  async getLatestBook(userId: string) {
    const book = await this.bookModel
      .findOne(
        {
          user_id: new Types.ObjectId(userId),
          is_deleted: false,
        },
        { title: 1, description: 1, createdAt: 1 },
      )
      .sort({ createdAt: -1 })
      .lean();

    return {
      status: 1,
      data: book || null,
      message: book ? undefined : 'No book found',
    };
  }
}