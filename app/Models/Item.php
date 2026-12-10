<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // Only these columns may be filled from request data.
    protected $fillable = ['name', 'price', 'stock'];

    // A new item starts with no stock unless the request gives a number.
    protected $attributes = ['stock' => 0];

    // Make sure the JSON contains real numbers instead of strings.
    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer',
        ];
    }
}
