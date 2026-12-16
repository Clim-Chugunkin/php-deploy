<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\OrderStatus;
use App\PaidStatus;

class Order extends Model
{
    protected $guarded = [];
    //
    public function items(){
        return $this->hasMany(OrderItem::class);
    }

    protected $casts = [
        'status' => OrderStatus::class,
        'payment_status' => PaidStatus::class,
    ];

    public function isPaid(){
        return $this->payment_status === PaidStatus::Paid;
    }

    public function allStatus(){
        return OrderStatus::cases();
    }

}
