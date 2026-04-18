import { Prop, Schema, SchemaFactory } from '@nestjs/mongoose';
import { Document, Types } from 'mongoose';

export type CategoryDocument = Category & Document;

@Schema({ timestamps: true })
export class Category {

  // 🔗 Reference to Book
  @Prop({
    type: Types.ObjectId,
    ref: 'Book',
    required: true,
    index: true, // 🔥 important for performance
  })
  book_id: Types.ObjectId;

  // 📛 Category Name
  @Prop({
    required: true,
    trim: true,
    index: true,
  })
  name: string;

  // ❌ Soft Delete
  @Prop({
    default: false,
    index: true,
  })
  is_deleted: boolean;
}

export const CategorySchema = SchemaFactory.createForClass(Category);