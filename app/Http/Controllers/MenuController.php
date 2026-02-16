<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * List all menu items (with optional category filter)
     */
    public function index(Request $request)
    {
        $query = MenuItem::available();

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $items = $query->orderBy('category')->orderBy('name')->get();

        // Append computed image_url
        $items->each(fn ($item) => $item->append('image_url'));

        if ($request->expectsJson()) {
            return response()->json($items);
        }

        return view('pages.menu', compact('items'));
    }

    /**
     * Store a new menu item (admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'required|string|in:kopi,non-kopi,makanan,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'badge' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $validated['image_path'] = $file->storeAs('menu-images', $filename, 'public');
        }

        unset($validated['image']);
        $item = MenuItem::create($validated);

        return response()->json($item, 201);
    }

    /**
     * Update a menu item (admin only)
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'sometimes|string|in:kopi,non-kopi,makanan,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'badge' => 'nullable|string|max:50',
            'is_available' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it's a local file
            if ($menuItem->image_path && !str_starts_with($menuItem->image_path, 'http')) {
                Storage::disk('public')->delete($menuItem->image_path);
            }

            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $validated['image_path'] = $file->storeAs('menu-images', $filename, 'public');
        }

        unset($validated['image']);
        $menuItem->update($validated);

        return response()->json($menuItem);
    }

    /**
     * Delete a menu item (admin only)
     */
    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image_path && !str_starts_with($menuItem->image_path, 'http')) {
            Storage::disk('public')->delete($menuItem->image_path);
        }

        $menuItem->delete();

        return response()->json(['message' => 'Menu item deleted']);
    }
}
