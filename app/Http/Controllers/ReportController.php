<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function stock()
    {
        $items = auth()->user()->isWarehouse() ? collect() : Item::all();
        return view('pages.report.stock', compact('items'));
    }

    public function printStock()
    {
        $items = auth()->user()->isWarehouse() ? collect() : Item::all();
        $pdf = Pdf::loadView('pages.report.stock_pdf', compact('items'));
        return $pdf->stream('laporan-stok-barang.pdf');
    }

    public function in(Request $request)
    {
        if (auth()->user()->isWarehouse()) {
            $transactions = collect();
        } else {
            $query = StockTransaction::with(['item', 'user'])->where('type', 'IN');
            
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
            }
            
            $transactions = $query->orderBy('tgl', 'desc')->get();
        }
        return view('pages.report.in', compact('transactions'));
    }

    public function printIn(Request $request)
    {
        if (auth()->user()->isWarehouse()) {
            $transactions = collect();
        } else {
            $query = StockTransaction::with(['item', 'user'])->where('type', 'IN');
            
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
            }
            
            $transactions = $query->orderBy('tgl', 'desc')->get();
        }
        $pdf = Pdf::loadView('pages.report.in_pdf', compact('transactions'));
        return $pdf->stream('laporan-stok-masuk.pdf');
    }

    public function out(Request $request)
    {
        if (auth()->user()->isWarehouse()) {
            $transactions = collect();
        } else {
            $query = StockTransaction::with(['item', 'user'])->where('type', 'OUT');
            
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
            }
            
            $transactions = $query->orderBy('tgl', 'desc')->get();
        }
        return view('pages.report.out', compact('transactions'));
    }

    public function printOut(Request $request)
    {
        if (auth()->user()->isWarehouse()) {
            $transactions = collect();
        } else {
            $query = StockTransaction::with(['item', 'user'])->where('type', 'OUT');
            
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
            }
            
            $transactions = $query->orderBy('tgl', 'desc')->get();
        }
        $pdf = Pdf::loadView('pages.report.out_pdf', compact('transactions'));
        return $pdf->stream('laporan-stok-keluar.pdf');
    }
}
