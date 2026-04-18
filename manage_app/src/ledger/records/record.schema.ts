import { Prop, Schema, SchemaFactory } from '@nestjs/mongoose';
import { Document, Types } from 'mongoose';

export type RecordDocument = Record & Document;

@Schema({
  timestamps: true, // createdAt, updatedAt
})
export class Record {
  @Prop({
    type: Types.ObjectId,
    ref: 'Book',
    required: true,
    index: true, // ⚡ important for performance
  })
  book_id: Types.ObjectId;

  @Prop({
    type: Types.ObjectId,
    ref: 'Category',
    default: null,
    index: true,
  })
  category_id: Types.ObjectId;

  @Prop({
    type: String,
    enum: ['in', 'out'],
    required: true,
    index: true,
  })
  type: string;

  @Prop({
    type: String, // encrypted value
    required: true,
  })
  amount: string;

  @Prop({
    type: Date,
    default: Date.now,
    index: true,
  })
  date: Date;

  @Prop({
    type: String,
    default: '',
  })
  remarks: string;

  @Prop({
    type: Boolean,
    default: false,
    index: true,
  })
  is_deleted: boolean;
}

export const RecordSchema = SchemaFactory.createForClass(Record);