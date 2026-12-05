<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the edit profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the authenticated admin's profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._]+$/', 'unique:users,username,'.$user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $directory = public_path('avatars');
            File::ensureDirectoryExists($directory);

            // Remove the previous avatar file.
            if ($user->profile_image && is_file(public_path($user->profile_image))) {
                File::delete(public_path($user->profile_image));
            }

            $filename = Str::random(24).'.'.strtolower($file->extension());
            $file->move($directory, $filename);

            $user->profile_image = 'avatars/'.$filename;
        }

        $user->save();

        return back()->with('status', 'Profile updated successfully.');
    }
}
