<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int $id
 * @property int $group_id
 * @property string $currency
 * @property string|null $name
 * @property numeric $foreign_currency_units
 * @property numeric $average_rate_to_home
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CashDeposit> $deposits
 * @property-read int|null $deposits_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExpensePayment> $expensePayments
 * @property-read int|null $expense_payments_count
 * @property-read \App\Models\Group $group
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereAverageRateToHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereForeignCurrencyUnits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CashBox whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CashBox extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'currency',
        'name',
        'foreign_currency_units',
        'average_rate_to_home',
    ];

    protected $casts = [
        'foreign_currency_units' => 'decimal:4',
        'average_rate_to_home'   => 'decimal:10',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(CashDeposit::class);
    }

    // Polymorphe Gegenbeziehung: Zahlungen aus der Kasse
    public function expensePayments(): MorphMany
    {
        return $this->morphMany(ExpensePayment::class, 'payer');
    }
}
