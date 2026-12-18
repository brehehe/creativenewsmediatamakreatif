<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('tipe', 'like', '%'.$query.'%')
        ->orWhere('tempat', 'like', '%'.$query.'%')
        ->orWhere('gambar', 'like', '%'.$query.'%')
        ->orWhere('kode', 'like', '%'.$query.'%');
    }
}
