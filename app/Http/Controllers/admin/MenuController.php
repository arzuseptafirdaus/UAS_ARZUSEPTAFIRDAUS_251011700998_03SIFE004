<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Ayam,Sapi,Seafood,Spesial'],
            'harga' => ['required', 'integer', 'min:0'],
            'level_pedas' => ['required', 'integer', 'between:1,5'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('menus', 'public');
        }

        Menu::create([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'level_pedas' => $validated['level_pedas'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'katalog'])
            ->with('success_menu', 'Menu baru berhasil ditambahkan.')
            ->with('tab', 'katalog');
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Ayam,Sapi,Seafood,Spesial'],
            'harga' => ['required', 'integer', 'min:0'],
            'level_pedas' => ['required', 'integer', 'between:1,5'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'level_pedas' => $validated['level_pedas'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'katalog'])
            ->with('success_menu', 'Data menu berhasil diperbarui.')
            ->with('tab', 'katalog');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'katalog'])
            ->with('success_menu', 'Data menu berhasil dihapus.')
            ->with('tab', 'katalog');
    }

    public function exportPdf()
    {
        $menus = Menu::orderBy('level_pedas')->get();
        $pdf = Pdf::loadView('web.pdf.menus-pdf', compact('menus'));
        return $pdf->stream('laporan-katalog-menu-akai-ramen.pdf');
    }
}