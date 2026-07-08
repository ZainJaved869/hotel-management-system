<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'type', 'report_date', 'data', 'notes'];

    protected $casts = [
        'data' => 'array',
        'report_date' => 'date',
    ];
}