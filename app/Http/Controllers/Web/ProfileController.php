<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('app.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);
        $user->update($validated);
        return back()->with('status', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        if ($user->usesCognito()) {
            abort(403, 'Password is managed by Cognito for this account.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);
        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('status', 'Password updated.');
    }
}
