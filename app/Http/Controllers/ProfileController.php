<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless(
            $request->user()->isRole('student')
            || $request->user()->isRole('mentor'),
            403
        );
        return view('elearning.profile', ['profileUser' => $request->user()]);
    }

    public function show(Request $request, User $user): View
    {
        abort_unless(
            $request->user()->isRole('super_admin')
            || $request->user()->isRole('mentor')
            || $request->user()->isRole('student')
            || $request->user()->id === $user->id,
            403
        );
        abort_unless(in_array($user->role, ['student', 'mentor'], true), 404);
        return view('elearning.profile', ['profileUser' => $user, 'viewOnly' => $request->user()->id !== $user->id]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->isRole('student')
            || $request->user()->isRole('mentor'),
            403
        );
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'location' => ['nullable', 'string', 'max:120'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $user = $request->user();
        if ($user->isRole('student') && $data['name'] !== $user->name) {
            $user->pending_name = $data['name'];
        } else {
            if ($user->isRole('mentor')) {
                $user->name = $data['name'];
            }
            $user->pending_name = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $user->avatar_path = $request->file('avatar')->store('avatars', 'public');
        }

        $user->bio = $data['bio'] ?? null;
        $user->location = $data['location'] ?? null;
        $user->instagram = $data['instagram'] ?? null;
        $user->facebook = $data['facebook'] ?? null;
        $user->linkedin = $data['linkedin'] ?? null;
        $user->tiktok = $data['tiktok'] ?? null;
        $user->youtube = $data['youtube'] ?? null;
        $user->save();

        $message = $user->pending_name
            ? 'Profil diperbarui. Perubahan nama menunggu persetujuan Super Admin.'
            : 'Profil berhasil diperbarui.';
        return back()->with('status', $message);
    }

    public function approveName(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isRole('super_admin'), 403);
        abort_unless($user->pending_name, 422);
        $user->update(['name' => $user->pending_name, 'pending_name' => null]);
        return back()->with('status', 'Perubahan nama berhasil disetujui.');
    }

    public function rejectName(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isRole('super_admin'), 403);
        $user->update(['pending_name' => null]);
        return back()->with('status', 'Perubahan nama ditolak.');
    }
}
