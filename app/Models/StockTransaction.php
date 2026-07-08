<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['inventory_item_id', 'type', 'quantity', 'reason', 'transaction_date'];

    protected $casts = ['transaction_date' => 'date'];

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}