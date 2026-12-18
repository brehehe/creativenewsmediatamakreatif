<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id'];

	public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama', 'like', '%'.$query.'%');
    }

    public function news()
    {
        return $this->hasMany('App\Models\News');
    }
}
