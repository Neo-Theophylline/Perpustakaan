<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from_date;
        $to = $request->to_date;
        $action = $request->action;

        // 1. Ambil data dengan relasi agar tidak berat
        $query = Borrowing::with(['user', 'book']);

        // 2. Filter Tanggal berdasarkan borrow_date
        if ($from && $to) {
            $query->whereBetween('borrow_date', [$from, $to]);
        }
        
        $laporan = $query->latest()->get();

        // 3. Logika Cetak PDF (Versi Anti-IDM Ketat)
        if ($action == 'print') {
            $pdf = Pdf::loadView('laporan.peminjaman_pdf', compact('laporan', 'from', 'to'));
            $pdf->setPaper('A4', 'portrait');

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Laporan-Peminjaman.pdf"',
            ]);
        }

        // 4. Logika Tampilan Preview di Web
        return view('pages.backend.Laporan.index', compact('laporan'));
    }
}
