<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class listing extends Model
{
    //
    protected $fillable = [
        'title',
        'location',
        'price',
        'rooms',
        'description',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
