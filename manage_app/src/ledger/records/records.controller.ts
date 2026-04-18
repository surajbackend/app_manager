import {
  Controller,
  Post,
  Get,
  Put,
  Delete,
  Param,
  Body,
  Query,
  Req,
} from '@nestjs/common';
import { RecordsService } from './records.service';

@Controller('books/:bookId/records')
export class RecordsController {
  constructor(private readonly service: RecordsService) {}

  @Post()
  async add(
    @Param('bookId') bookId: string,
    @Body() body,
    @Req() req,
  ) {
    return this.service.addRecord(bookId, body, req.user);
  }

  @Get()
  async list(
    @Param('bookId') bookId: string,
    @Query() query,
    @Req() req,
  ) {
    return this.service.listRecords(bookId, query, req.user);
  }

  @Put(':recordId')
  async update(
    @Param('bookId') bookId: string,
    @Param('recordId') recordId: string,
    @Body() body,
    @Req() req,
  ) {
    return this.service.updateRecord(bookId, recordId, body, req.user);
  }

  @Delete(':recordId')
  async delete(
    @Param('bookId') bookId: string,
    @Param('recordId') recordId: string,
    @Req() req,
  ) {
    return this.service.deleteRecord(bookId, recordId, req.user);
  }
}