<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Produto extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];


    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == 0 ? false : true,
        );
    }
}
