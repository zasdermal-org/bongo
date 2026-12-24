<?php

namespace Module\Sales\Models;

use Illuminate\Database\Eloquent\Model;
use Module\Access\Models\User;
use Module\Market\Models\SalePoint;

class CollectionRequest extends Model
{
    protected $fillable = [
        'submitted_by_user_id',
        'approved_by_user_id',
        'sale_point_id',
        'selected_invoices',
        'invoice_type',
        'total_collect',
        'adjustment_amt',
        'return_amt',
        'advance',
        'payment_type',
        'receipt_number',
        'bank_copy',
        'status',
        'collection_date',
        'remarks'
    ];

    protected $casts = [
        'collection_date' => 'datetime'
    ];

    public function salePoint()
    {
        return $this->belongsTo(SalePoint::class);
    }

    public function submittedByUser()
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
