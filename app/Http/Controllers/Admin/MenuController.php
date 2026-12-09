<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::orderBy('category')->orderBy('sort_order')->get();
        return view('admin.menu.index', compact('menuItems'));
    }

    public function create()
    {
        return view('admin.menu.form', ['item' => new MenuItem()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'description'    => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'category'       => 'required|in:coffee,noncoffee,snack,dessert',
            'image_url'      => 'nullable|url',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'         => 'nullable|numeric|min:0|max:5',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $path        = $request->file('image')->store('menu', 'public');
            $data['image'] = basename($path);
        }

        $data['is_available'] = $request->boolean('is_available', true);
        $data['is_featured']  = $request->boolean('is_featured', false);
        $data['rating']       = $data['rating'] ?? 4.5;
        $data['sort_order']   = $data['sort_order'] ?? 0;

        MenuItem::create($data);

        return redirect()->route('admin.menu')
            ->with('success', '✅ Menu "' . $data['name'] . '" berhasil ditambahkan!');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('admin.menu.form', ['item' => $menuItem]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'description'    => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'category'       => 'required|in:coffee,noncoffee,snack,dessert',
            'image_url'      => 'nullable|url',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'         => 'nullable|numeric|min:0|max:5',
            'sort_order'     => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($menuItem->image) {
                Storage::disk('public')->delete('menu/' . $menuItem->image);
            }
            $path          = $request->file('image')->store('menu', 'public');
            $data['image'] = basename($path);
        }

        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured']  = $request->boolean('is_featured');
        $data['rating']       = $data['rating'] ?? $menuItem->rating;
        $data['sort_order']   = $data['sort_order'] ?? $menuItem->sort_order;

        $menuItem->update($data);

        return redirect()->route('admin.menu')
            ->with('success', '✅ Menu "' . $menuItem->name . '" berhasil diperbarui!');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete('menu/' . $menuItem->image);
        }
        $name = $menuItem->name;
        $menuItem->delete();

        return back()->with('success', '🗑️ Menu "' . $name . '" berhasil dihapus!');
    }

    public function toggleAvailable(MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => !$menuItem->is_available]);
        return response()->json(['is_available' => $menuItem->is_available]);
    }
}
