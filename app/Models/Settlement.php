<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $group_id
 * @property int $from_user_id
 * @property int $to_user_id
 * @property numeric $amount_home
 * @property string|null $method
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property string|null $note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $fromUser
 * @property-read \App\Models\Group $group
 * @property-read \App\Models\User $toUser
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereAmountHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereFromUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereToUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Settlement whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'from_user_id',
        'to_user_id',
        'amount_home',
        'method',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'amount_home' => 'decimal:2',
        'paid_at'     => 'datetime',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
