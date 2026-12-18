
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Taman Buku Bebasari</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">

        <div class="text-center mb-6">
            <img src="{{ asset('images/logo-bebasari.png') }}"
                 alt="Logo Taman Buku Bebasari"
                 class="w-20 h-20 object-contain mx-auto mb-3">

            <h1 class="text-2xl font-bold text-gray-800">
                Login Admin
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Taman Buku Bebasari Jakarta
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">
                    Email Admin
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">
                    Password
                </label>
                <input type="password"
                       name="password"
                       placeholder="Masukkan password"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Login
            </button>
        </form>

        <p class="text-center text-gray-400 text-xs mt-6">
            © 2026 Taman Buku Bebasari
        </p>

    </div>

</body>
</html>
