<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionTemp extends Model
{
    protected $table = 'transaction_temps';
    protected $fillable = ['transaction_id', 'item_id', 'qty', 'price', 'subtotal'];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
