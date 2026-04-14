<!DOCTYPE html>
<html>
<head>
    <title>Struk Pengembalian</title>
    <style>
        @page { margin: 5px; }
        body { font-family: 'Courier New', Courier, monospace; font-size: 9pt; line-height: 1.2; padding: 10px; }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; }
        .footer { font-size: 8pt; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="text-center">
        <strong>PERPUSTAKAAN JAYA</strong><br>
        BUKTI PENGEMBALIAN<br>
        ---------------------------
    </div>

    <table>
        <tr><td>No. TRX</td><td>: #{{ $data->id }}</td></tr>
        <tr><td>Tgl Kembali</td><td>: {{ now()->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Member</td><td>: {{ $data->user->name }}</td></tr>
    </table>

    <div class="divider"></div>
    <strong>DETAIL:</strong>
    <table>
        <tr><td colspan="2">{{ $data->book->judul }}</td></tr>
        <tr>
            <td>Status</td>
            <td align="right">DIKEMBALIKAN</td>
        </tr>
        <tr>
            <td>Denda</td>
            <td align="right">Rp {{ number_format($data->fine_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="footer">
        TERIMA KASIH<br>
        Buku telah diterima kembali.
    </div>
</body>
</html>
