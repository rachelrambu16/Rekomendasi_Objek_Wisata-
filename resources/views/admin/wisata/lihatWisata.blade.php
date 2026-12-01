
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Wisata - Jelajah Jogja</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f0f9f7] min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="{{ route('dashboard') }}"
               class="text-xl font-extrabold text-[#064e49]">
                Jelajah Jogja<span class="text-teal-500">.</span>
            </a>

            <span class="text-sm font-semibold text-teal-700">
                Admin
            </span>

        </div>
    </nav>

    <!-- Konten -->
    <main class="max-w-5xl mx-auto px-6 py-10">
        <!-- Detail Wisata -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <!-- Gambar Wisata -->
            <div class="w-full h-64 md:h-96 bg-gray-100">

                @if ($wisata->gambar)

                    <img src="{{ asset('storage/' . $wisata->gambar) }}"
                         alt="{{ $wisata->nama_wisata }}"
                         class="w-full h-full object-cover">

                @else

                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        Gambar belum tersedia
                    </div>

                @endif

            </div>

            <!-- Informasi Wisata -->
            <div class="p-6 md:p-8">

                <h1 class="text-3xl font-extrabold text-gray-800">
                    {{ $wisata->nama_wisata }}
                </h1>

                <!-- Kategori -->
                <div class="flex flex-wrap gap-2 mt-4">

                    @forelse ($wisata->kategoris as $kategori)

                        <span class="bg-teal-50 text-teal-700 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $kategori->nama_kategori }}
                        </span>

                    @empty

                        <span class="text-gray-400 text-sm">
                            Belum ada kategori
                        </span>

                    @endforelse

                </div>

                <!-- Deskripsi -->
                <div class="mt-6">
                    <h2 class="text-lg font-bold text-gray-800">
                        Deskripsi
                    </h2>

                    <p class="text-gray-600 mt-2 leading-relaxed">
                        {{ $wisata->deskripsi }}
                    </p>
                </div>

                <!-- Informasi lainnya -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

                    <!-- Lokasi -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">
                            Lokasi
                        </p>

                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $wisata->lokasi }}
                        </p>
                    </div>

                    <!-- Alamat -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">
                            Alamat
                        </p>

                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $wisata->alamat }}
                        </p>
                    </div>

                    <!-- Harga -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">
                            Estimasi Biaya per Orang
                        </p>

                        <p class="font-semibold text-teal-700 mt-1">
                            @if ((float) $wisata->harga_tiket <= 0)
                                Gratis
                            @else
                                Rp{{ number_format((float) $wisata->harga_tiket, 0, ',', '.') }}
                            @endif
                        </p>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">
                            Jam Operasional
                        </p>

                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $wisata->jam_operasional }}
                        </p>
                    </div>

                    <!-- Suasana -->
                    <div class="bg-gray-50 rounded-xl p-4 md:col-span-2">
                        <p class="text-sm text-gray-500">
                            Suasana
                        </p>

                        <p class="font-semibold text-gray-800 mt-1">
                            {{ is_array($wisata->suasana) ? implode(', ', $wisata->suasana) : $wisata->suasana }}
                        </p>
                    </div>

                </div>

                <!-- Tombol Kembali dan Edit -->
<div class="mt-8 flex justify-between items-center">

    <!-- Tombol Kembali -->
    <a href="{{ route('admin.wisata.index') }}"
       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold">
        Kembali
    </a>

    <!-- Tombol Edit -->
    <a href="{{ route('admin.wisata.edit', $wisata->id) }}"
       class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-xl font-semibold">
        Edit Wisata
    </a>

</div>

            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-gray-400 py-6 mt-8">
        &copy; 2026 Jelajah Jogja. Admin Panel.
    </footer>

</body>
</html>
