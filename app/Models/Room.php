<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'category_id', 'name', 'price', 'description'];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
