<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    public function createIn()
    {
        $items = Item::all();
        return view('pages.transaction.in', compact('items'));
    }

    public function storeIn(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'no_wrs' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'tgl' => 'required|date',
            'dept' => 'nullable|string',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            StockTransaction::create([
                'item_id' => $request->item_id,
                'user_id' => auth()->id(),
                'no_wrs' => $request->no_wrs,
                'type' => 'IN',
                'qty' => $request->qty,
                'tgl' => $request->tgl,
                'dept' => $request->dept,
                'keterangan' => $request->keterangan
            ]);

            $item = Item::find($request->item_id);
            $item->stok += $request->qty;
            $item->save();

            DB::commit();
            return redirect()->route('item.index')->withInfo('Stok masuk berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withWarning('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function createOut()
    {
        $items = Item::all();
        return view('pages.transaction.out', compact('items'));
    }

    public function storeOut(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'no_wrs' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'tgl' => 'required|date',
            'dept' => 'nullable|string',
            'keterangan' => 'nullable|string'
        ]);

        $item = Item::find($request->item_id);
        
        if ($item->stok < $request->qty) {
            return back()->withWarning('Stok tidak mencukupi! Stok saat ini: ' . $item->stok . ' ' . $item->satuan);
        }

        DB::beginTransaction();
        try {
            StockTransaction::create([
                'item_id' => $request->item_id,
                'user_id' => auth()->id(),
                'no_wrs' => $request->no_wrs,
                'type' => 'OUT',
                'qty' => $request->qty,
                'tgl' => $request->tgl,
                'dept' => $request->dept,
                'keterangan' => $request->keterangan
            ]);

            $item->stok -= $request->qty;
            $item->save();

            DB::commit();

            // Peringatan jika stok menipis
            if ($item->stok <= $item->min_stok) {
                try {
                    $settingController = new \App\Http\Controllers\SettingController();
                    $settingController->sendLowStockEmail([$item], $item->name_part);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal kirim email notis stok dari traksaksi: ' . $e->getMessage());
                }
                
                return redirect()->route('item.index')->withWarning('Stok keluar berhasil dicatat. PERHATIAN: Stok ' . $item->name_part . ' menipis (Sisa ' . $item->stok . ' ' . $item->satuan . ')!');
            }

            return redirect()->route('item.index')->withInfo('Stok keluar berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withWarning('Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
