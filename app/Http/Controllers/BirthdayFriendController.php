<?php

namespace App\Http\Controllers;

use App\Models\BirthdayFriend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BirthdayFriendController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(Auth::user()?->is_admin, 403);
    }

    public function index()
    {
        $this->checkAdmin();

        $friends = BirthdayFriend::orderBy('rank')->get();

        return view('admin.friends.index', compact('friends'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('admin.friends.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'rank' => [
                'required',
                'integer',
                'min:1',
                'max:5',
                Rule::unique('birthday_friends', 'rank'),
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('birthday-friends', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        BirthdayFriend::create($validated);

        return redirect()->route('admin.friends.index')
            ->with('success', 'Friend berhasil ditambahkan!');
    }

    public function edit(BirthdayFriend $friend)
    {
        $this->checkAdmin();

        return view('admin.friends.edit', compact('friend'));
    }

    public function update(Request $request, BirthdayFriend $friend)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'rank' => [
                'required',
                'integer',
                'min:1',
                'max:5',
                Rule::unique('birthday_friends', 'rank')->ignore($friend->id),
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($friend->image_path) {
                Storage::disk('public')->delete($friend->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('birthday-friends', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        $friend->update($validated);

        return redirect()->route('admin.friends.index')
            ->with('success', 'Friend berhasil diperbarui!');
    }

    public function destroy(BirthdayFriend $friend)
    {
        $this->checkAdmin();

        if ($friend->image_path) {
            Storage::disk('public')->delete($friend->image_path);
        }

        $friend->delete();

        return redirect()->route('admin.friends.index')
            ->with('success', 'Friend berhasil dihapus!');
    }
}
