<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'room_id', 'name', 'email', 'address'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
