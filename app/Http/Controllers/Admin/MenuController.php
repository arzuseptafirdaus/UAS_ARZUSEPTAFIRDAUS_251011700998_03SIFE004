<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private function encodeImage($file): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
    }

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
        $gambarData = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            if (Schema::hasColumn('menus', 'gambar_data')) {
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $gambarPath = 'menus/' . uniqid('menu_', true) . '.' . $ext;
                $gambarData = $this->encodeImage($file);
            } else {
                $gambarPath = $file->store('menus', 'public');
            }
        }

        $menu = Menu::create([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'level_pedas' => $validated['level_pedas'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambarPath,
        ]);

        if ($gambarData && Schema::hasColumn('menus', 'gambar_data')) {
            $menu->gambar_data = $gambarData;
            $menu->save();
        }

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
            $file = $request->file('gambar');
            if (Schema::hasColumn('menus', 'gambar_data')) {
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $data['gambar'] = 'menus/' . uniqid('menu_', true) . '.' . $ext;
                $menu->gambar_data = $this->encodeImage($file);
            } else {
                if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                    Storage::disk('public')->delete($menu->gambar);
                }
                $data['gambar'] = $file->store('menus', 'public');
            }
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

    public function showImage(string $path)
    {
        abort_if(str_contains($path, '..'), 403);
        $fullPath = storage_path('app/public/' . $path);
        if (file_exists($fullPath)) {
            return response()->file($fullPath);
        }

        $menu = Menu::where('gambar', $path)->first();
        if ($menu && $menu->gambar_data && str_contains($menu->gambar_data, ';base64,')) {
            [$meta, $base64] = explode(';base64,', $menu->gambar_data, 2);
            $mime = str_replace('data:', '', $meta) ?: 'image/jpeg';

            return response(base64_decode($base64), 200)
                ->header('Content-Type', $mime)
                ->header('Cache-Control', 'public, max-age=86400');
        }

        abort(404);
    }
}