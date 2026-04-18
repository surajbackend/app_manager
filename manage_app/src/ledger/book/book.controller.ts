import {
  Controller,
  Get,
  Post,
  Body,
  Param,
  Put,
  Delete,
  Query,
  Req,
} from '@nestjs/common';
import { BookService } from './book.service';

@Controller('books')
export class BookController {
  constructor(private readonly bookService: BookService) {}

  // Create Book
  @Post()
  create(@Req() req, @Body() body: any) {
    return this.bookService.addBook(req.user.id, body);
  }

  // Get All Books (Paginated)
  @Get()
  getAll(
    @Req() req,
    @Query('page') page?: number,
    @Query('limit') limit?: number,
  ) {
    return this.bookService.listBooks(
      req.user.id,
      page ? Number(page) : undefined,
      limit ? Number(limit) : undefined,
    );
  }

  // Get Latest Book
  @Get('latest/data')
  getLatest(@Req() req) {
    return this.bookService.getLatestBook(req.user.id);
  }

  // 🔍 Get Books with Categories (Optional ID Filter)
  // Maps to: GET /books/all OR /books/all?id=...
  @Get('all')
  getAllWithoutPagination(@Req() req, @Query('id') id?: string) {
    return this.bookService.getBooks(req.user.id, id);
  }

  // Get Single Book
  @Get(':id')
  getOne(@Req() req, @Param('id') id: string) {
    return this.bookService.getBooks(req.user.id, id);
  }

  // Update Book
  @Put(':id')
  update(@Req() req, @Param('id') id: string, @Body() body: any) {
    return this.bookService.updateBook(req.user.id, id, body);
  }

  // Delete Book
  @Delete(':id')
  delete(@Req() req, @Param('id') id: string) {
    return this.bookService.deleteBook(req.user.id, id);
  }
}