<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    // Nutzer darf Gruppen anlegen, wenn eingeloggt
    public function create(User $user): bool
    {
        return true;
    }

    // Darf Gruppe sehen, nur wenn Mitglied
    public function view(User $user, Group $group): bool
    {
        return $group->users()->whereKey($user->id)->exists();
    }

    // Darf Index sehen? Wir zeigen ohnehin nur eigene Gruppen an
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Darf bearbeiten, nur wenn Mitglied
    public function update(User $user, Group $group): bool
    {
        return $group->users()->whereKey($user->id)->exists();
    }

    // Darf löschen, nur wenn Ersteller
    public function delete(User $user, Group $group): bool
    {
        return (int)$group->created_by === (int)$user->id;
    }
}
