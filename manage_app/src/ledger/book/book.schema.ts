import { Prop, Schema, SchemaFactory } from '@nestjs/mongoose';
import { Types, Document } from 'mongoose';

export type BookDocument = Book & Document;

@Schema({ timestamps: true })
export class Book {

  @Prop({
    type: Types.ObjectId,
    required: true,
    index: true,
  })
  user_id: Types.ObjectId;

  @Prop({ required: true })
  title: string;

  @Prop()
  description: string;

  @Prop({ default: false })
  is_deleted: boolean;
}

export const BookSchema = SchemaFactory.createForClass(Book);