<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    protected $table = 'transactions';
    protected $primaryKey = 'id_transaction';
    protected $fillable = [
        'id_item',
        'quantity',
        'price',
        'amount',
    ];

    // Relasi ke Item
    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item', 'id_item');
    }
}
