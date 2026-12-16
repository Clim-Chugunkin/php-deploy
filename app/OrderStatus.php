<?php

namespace App;

enum OrderStatus: string
{
    //
    case Pending = 'pending';       // Новый (ожидает оплаты)
    case Processing = 'processing'; // В сборке / передан в СДЭК
    case Shipped = 'shipped';       // Отправлен
    case Completed = 'completed';   // Выполнен (вручён)
    case Cancelled = 'cancelled';   // Отменён

     // Красивое название для вывода пользователю и в админку
     public function label(): string
     {
         return match ($this) {
             self::Pending => 'Новый',
             self::Processing => 'В сборке',
             self::Shipped => 'Отправлен СДЭК',
             self::Completed => 'Выполнен',
             self::Cancelled => 'Отменён',
         };
     }
}
