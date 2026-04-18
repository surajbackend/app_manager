import {
  Controller,
  Post,
  Get,
  Put,
  Delete,
  Body,
  Param,
  Query,
  Req,
} from '@nestjs/common';
import { CategoryService } from './category.service';

@Controller('books/:bookId/categories')
export class CategoryController {
  constructor(private readonly categoryService: CategoryService) {}

  // 📘 Add Category
  @Post()
  addCategory(
    @Req() req,
    @Param('bookId') bookId: string,
    @Body() body: any,
  ) {
    return this.categoryService.addCategory(
      req.user.id,
      bookId,
      body,
    );
  }

  // 📦 Bulk Add Categories
  @Post('bulk')
  addBulk(
    @Req() req,
    @Param('bookId') bookId: string,
    @Body() body: any,
  ) {
    return this.categoryService.addBulkCategories(
      req.user.id,
      bookId,
      body,
    );
  }

  // 📗 List Categories (with optional pagination)
  @Get()
  listCategories(
    @Req() req,
    @Param('bookId') bookId: string,
    @Query('page') page?: number,
    @Query('limit') limit?: number,
  ) {
    return this.categoryService.listCategories(
      req.user.id,
      bookId,
      page ? Number(page) : undefined,
      limit ? Number(limit) : undefined,
    );
  }

  // ✏️ Update Category
  @Put(':categoryId')
  updateCategory(
    @Req() req,
    @Param('bookId') bookId: string,
    @Param('categoryId') categoryId: string,
    @Body() body: any,
  ) {
    return this.categoryService.updateCategory(
      req.user.id,
      bookId,
      categoryId,
      body,
    );
  }

  // ❌ Delete Category (Soft Delete)
  @Delete(':categoryId')
  deleteCategory(
    @Req() req,
    @Param('bookId') bookId: string,
    @Param('categoryId') categoryId: string,
  ) {
    return this.categoryService.deleteCategory(
      req.user.id,
      bookId,
      categoryId,
    );
  }

  // Get Deleted Categories
  @Get('deleted/list')
  getDeleted(
    @Req() req,
    @Param('bookId') bookId: string,
  ) {
    return this.categoryService.getDeletedCategories(
      req.user.id,
      bookId,
    );
  }

  // Restore Categories (Bulk)
  @Put('restore')
  restoreCategories(
    @Req() req,
    @Param('bookId') bookId: string,
    @Body() body: any,
  ) {
    return this.categoryService.restoreCategories(
      req.user.id,
      bookId,
      body,
    );
  }
}