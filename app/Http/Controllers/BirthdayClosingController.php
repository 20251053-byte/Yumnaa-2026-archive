<?php

namespace App\Http\Controllers;

use App\Models\BirthdayClosing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BirthdayClosingController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(Auth::user()?->is_admin, 403);
    }

    public function edit()
    {
        $this->checkAdmin();

        $closing = BirthdayClosing::firstOrCreate(
            ['id' => 1],
            [
                'title' => "AND THAT'S A WRAP ON 19.",
                'message' => 'To everyone who became a part of my story, thank you for making this year worth remembering.',
                'signature' => 'Yumnaa',
                'footer' => 'END OF ARCHIVE · DECEMBER 25, 2026',
            ]
        );

        return view('admin.closing.edit', compact('closing'));
    }

    public function update(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'signature' => ['required', 'string', 'max:255'],
            'footer' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $closing = BirthdayClosing::firstOrCreate(['id' => 1]);

        if ($request->hasFile('image')) {
            if ($closing->image_path) {
                Storage::disk('public')->delete($closing->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('birthday-closing', 'public');
        }

        unset($validated['image']);

        $closing->update($validated);

        return back()->with('success', 'Closing slide berhasil diperbarui!');
    }
}
