<!DOCTYPE html>
<html>
<head>
    <title>Struk Peminjaman</title>
    <style>
        @page { margin: 5px; }
        body {
            font-family: 'Courier New', Courier, monospace; /* Font khas struk */
            font-size: 9pt;
            line-height: 1.2;
            padding: 10px;
        }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; }
        .footer { font-size: 8pt; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="text-center">
        <strong>PERPUSTAKAAN JAYA</strong><br>
        Jl. Banjar No. 123<br>
        ---------------------------
    </div>

    <table>
        <tr><td>No. TRX</td><td>: #{{ $data->id }}</td></tr>
        <tr><td>Tgl</td><td>: {{ $data->borrow_date->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Member</td><td>: {{ $data->user->name }}</td></tr>
    </table>

    <div class="divider"></div>

    <strong>DETAIL PINJAM:</strong>
    <table>
        <tr>
            <td colspan="2">{{ $data->book->judul }}</td>
        </tr>
        <tr>
            <td>1 x Buku</td>
            <td align="right">Tenggat: {{ $data->return_date->format('d/m/Y') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="footer">
        TERIMA KASIH<br>
        Harap Kembalikan Tepat Waktu!<br>
        Denda: Rp 5.000/hari
    </div>
</body>
</html>
