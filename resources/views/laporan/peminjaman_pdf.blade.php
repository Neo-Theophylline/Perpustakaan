<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .text-center { text-align: center; }
        .header { margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header text-center">
        <h2>LAPORAN PEMINJAMAN PERPUSTAKAAN</h2>
        <p>Periode: {{ $from ?? 'Semua' }} s/d {{ $to ?? 'Semua' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->user->name ?? 'User Terhapus' }}</td>
                <td>{{ $row->book->judul ?? 'Buku Terhapus' }}</td>
                <td>{{ $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-' }}</td>
                <td>{{ $row->return_date ? $row->return_date->format('d/m/Y') : '-' }}</td>
                <td>Rp {{ number_format($row->fine_amount, 0, ',', '.') }}</td>
                <td>{{ strtoupper($row->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- <div style="margin-top: 30px; float: right; text-align: center;">
        <p>Banjar, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>( Petugas Perpustakaan )</strong></p>
    </div> --}}
</body>
</html>
