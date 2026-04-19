<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointShopItem;
use Illuminate\Http\Request;

class PointShopController extends Controller
{
    public function index()
    {
        $items = PointShopItem::all();
        return view('admin.point_shop.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'points_required' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        PointShopItem::create($data);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan ke Shop!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'points_required' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $item = PointShopItem::findOrFail($id);
        $item->update($data);

        return redirect()->back()->with('success', 'Data barang diperbarui!');
    }

    public function destroy($id)
    {
        $item = PointShopItem::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Barang dihapus dari Shop.');
    }
}