<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Schedule extends Model
{
    protected $fillable = ['psychologist_id', 'date', 'start_time', 'end_time', 'is_published'];
    public function psychologist() { return $this->belongTo(Psychologist::class);}
}