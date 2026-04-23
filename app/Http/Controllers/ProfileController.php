<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->alamat = $request->alamat;

        $user->save();

        return back()->with('success', 'Profil berhasil diupdate');
    }

    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

    if (!Hash::check($request->current_password, Auth::user()->password)) {
        return back()->with('error', 'Password lama salah');
    }

    $user = Auth::user();
    $user->password = Hash::make($request->new_password);
    $user->save();

    // 🔥 redirect ke profile + notif
    return redirect()->route('profile.edit')
        ->with('success', 'Password berhasil diperbarui');
}
}