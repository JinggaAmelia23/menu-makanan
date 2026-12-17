<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('menus.index', ['menus' => Menu::latest('id')->get()]);
    }

    public function create()
    {
        return view('menus.form', ['menu' => new Menu()]);
    }

    public function store(Request $request)
    {
        Menu::create($this->validasi($request));

        return redirect()->route('menus.index')->with('sukses', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menus.form', ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validasi($request));

        return redirect()->route('menus.index')->with('sukses', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')->with('sukses', 'Menu dihapus.');
    }

    // Aturan validasi dipakai bersama oleh store dan update
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|in:Makanan,Minuman,Camilan',
            'harga' => 'required|integer|min:0|max:100000000',
            'deskripsi' => 'nullable|string|max:500',
        ]);
    }
}
