<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $guarded = ['id'];

	public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama', 'like', '%'.$query.'%')
        ->orWhere('deskripsi', 'like', '%'.$query.'%');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }
}
