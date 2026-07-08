<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 'guest_id', 'check_in', 'check_out',
        'status', 'total_price', 'booking_reference', 'notes'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function room() { return $this->belongsTo(Room::class); }
    public function guest() { return $this->belongsTo(Guest::class); }
}