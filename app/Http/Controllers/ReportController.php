<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function books()
    {
        // Mengambil seluruh data buku beserta kategorinya
        $products = Product::with('category')
            ->orderBy('nama_buku')
            ->get();

        // Membuat dokumen PDF
        $pdf = Pdf::loadView('reports.books', compact('products'))
            ->setPaper('a4', 'landscape');

        // Mengunduh laporan PDF
        return $pdf->download('laporan-data-buku.pdf');
    }
}
