<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    // Show account settings
    public function edit()
    {
        return view('admin.account.edit');
    }

    // Update username, email and password
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'current_password' => 'required|current_password',

            'password' => 'nullable|string|min:8|confirmed',

        ]);

        // Update username and email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Change password only if a new password is entered
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Account details updated successfully!');
    }
}
