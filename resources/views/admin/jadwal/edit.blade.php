
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal - ALTERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5FAF9] text-[#14566A]">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col border-r border-[#E3EEEB] bg-white px-5 py-7">

        <div class="mb-10 flex justify-center px-2">
            <img src="{{ Storage::disk('s3')->url('logo-altera.png') }}"
                 alt="Logo ALTERA"
                 class="h-auto w-44 object-contain">
        </div>

        <nav class="flex flex-col gap-2">

            <a href="{{ route('admin.kegiatan.index') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Katalog Wisata
            </a>

            <a href="{{ route('admin.jadwal.index') }}"
               class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                Jadwal & Kuota
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                FAQ
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Data Pemesanan
            </a>

            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] transition hover:bg-[#EAF5F2] hover:text-[#087F83]">
                Laporan
            </a>

        </nav>

        <div class="mt-auto border-t border-[#E3EEEB] pt-5">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit"
                    onclick="return confirm('Apakah Anda yakin ingin logout?')"
                    class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="ml-64 min-h-screen px-10 py-9">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-[#14566A]">
                Edit Jadwal Wisata
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Ubah informasi jadwal dan kuota kegiatan wisata.
            </p>
        </div>

        <!-- FORM EDIT -->
        <div class="max-w-3xl rounded-xl border border-[#E3EEEB] bg-white p-8 shadow-sm">

            <form action="{{ route('admin.jadwal.update', $jadwal->id_jadwal) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- KEGIATAN -->
                <div class="mb-6">
                    <label for="id_kegiatan"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Nama Kegiatan Wisata
                    </label>

                    <select name="id_kegiatan"
                            id="id_kegiatan"
                            required
                            class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 text-sm focus:border-[#087F83] focus:outline-none">

                        @foreach ($kegiatan as $item)
                            <option value="{{ $item->id_kegiatan }}"
                                {{ old('id_kegiatan', $jadwal->id_kegiatan) == $item->id_kegiatan ? 'selected' : '' }}>
                                {{ $item->nama_kegiatan }}
                            </option>
                        @endforeach

                    </select>

                    @error('id_kegiatan')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TANGGAL -->
                <div class="mb-6">
                    <label for="tanggal"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Tanggal Kegiatan
                    </label>

                    <input type="date"
                           name="tanggal"
                           id="tanggal"
                           value="{{ old('tanggal', $jadwal->tanggal) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 text-sm focus:border-[#087F83] focus:outline-none">

                    @error('tanggal')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- JAM -->
                <div class="mb-6">
                    <label for="jam"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Jam Kegiatan
                    </label>

                    <input type="time"
                           name="jam"
                           id="jam"
                           value="{{ old('jam', substr($jadwal->jam, 0, 5)) }}"
                           required
                           class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 text-sm focus:border-[#087F83] focus:outline-none">

                    @error('jam')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- KUOTA -->
                <div class="mb-8">
                    <label for="kuota"
                           class="mb-2 block text-sm font-semibold text-[#14566A]">
                        Kuota Peserta
                    </label>

                    <input type="number"
                           name="kuota"
                           id="kuota"
                           value="{{ old('kuota', $jadwal->kuota) }}"
                           min="1"
                           max="100"
                           required
                           class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 text-sm focus:border-[#087F83] focus:outline-none">

                    @error('kuota')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-400">
                        Kuota minimal 1 dan maksimal 100 peserta.
                    </p>
                </div>

                <!-- TOMBOL -->
                <div class="flex justify-end gap-3 border-t border-[#E3EEEB] pt-6">

                    <a href="{{ route('admin.jadwal.index') }}"
                       class="rounded-lg border border-[#D5E5E1] px-5 py-3 text-sm font-semibold text-[#52666A] transition hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-[#087F83] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14566A]">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
