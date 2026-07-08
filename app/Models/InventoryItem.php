<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'sku', 'category', 'quantity', 'reorder_level',
        'unit_price', 'supplier_id', 'description'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    // Helper to add stock
    public function addStock($quantity, $reason = null)
    {
        $this->increment('quantity', $quantity);
        $this->transactions()->create([
            'type' => 'in',
            'quantity' => $quantity,
            'reason' => $reason,
            'transaction_date' => now(),
        ]);
    }

    // Helper to remove stock
    public function removeStock($quantity, $reason = null)
    {
        if ($this->quantity < $quantity) {
            throw new \Exception('Insufficient stock.');
        }
        $this->decrement('quantity', $quantity);
        $this->transactions()->create([
            'type' => 'out',
            'quantity' => $quantity,
            'reason' => $reason,
            'transaction_date' => now(),
        ]);
    }
}