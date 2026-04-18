import {
  Injectable,
  NestMiddleware,
} from '@nestjs/common';
import { Request, Response, NextFunction } from 'express';
import { Types } from 'mongoose';

@Injectable()
export class AuthMiddleware implements NestMiddleware {
  use(req: Request, res: Response, next: NextFunction) {
    
    // STATIC USER (Testing purpose)
    req['user'] = {
      id: new Types.ObjectId('696091af5b1a57cad1f2f971'),
      name: 'Suraj',
      email: 'hodswipewire@gmail.com',
    };

    next();

    /*
     COMMENTED JWT LOGIC (FOR NOW)

    try {
      const authHeader = req.headers['authorization'];

      if (!authHeader) {
        throw new UnauthorizedException('Token missing');
      }

      const token = authHeader.split(' ')[1];

      const decoded: any = jwt.verify(
        token,
        process.env.JWT_SECRET || 'secretKey',
      );

      req['user'] = {
        id: decoded.id,
        email: decoded.email,
      };

      next();
    } catch (error) {
      throw new UnauthorizedException('Invalid token');
    }
    */
  }
}