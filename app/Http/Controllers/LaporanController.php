<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon; // Tambahkan ini untuk urusan tanggal

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from_date;
        $to = $request->to_date;
        $action = $request->action;
        $quick_filter = $request->quick_filter;

        // Logika Quick Filter (Otomatis mengisi $from dan $to)
        if ($quick_filter) {
            $to = Carbon::now()->format('Y-m-d'); // Hari ini

            if ($quick_filter == '1_day') {
                $from = Carbon::now()->subDay()->format('Y-m-d');
            } elseif ($quick_filter == '1_week') {
                $from = Carbon::now()->subWeek()->format('Y-m-d');
            } elseif ($quick_filter == '1_month') {
                $from = Carbon::now()->subMonth()->format('Y-m-d');
            } elseif ($quick_filter == '1_year') {
                $from = Carbon::now()->subYear()->format('Y-m-d');
            }
        }

        // 1. Ambil data dengan relasi
        $query = Borrowing::with(['user', 'book']);

        // 2. Filter Tanggal berdasarkan borrow_date
        if ($from && $to) {
            $query->whereBetween('borrow_date', [$from, $to]);
        }

        $laporan = $query->latest()->get();

        // 3. Logika Cetak PDF
        if ($action == 'print') {
            $pdf = Pdf::loadView('laporan.peminjaman_pdf', compact('laporan', 'from', 'to'));
            $pdf->setPaper('A4', 'portrait');

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Laporan-Peminjaman-' . $from . '-to-' . $to . '.pdf"',
            ]);
        }

        // 4. Logika Tampilan Preview (Kirim $from dan $to balik ke view agar input date terisi)
        return view('pages.backend.Laporan.index', compact('laporan', 'from', 'to'));
    }

    // 1. Fungsi Struk Pinjam (Saat Diterima)
    public function cetakStruk($id)
    {
        $data = Borrowing::with(['user', 'book'])->findOrFail($id);
        $pdf = Pdf::loadView('laporan.struk_peminjaman', compact('data'));
        $pdf->setPaper([0, 0, 226, 450], 'portrait');
        return $pdf->stream('Struk-Pinjam-' . $id . '.pdf');
    }

    // 2. Fungsi Struk Kembali (Saat Dikembalikan)
    public function cetakStrukKembali($id)
    {
        $data = Borrowing::with(['user', 'book'])->findOrFail($id);
        $pdf = Pdf::loadView('laporan.struk_pengembalian', compact('data'));
        $pdf->setPaper([0, 0, 226, 450], 'portrait');
        return $pdf->stream('Struk-Kembali-' . $id . '.pdf');
    }
}
