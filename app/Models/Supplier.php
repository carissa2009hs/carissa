<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Supplier;

class Supplier extends Model
{
    protected $fillable = ['code_pt' , 'name_pt' ,'email', 'phone', 'address'];

    public function products()
    {
        return $this->hasMany(Product::class);

    }
}
