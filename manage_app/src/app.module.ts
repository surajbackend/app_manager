import { MiddlewareConsumer, Module, NestModule } from '@nestjs/common';
import { AppController } from './app.controller';
import { AppService } from './app.service';
import { MongooseModule } from '@nestjs/mongoose';
import { ConfigModule, ConfigService } from '@nestjs/config';
import { BookModule } from './ledger/book/book.module';
import { CategoryModule } from './ledger/category/category.module';
import { RecordsModule } from './ledger/records/records.module';
import { AuthMiddleware } from './middleware/auth.middleware';


@Module({
  imports: [
        ConfigModule.forRoot({ isGlobal: true }),

        MongooseModule.forRootAsync({
          useFactory: async (config: ConfigService) => ({
            uri: config.get<string>('MONGO_URI'),
          }),
          inject: [ConfigService],
        }),

        BookModule,

        CategoryModule,

        RecordsModule,
  ],
  controllers: [AppController],
  providers: [AppService],
})
export class AppModule implements NestModule {
  configure(consumer: MiddlewareConsumer) {
    consumer
      .apply(AuthMiddleware)
      .forRoutes('*'); // apply to all routes
  }
}
