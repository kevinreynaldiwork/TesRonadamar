<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['ProductID', 'Name', 'Ukuran', 'Active'];

    public $timestamps = false;

    public function stock()
    {
        return $this->hasOne(Stock::class, 'ProductID', 'ProductID');
    }
}