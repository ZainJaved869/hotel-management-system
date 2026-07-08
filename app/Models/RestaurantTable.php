<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    use HasFactory;

    protected $fillable = ['table_number', 'capacity', 'status', 'notes'];

    public function orders()
    {
        return $this->hasMany(RestaurantOrder::class, 'table_id');
    }
}