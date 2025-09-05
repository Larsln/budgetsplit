<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function index()
    {
        // nur Gruppen, in denen der Nutzer Mitglied ist
        $groups = Auth::user()
            ->groups()
            ->withCount('users')
            ->latest()
            ->paginate(15);

        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $this->authorize('create', Group::class);

        $users = User::orderBy('name')->get(['id','name']);
        return view('groups.create', compact('users'));
    }

    public function store(StoreGroupRequest $request)
    {
        $this->authorize('create', Group::class);

        $group = Group::create([
            'name'          => $request->name,
            'home_currency' => strtoupper($request->home_currency),
            'created_by'    => Auth::id(),
        ]);

        // Ersteller immer Mitglied
        $memberIds = collect($request->member_ids ?? [])
            ->push(Auth::id())
            ->unique()
            ->values();

        $group->users()->sync($memberIds);

        return redirect()->route('groups.show', $group)
            ->with('status', 'Group created.');
    }

    public function show(Group $group)
    {
        $this->authorize('view', $group);

        $group->load('users', 'creator');
        return view('groups.show', compact('group'));
    }

    public function edit(Group $group)
    {
        $this->authorize('update', $group);

        $users    = User::orderBy('name')->get(['id','name']);
        $selected = $group->users()->pluck('users.id')->all();

        return view('groups.edit', compact('group','users','selected'));
    }

    public function update(UpdateGroupRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        $group->update([
            'name'          => $request->name,
            'home_currency' => strtoupper($request->home_currency),
        ]);

        // Ersteller bleibt Mitglied
        $memberIds = collect($request->member_ids ?? [])
            ->push($group->created_by)
            ->unique()
            ->values();

        $group->users()->sync($memberIds);

        return redirect()->route('groups.show', $group)
            ->with('status', 'Group updated.');
    }

    public function destroy(Group $group)
    {
        $this->authorize('delete', $group);

        $group->delete();

        return redirect()->route('groups.index')
            ->with('status', 'Group deleted.');
    }
}
