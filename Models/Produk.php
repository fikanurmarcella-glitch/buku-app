<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $flillable = [
        'user_id',
        'product_name',
        'stock',
        'price',
    ];

    public function use()
    {
        return $this->belongsto(User::class);
    }
}
