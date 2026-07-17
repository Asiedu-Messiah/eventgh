<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = EventCategory::withCount('events')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        EventCategory::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['name']),
        ]);

        return back()->with('status', "Category \"{$validated['name']}\" created.");
    }

    public function update(Request $request, EventCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            ...$validated,
            'slug' => $category->name === $validated['name'] ? $category->slug : $this->uniqueSlug($validated['name'], $category->id),
        ]);

        return back()->with('status', "Category \"{$category->name}\" updated.");
    }

    public function destroy(EventCategory $category)
    {
        if ($category->events()->exists()) {
            return back()->withErrors(['category' => "\"{$category->name}\" can't be deleted — it still has events assigned to it."]);
        }

        $category->delete();

        return back()->with('status', "Category \"{$category->name}\" deleted.");
    }

    protected function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (EventCategory::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-" . ++$i;
        }

        return $slug;
    }
}
