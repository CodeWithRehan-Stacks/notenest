<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        Auth::user()->following()->syncWithoutDetaching($user->id);

        return back()->with('success', 'You are now following ' . $user->name);
    }

    public function destroy(User $user)
    {
        Auth::user()->following()->detach($user->id);

        return back()->with('success', 'You unfollowed ' . $user->name);
    }
}
