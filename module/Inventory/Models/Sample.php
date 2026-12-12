<?php

namespace Module\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'sku',
        'quantity'
    ];

    public function sampleInvoices()
    {
        return $this->belongsToMany(SampleInvoice::class);
    }
}
