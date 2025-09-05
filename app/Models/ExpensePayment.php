<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int $expense_id
 * @property string $payer_type
 * @property int $payer_id
 * @property numeric $amount
 * @property numeric $rate_to_home
 * @property numeric $amount_home
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property string|null $note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Expense $expense
 * @property-read Model|\Eloquent $payer
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereAmountHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereExpenseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment wherePayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment wherePayerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereRateToHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpensePayment whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ExpensePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'payer_type',
        'payer_id',
        'amount',
        'rate_to_home',
        'amount_home',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'amount'       => 'decimal:4',
        'rate_to_home' => 'decimal:10',
        'amount_home'  => 'decimal:2',
        'paid_at'      => 'datetime',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    // Polymorph: kann User oder CashBox sein
    public function payer(): MorphTo
    {
        return $this->morphTo();
    }
}
