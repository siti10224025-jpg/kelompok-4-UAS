<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Psychologist extends Model
{
    protected $fillable = ['user_id', 'title_degree', 'specialization', 'bio', 'fee'];

    public function user() {return $this->belongsTo(User::class);}
    public function schedules() {return $this->hasMany(Schedule::class);}
}