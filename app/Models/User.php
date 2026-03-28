<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'password',
    'is_admin',
    'account_type',
    'seller_status',
    'seller_requested_at',
    'seller_approved_at',
    'seller_approved_by',
    'billing_full_name',
    'billing_phone',
    'billing_address',
    'billing_city',
    'billing_postal_code',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
            'seller_requested_at' => 'datetime',
            'seller_approved_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function sellerApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_approved_by');
    }

    public function hasCompletePaymentProfile(): bool
    {
        return filled($this->billing_full_name)
            && filled($this->billing_phone)
            && filled($this->billing_address)
            && filled($this->billing_city);
    }
}
