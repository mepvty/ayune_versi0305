<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerBankAccount extends Model
{
    protected $table = 'seller_bank_accounts';

    protected $fillable = [
        'user_id',
        'tipe',
        'provider',
        'nomor_rekening',
        'nama_pemilik',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(SellerWithdrawal::class, 'bank_account_id');
    }

    /** Logo/icon provider */
    public function getIconAttribute(): string
    {
        return match(strtolower($this->provider)) {
            'bca'       => 'solar:card-bold',
            'bri'       => 'solar:card-bold',
            'bni'       => 'solar:card-bold',
            'mandiri'   => 'solar:card-bold',
            'cimb'      => 'solar:card-bold',
            'gopay'     => 'solar:smartphone-bold',
            'ovo'       => 'solar:smartphone-bold',
            'dana'      => 'solar:smartphone-bold',
            'shopeepay' => 'solar:smartphone-bold',
            'linkaja'   => 'solar:smartphone-bold',
            default     => 'solar:card-bold',
        };
    }

    public function getMaskedNomorAttribute(): string
    {
        $n = $this->nomor_rekening;
        if (strlen($n) <= 4) return $n;
        return str_repeat('*', strlen($n) - 4) . substr($n, -4);
    }
}