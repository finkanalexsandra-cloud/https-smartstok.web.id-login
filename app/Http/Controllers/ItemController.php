<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('pages.item.index', compact('items'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) abort(403);
        return view('pages.item.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate([
            'kode' => 'required|unique:items,kode',
            'name_part' => 'required',
            'brand' => 'required',
            'stok' => 'required|integer',
            'satuan' => 'required',
            'min_stok' => 'required|integer',
        ]);

        Item::create($request->all());
        return redirect()->route('item.index')->withInfo('Data barang berhasil ditambahkan!');
    }

    public function show(Item $item)
    {
        return view('pages.item.show', compact('item'));
    }

    public function edit(Item $item)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        return view('pages.item.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $request->validate([
            'kode' => 'required|unique:items,kode,' . $item->id,
            'name_part' => 'required',
            'brand' => 'required',
            'stok' => 'required|integer',
            'satuan' => 'required',
            'min_stok' => 'required|integer',
        ]);

        $item->update($request->all());
        return redirect()->route('item.index')->withInfo('Data barang berhasil diubah!');
    }

    public function destroy(Item $item)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $item->delete();
        return redirect()->route('item.index')->withWarning('Data barang berhasil dihapus!');
    }
}
