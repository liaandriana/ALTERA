
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - ALTERA</title>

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
               class="flex items-center gap-3 rounded-lg bg-[#087F83] px-4 py-3 text-sm font-semibold text-white">
                <span>▦</span>
                Katalog Wisata
            </a>

            <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] hover:bg-[#EAF5F2]">
                <span>▤</span> Jadwal & Kuota
            </a>

            <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] hover:bg-[#EAF5F2]">
                <span>☷</span> FAQ
            </a>

            <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] hover:bg-[#EAF5F2]">
                <span>▣</span> Data Pemesanan
            </a>

            <a href="#" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-[#52666A] hover:bg-[#EAF5F2]">
                <span>▥</span> Laporan
            </a>

        </nav>
    </aside>


    <!-- KONTEN UTAMA -->
    <main class="ml-64 min-h-screen px-10 py-9">

        <div class="mb-8">
            <a href="{{ route('admin.kegiatan.index') }}"
               class="mb-4 inline-flex items-center gap-2 text-sm text-[#087F83] hover:text-[#14566A]">
                ← Kembali ke Katalog
            </a>

            <h1 class="text-2xl font-bold text-[#14566A]">
                Edit Kegiatan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi kegiatan wisata ALTERA.
            </p>
        </div>


        <!-- FORM EDIT -->
        <div class="max-w-4xl rounded-xl border border-[#E3EEEB] bg-white p-8 shadow-sm">

            <form action="{{ route('admin.kegiatan.update', $kegiatan->id_kegiatan) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">

                @csrf
                @method('PUT')


                <!-- NAMA KEGIATAN -->
                <div>
                    <label for="nama_kegiatan" class="mb-2 block text-sm font-semibold">
                        Nama Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="nama_kegiatan"
                           name="nama_kegiatan"
                           value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                           class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 
                           text-sm outline-none focus:border-[#087F83] focus:ring-2 
                           focus:ring-[#087F83]/10"
                           required>

                    @error('nama_kegiatan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <!-- GAMBAR -->
                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Gambar Kegiatan
                    </label>

                    @if ($kegiatan->gambar)
                        <div class="mb-3">
                            <p class="mb-2 text-xs text-gray-500">Gambar saat ini:</p>
                            <img src="{{ Storage::disk('s3')->url($kegiatan->gambar) }}"
                                 alt="{{ $kegiatan->nama_kegiatan }}"
                                 class="h-40 w-64 rounded-lg border border-[#E3EEEB] 
                                 object-cover">
                        </div>
                    @endif
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           accept="image/*"
                           class="w-full rounded-lg border border-[#D5E5E1] 
                           bg-white text-sm file:mr-4 file:border-0 file:bg-[#EAF5F2] 
                           file:px-4 file:py-3 file:font-medium file:text-[#087F83]">

                    <p class="mt-2 text-xs text-gray-400">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </p>
                    @error('gambar')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <!-- DESKRIPSI -->
                <div>
                    <label for="deskripsi" class="mb-2 block text-sm font-semibold">
                        Deskripsi Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="5"
                              class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 
                              text-sm outline-none focus:border-[#087F83] focus:ring-2 
                              focus:ring-[#087F83]/10"
                              required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- RENCANA KEGIATAN -->
                <div>
                    <label for="rencana_kegiatan" class="mb-2 block text-sm font-semibold">
                        Rencana Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <textarea id="rencana_kegiatan"
                            name="rencana_kegiatan"
                            rows="4"
                            placeholder="Jelaskan tahapan atau susunan kegiatan wisata..."
                            class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 
                            text-sm outline-none focus:border-[#087F83] focus:ring-2 
                            focus:ring-[#087F83]/10"
                            required>{{ old('rencana_kegiatan', $kegiatan->rencana_kegiatan) }}</textarea>

                    @error('rencana_kegiatan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- FASILITAS -->
                <div>
                    <label for="fasilitas" class="mb-2 block text-sm font-semibold">
                        Fasilitas <span class="text-red-500">*</span>
                    </label>

                    <textarea id="fasilitas"
                            name="fasilitas"
                            rows="4"
                            placeholder="Jelaskan fasilitas yang disediakan..."
                            class="w-full rounded-lg border border-[#D5E5E1] px-4 py-3 
                            text-sm outline-none focus:border-[#087F83] focus:ring-2 
                            focus:ring-[#087F83]/10"
                            required>{{ old('fasilitas', $kegiatan->fasilitas) }}</textarea>

                    @error('fasilitas')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <!-- HARGA DAN LOKASI -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="harga" class="mb-2 block text-sm font-semibold">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                               id="harga"
                               name="harga"
                               min="1"
                               value="{{ old('harga', $kegiatan->harga) }}"
                               class="w-full rounded-lg border border-[#D5E5E1] 
                               px-4 py-3 text-sm outline-none focus:border-[#087F83] 
                               focus:ring-2 focus:ring-[#087F83]/10"
                               required>

                        @error('harga')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lokasi" class="mb-2 block text-sm font-semibold">
                            Lokasi <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               id="lokasi"
                               name="lokasi"
                               value="{{ old('lokasi', $kegiatan->lokasi) }}"
                               class="w-full rounded-lg border border-[#D5E5E1] 
                               px-4 py-3 text-sm outline-none focus:border-[#087F83] 
                               focus:ring-2 focus:ring-[#087F83]/10"
                               required>

                        @error('lokasi')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- STATUS -->
                <div>
                    <label for="status_kegiatan" class="mb-2 block text-sm font-semibold">
                        Status Kegiatan <span class="text-red-500">*</span>
                    </label>

                    <select id="status_kegiatan"
                            name="status_kegiatan"
                            class="w-full rounded-lg border border-[#D5E5E1] bg-white px-4 py-3 
                            text-sm outline-none focus:border-[#087F83] focus:ring-2 
                            focus:ring-[#087F83]/10"
                            required>

                        <option value="aktif"
                            {{ old('status_kegiatan', $kegiatan->status_kegiatan) == 'aktif' ? 
                            'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status_kegiatan', $kegiatan->status_kegiatan) 
                            == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status_kegiatan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <!-- TOMBOL -->
                <div class="flex justify-end gap-3 border-t border-[#E3EEEB] pt-6">

                    <a href="{{ route('admin.kegiatan.index') }}"
                       class="rounded-lg border border-[#D5E5E1] px-5 py-3 text-sm 
                       font-medium text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-lg bg-[#087F83] px-6 py-3 text-sm 
                            font-semibold text-white shadow-sm transition hover:bg-[#14566A]">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </main>
</div>

</body>
</html>
