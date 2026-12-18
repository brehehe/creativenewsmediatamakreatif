<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Socialmedia extends Model
{
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('link', 'like', '%'.$query.'%')
        ->orWhere('icon', 'like', '%'.$query.'%')
        ->orWhere('warna', 'like', '%'.$query.'%');
    }
}
