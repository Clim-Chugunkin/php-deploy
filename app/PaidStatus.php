<?php

namespace App;

enum PaidStatus: string{
    case Paid = 'paid';
    case Unpaid = 'unpaid';
    case Rejected = 'rejected';

    public function label(){
        return match($this){
            self::Paid =>"Оплачен",
            self::Unpaid => "Не оплачен",
            self::Rejected => "Отказано в оплате",
        };
    }
}
