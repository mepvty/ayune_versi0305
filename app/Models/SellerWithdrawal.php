<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerWithdrawal extends Model
{
    protected $table = 'seller_withdrawals';

    protected $fillable = [
        'user_id',
        'bank_account_id',
        'jumlah',
        'status',
        'catatan',
        'diproses_pada',
        'selesai_pada',
    ];

    protected $casts = [
        'jumlah'       => 'decimal:2',
        'diproses_pada' => 'datetime',
        'selesai_pada'  => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(SellerBankAccount::class, 'bank_account_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Menunggu',
            'diproses'  => 'Diproses',
            'selesai'   => 'Selesai',
            'ditolak'   => 'Ditolak',
            default     => ucfirst($this->status),
        };
    }
}