<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Product;


class Product extends Model
{
    protected $fillable = ['code_product', 'name_product', 'image', 'supplier_id', 'stock', 'price'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
