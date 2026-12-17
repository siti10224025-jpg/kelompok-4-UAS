<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'invoice_code', 'patient_id', 'psychologist_id', 'service_id',
        'schedule_id', 'room_id', 'patient_age', 'age_category',
        'complaint', 'payment_proof', 'ststus'
    ];

    public function patient() { return $this->belongsTo(User::class, 'patient_id');}
    public function psychologiest() { return $this->belongsTo(Psychologiest::class);}
    public function service() { return $this->belongTo(Service::class);}
    public function schedule() { return $this->belongTO(Shcedule::class);}
    public function room() { return $this->belongTo(Room::class);}

    public static function determineAgeCategory(string $birthDate): array
    {
        $age = Carbon::parse($birthDate)->age;
        $category = match (true) {
            $age < 12 => 'anak',
            $age>= 12 && $age <= 17 => 'remaja',
            default => 'dewasa', 
        };
        return ['age' => $age, 'category' => $category];
    }
    public static function allocateAvailableRoom(string $ageCategory, Schedule $schedule): ?room
    {
        $occupiedRoomIds = self::where('status', 'terkonfirmasi')
        ->whereNotNull('room_id')
        ->whereHas('schedule', function ($q) use ($scedule){
            $q->where('date', $schedule->date)
            ->where(function ($timeQuery) use($schedule){
                $timeQuery->whereBetween('start_time', [$schedule->start_time, $schedule->end_time])
                        ->orWhereBetween('end_time',[$scedule->star_time, $schedule->end_time]);
            });
        })
        ->pluck('room_id');

        return Room::where('age_category', $ageCategory)
            ->where('status', 'tersedia')
            ->whereNotIn('id', $occupiedRoomIds)
            ->first();
    }
}