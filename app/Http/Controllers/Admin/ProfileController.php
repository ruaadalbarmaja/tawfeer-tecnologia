<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('pages.admin.profile.show', [
            'user' => Auth::user()
        ]);
    }

    public function edit()
    {
        return view('pages.admin.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    public function update(ProfileRequest $request)
    {
        $user = Auth::user();

        $data = $request->validated();

        // Update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.profile.show')
            ->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
}
