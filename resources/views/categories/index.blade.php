
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Taman Buku Bebasari</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-7xl mx-auto bg-white rounded-xl shadow-md p-6">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Kelola Kategori Buku
            </h1>
            <p class="text-gray-500">Taman Buku Bebasari</p>
        </div>

        <!-- Menu Navigasi -->
        <div class="flex flex-wrap gap-3 mb-6 border-b pb-4">

            <a href="{{ route('product.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg">
                Data Buku
            </a>

            <a href="{{ route('category.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                Kelola Kategori
            </a>

        </div>

        <!-- Tombol Tambah Kategori -->
        <div class="mb-5">
            <a href="{{ route('category.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                + Tambah Kategori
            </a>
        </div>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Kategori -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 border">No</th>
                        <th class="p-3 border">Nama Kategori</th>
                        <th class="p-3 border">Deskripsi</th>
                        <th class="p-3 border">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="p-3 border text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-3 border">
                                {{ $category->nama_kategori }}
                            </td>

                            <td class="p-3 border">
                                {{ $category->deskripsi ?? '-' }}
                            </td>

                            <td class="p-3 border">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('category.edit', $category->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('category.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="p-5 text-center text-gray-500">
                                Belum ada kategori buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
