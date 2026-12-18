
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header p {
            margin: 3px;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        td {
            vertical-align: top;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN DATA BUKU</h2>
        <p><strong>TAMAN BUKU BEBASARI</strong></p>
        <p>Laporan Koleksi Buku</p>
    </div>

    <div class="tanggal">
        Tanggal Cetak: {{ now()->format('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun Terbit</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_buku }}</td>
                    <td>{{ $product->nama_penulis }}</td>
                    <td>{{ $product->category->nama_kategori ?? '-' }}</td>
                    <td class="center">{{ $product->tahun_terbit }}</td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="center">{{ $product->stok }}</td>
                    <td>{{ $product->deskripsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">
                        Belum ada data buku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Taman Buku Bebasari
    </div>

</body>
</html>
