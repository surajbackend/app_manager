import { Module } from '@nestjs/common';
import { MongooseModule } from '@nestjs/mongoose';

import { BookService } from './book.service';
import { BookController } from './book.controller';

import { Book, BookSchema } from './book.schema';
import { Category, CategorySchema } from '../category/category.schema';

@Module({
  imports: [
    MongooseModule.forFeature([
      { name: Book.name, schema: BookSchema },         // ✅ REQUIRED
      { name: Category.name, schema: CategorySchema }, // ✅ FIX (IMPORTANT)
    ]),
  ],
  controllers: [BookController],
  providers: [BookService],
})
export class BookModule {}