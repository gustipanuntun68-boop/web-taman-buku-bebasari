
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Taman Buku Bebasari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>

<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow">

        <!-- Header Logo -->
        <div class="flex items-center gap-4 mb-6">
            <img src="{{ asset('images/logo-bebasari.png') }}"
                 alt="Logo Bebasari"
                 class="w-20 h-20 object-contain">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Taman Buku Bebasari
                </h1>
                <p class="text-gray-500 text-sm">
                    Taman Buku Rakyat Banyak
                </p>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <div class="flex flex-wrap gap-3 mb-6 border-b pb-4">
            <a href="{{ route('product.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                <span class="material-icons align-middle text-sm">menu_book</span>
                Data Buku
            </a>

            <a href="{{ route('category.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg">
                <span class="material-icons align-middle text-sm">category</span>
                Kelola Kategori
            </a>
        </div>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tombol Tambah dan PDF -->
        <div class="flex flex-wrap gap-3 mb-5">

            <button onclick="toggle_modal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <span class="material-icons align-middle text-sm">add</span>
                Tambah Buku
            </button>

            <!-- Tombol Cetak PDF -->
            <a href="{{ route('report.books.pdf') }}"
               target="_blank"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                <span class="material-icons align-middle text-sm">
                    picture_as_pdf
                </span>
                Cetak Laporan PDF
            </a>

        </div>

        <!-- Tabel Buku -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse">

                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="border p-3">Nama Buku</th>
                        <th class="border p-3">Nama Penulis</th>
                        <th class="border p-3">Kategori</th>
                        <th class="border p-3">Tahun Terbit</th>
                        <th class="border p-3">Harga</th>
                        <th class="border p-3">Stok</th>
                        <th class="border p-3">Deskripsi</th>
                        <th class="border p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                    <tr class="text-center hover:bg-gray-50">

                        <td class="border p-3">
                            {{ $product->nama_buku }}
                        </td>

                        <td class="border p-3">
                            {{ $product->nama_penulis }}
                        </td>

                        <td class="border p-3">
                            {{ $product->category->nama_kategori ?? '-' }}
                        </td>

                        <td class="border p-3">
                            {{ $product->tahun_terbit }}
                        </td>

                        <td class="border p-3">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>

                        <td class="border p-3">
                            {{ $product->stok }}
                        </td>

                        <td class="border p-3">
                            {{ $product->deskripsi }}
                        </td>

                        <td class="border p-3 text-center">
                            <div class="flex items-center justify-center gap-5">

                                <!-- Tombol Edit -->
                                <button type="button"
                                    onclick="toggle_edit(@js($product))"
                                    class="text-green-600 font-medium">
                                    <span class="material-icons">edit</span>
                                </button>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('product.destroy', $product->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                        class="text-red-600 font-medium">
                                        <span class="material-icons">delete</span>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="border p-4 text-center text-gray-500">
                            Belum ada data buku.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- Tombol Logout -->
        <div class="flex justify-end mt-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    onclick="return confirm('Apakah Anda yakin ingin logout?')"
                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- Modal Tambah Buku -->
    <div id="modal-tambah-item"
         class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">

        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-lg max-h-screen overflow-y-auto">

            <h2 class="text-lg font-bold mb-4">Tambah Buku</h2>

            <form action="{{ route('product.store') }}" method="POST">
                @csrf

                <label class="text-sm">Nama Buku</label>
                <input type="text" name="nama_buku"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Nama Penulis</label>
                <input type="text" name="nama_penulis"
                    class="w-full border p-2 mb-3 rounded" required>

                <!-- Pilihan Kategori -->
                <label class="text-sm">Kategori Buku</label>
                <select name="category_id"
                    class="w-full border p-2 mb-3 rounded">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach

                </select>

                <label class="text-sm">Tahun Terbit</label>
                <input type="number" name="tahun_terbit"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Harga</label>
                <input type="number" name="harga"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Stok</label>
                <input type="number" name="stok"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Deskripsi</label>
                <textarea name="deskripsi"
                    class="w-full border p-2 mb-3 rounded"></textarea>

                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="toggle_modal()"
                        class="text-red-500">
                        Batal
                    </button>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div id="modal-edit-buku"
         class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">

        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-lg max-h-screen overflow-y-auto">

            <h2 class="text-lg font-bold mb-4">Edit Buku</h2>

            <form id="form-edit" method="POST">
                @csrf
                @method('PUT')

                <label class="text-sm">Nama Buku</label>
                <input type="text" id="edit_nama_buku" name="nama_buku"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Nama Penulis</label>
                <input type="text" id="edit_nama_penulis" name="nama_penulis"
                    class="w-full border p-2 mb-3 rounded" required>

                <!-- Pilihan Kategori Edit -->
                <label class="text-sm">Kategori Buku</label>
                <select id="edit_category_id" name="category_id"
                    class="w-full border p-2 mb-3 rounded">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach

                </select>

                <label class="text-sm">Tahun Terbit</label>
                <input type="number" id="edit_tahun_terbit" name="tahun_terbit"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Harga</label>
                <input type="number" id="edit_harga" name="harga"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Stok</label>
                <input type="number" id="edit_stok" name="stok"
                    class="w-full border p-2 mb-3 rounded" required>

                <label class="text-sm">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi"
                    class="w-full border p-2 mb-3 rounded"></textarea>

                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="close_edit_modal()"
                        class="text-red-500">
                        Batal
                    </button>

                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-buku');
            const form = document.getElementById('form-edit');

            form.action = '/product/' + item.id;

            document.getElementById('edit_nama_buku').value = item.nama_buku ?? '';
            document.getElementById('edit_nama_penulis').value = item.nama_penulis ?? '';
            document.getElementById('edit_category_id').value = item.category_id ?? '';
            document.getElementById('edit_tahun_terbit').value = item.tahun_terbit ?? '';
            document.getElementById('edit_harga').value = item.harga ?? '';
            document.getElementById('edit_stok').value = item.stok ?? '';
            document.getElementById('edit_deskripsi').value = item.deskripsi ?? '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_edit_modal() {
            const modal = document.getElementById('modal-edit-buku');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>
