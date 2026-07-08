<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'invoice_id', 'transaction_id', 'amount',
        'payment_method', 'status', 'payment_date', 'notes'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Generate a unique transaction ID
    public static function generateTransactionId()
    {
        $prefix = 'TXN-';
        $year = date('Y');
        $month = date('m');
        $last = self::whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->orderBy('id', 'desc')
                    ->first();
        $number = $last ? intval(substr($last->transaction_id, -4)) + 1 : 1;
        return $prefix . $year . $month . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}