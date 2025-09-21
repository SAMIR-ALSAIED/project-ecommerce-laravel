<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
        // علاقة (Product → Category)
        public function category()
        {
            return $this->belongsTo(Category::class);
        }

        protected $fillable=[

            'name',
            'price',
            'description',
            'category_id',
        ];
    

}
