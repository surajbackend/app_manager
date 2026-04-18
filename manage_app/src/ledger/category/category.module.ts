import { Module } from '@nestjs/common';
import { MongooseModule } from '@nestjs/mongoose';

import { CategoryService } from './category.service';
import { CategoryController } from './category.controller';

import { Category, CategorySchema } from './category.schema';
import { Book, BookSchema } from '../book/book.schema';

@Module({
  imports: [
    MongooseModule.forFeature([
      { name: Category.name, schema: CategorySchema }, // ✅ FIX
      { name: Book.name, schema: BookSchema },         // ✅ FIX
    ]),
  ],
  controllers: [CategoryController],
  providers: [CategoryService],
})
export class CategoryModule {}