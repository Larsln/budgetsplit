<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $cash_box_id
 * @property int $user_id
 * @property numeric $foreign_amount
 * @property numeric $fee_amount
 * @property string $source_currency
 * @property numeric $source_amount
 * @property numeric $cash_amount_home
 * @property string|null $note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CashBox $cashBox
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereCashAmountHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereCashBoxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereFeeAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereForeignAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereSourceAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereSourceCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashDeposit whereUserId($value)
 * @mixin \Eloquent
 */
class CashDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_box_id',
        'user_id',
        'foreign_amount',
        'fee_amount',
        'source_currency',
        'source_amount',
        'cash_amount_home',
        'note',
    ];

    protected $casts = [
        'foreign_amount'   => 'decimal:4',
        'fee_amount'       => 'decimal:4',
        'source_amount'    => 'decimal:2',
        'cash_amount_home' => 'decimal:2',
        'is_reversal'      => 'boolean',
        'voided_at'        => 'datetime',
    ];

    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reversalOf()
    {
        return $this->belongsTo(self::class, 'reverses_id');
    }
    public function reversals()
    {
        return $this->hasMany(self::class, 'reverses_id');
    }

    public function scopeVisible($q) {
        return $q->where('is_reversal', false);
    }

    public function getIsCanceledAttribute(): bool
    {
        return !is_null($this->voided_at);
    }

}
