<?php

namespace Module\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Module\Access\Models\User;

class SampleInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'request_by_user_id',
        'invoice_number',
        'status',
        'remarks',
        'document'
    ];

    public function samples()
    {
        return $this->belongsToMany(Sample::class)->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function requestByUser()
    {
        return $this->belongsTo(User::class, 'request_by_user_id');
    }
}
