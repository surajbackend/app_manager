import { Module } from '@nestjs/common';
import { MongooseModule } from '@nestjs/mongoose';

import { RecordsController } from './records.controller';
import { RecordsService } from './records.service';

@Module({
  imports: [
    MongooseModule.forFeature([
      { name: 'Record', schema: require('../records/record.schema').RecordSchema },
      { name: 'Book', schema: require('../book/book.schema').BookSchema },
      { name: 'Category', schema: require('../category/category.schema').CategorySchema },
    ]),
  ],
  controllers: [RecordsController],
  providers: [RecordsService],
})
export class RecordsModule {}