<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $expense_id
 * @property int $user_id
 * @property numeric $share_home
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Expense $expense
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereExpenseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereShareHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExpenseSplit whereUserId($value)
 * @mixin \Eloquent
 */
class ExpenseSplit extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'user_id',
        'share_home',
    ];

    protected $casts = [
        'share_home' => 'decimal:2',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
