
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Taman Buku Bebasari</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md p-8">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Edit Kategori Buku
        </h1>

        <p class="text-gray-500 mb-6">
            Taman Buku Bebasari
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('category.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block font-medium text-gray-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text"
                       name="nama_kategori"
                       value="{{ old('nama_kategori', $category->nama_kategori) }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          rows="4"
                          class="w-full border rounded-lg p-3">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Simpan Perubahan
                </button>

                <a href="{{ route('category.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Batal
                </a>
            </div>

        </form>

    </div>

</body>
</html>
