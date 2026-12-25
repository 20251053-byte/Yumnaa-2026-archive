<?php

namespace App\Http\Controllers;

use App\Models\BirthdaySlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BirthdaySlideController extends Controller
{
    public function index()
    {
        $slides = BirthdaySlide::orderBy('sort_order')->get();

        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string'],
            'category' => [
                'required',
                Rule::in(['memories', 'people', 'letters', 'chapter']),
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('birthday-slides', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        BirthdaySlide::create($validated);

        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide berhasil ditambahkan!');
    }

    public function edit(BirthdaySlide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, BirthdaySlide $slide)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string'],
            'category' => [
                'required',
                Rule::in(['memories', 'people', 'letters', 'chapter']),
            ],
            'image' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($slide->image_path) {
                Storage::disk('public')->delete($slide->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('birthday-slides', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        $slide->update($validated);

        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide berhasil diperbarui!');
    }

    public function destroy(BirthdaySlide $slide)
    {
        if ($slide->image_path) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide berhasil dihapus!');
    }
}
