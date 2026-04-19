<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Menampilkan daftar service
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    // Menyimpan service baru
    public function store(Request $request)
    {
        // 1. Tampung hasil validasi ke variabel $validatedData
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric',
            'unit' => 'required|string',
        ]);

        // 2. Gunakan $validatedData untuk create
        // Laravel otomatis hanya mengambil data yang ada di validasi (name, price, unit)
        // Token _token otomatis terbuang.
        Service::create($validatedData);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Mengupdate service
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric',
            'unit' => 'required|string',
        ]);

        $service = Service::findOrFail($id);
        $service->update($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    // Menghapus service
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus!');
    }
}