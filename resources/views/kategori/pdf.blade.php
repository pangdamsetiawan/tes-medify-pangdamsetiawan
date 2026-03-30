<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
        footer { position: fixed; bottom: 0px; left: 0px; right: 0px; font-size: 12px; text-align: right; }
    </style>
</head>
<body>
    <h2>Detail Kategori</h2>
    <p><strong>Kode Kategori:</strong> {{ $kategori->kode }}</p>
    <p><strong>Nama Kategori:</strong> {{ $kategori->nama }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategori->masterItems as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td>{{ $item->supplier }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i:s') }}
    </footer>
</body>
</html>