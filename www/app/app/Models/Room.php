<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Room extends MOdel
{
    protected $fillable = ['room_code', 'name', 'age_category', 'status'];
}