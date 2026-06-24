<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Read-only discovery of other members: the browse grid and single profile
 * pages. Editing one's own profile lives in {@see ProfileController}.
 */
class ProfileBrowseController extends Controller
{
    /**
     * Show a paginated card grid of other members with a completed profile.
     */
    public function index(Request $request): View
    {
        $profiles = Profile::query()
            // Only eager-load the columns the cards actually render — avoids
            // hydrating full user rows and prevents an N+1 on the name.
            ->with('user:id,name')
            ->whereNotNull('age')                       // completed profiles only
            ->whereNot('user_id', $request->user()->id) // never show yourself
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('browse.index', ['profiles' => $profiles]);
    }

    /**
     * Show a single member's profile.
     *
     * Members without a completed profile are treated as not found so the page
     * never renders an empty shell.
     */
    public function show(Request $request, User $user): View
    {
        $user->load('profile');

        abort_unless($user->hasCompleteProfile(), 404);

        return view('browse.show', [
            'user' => $user,
            'isSelf' => $user->is($request->user()),
        ]);
    }
}
