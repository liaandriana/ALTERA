
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | ALTERA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f8f6] flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <!-- Logo -->
        <div class="text-center mb-8">
            <img
                src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                alt="Logo ALTERA"
                class="h-16 mx-auto mb-4"
            >

            <h1 class="text-2xl font-bold text-[#245b52]">
                Admin Login
            </h1>

            <p class="text-gray-500 text-sm mt-2">
                Silakan masuk untuk mengelola website ALTERA
            </p>
        </div>

        <!-- Pesan Error -->
        @if (session('error'))
            <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg mb-5">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <!-- Username -->
            <div class="mb-5">
                <label for="username"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#4b9b87]
                    focus:border-transparent"
                >
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#4b9b87]
                    focus:border-transparent"
                >
            </div>

            <!-- Tombol Login -->
            <button
                type="submit"
                class="w-full bg-[#357c6d] hover:bg-[#286557]
                text-white font-semibold py-3 rounded-lg transition duration-200"
            >
                Masuk
            </button>

        </form>

        <p class="text-center text-xs text-gray-400 mt-8">
            © 2026 ALTERA. All Rights Reserved.
        </p>

    </div>

</body>
</html>
