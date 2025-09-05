<?php

namespace App\Services;

use App\Models\Group;
use App\Models\Settlement;

class SettlementService
{
    public function create(Group $group, array $payload): Settlement
    {
        $s = new Settlement();
        $s->group_id     = $group->id;
        $s->from_user_id = (int)$payload['from_user_id'];
        $s->to_user_id   = (int)$payload['to_user_id'];
        $s->amount_home  = (float)$payload['amount_home'];
        $s->method       = $payload['method'] ?? null;
        $s->paid_at      = $payload['paid_at'] ?? null;
        $s->note         = $payload->note ?? null;
        $s->save();

        return $s->fresh(['fromUser','toUser']);
    }
}
