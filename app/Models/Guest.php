<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'national_id',
        'address', 'emergency_contact', 'is_vip', 'notes'
    ];

    protected $casts = ['is_vip' => 'boolean'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}