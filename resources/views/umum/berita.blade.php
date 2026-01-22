@extends('layouts.umum')
@section('title', 'Berita')

<style>
/* ===== (SEMUA STYLE ASLI TETAP) ===== */
.ck-content ul {
    list-style-type: disc;
    padding-left: 1.5rem;
}

.ck-content ol {
    list-style-type: decimal;
    padding-left: 1.5rem;
}

.ck-content p {
    margin-bottom: 0.75rem;
}

.ck-content h1,
.ck-content h2,
.ck-content h3 {
    font-weight: 700;
    margin-bottom: 0.75rem;
}

/* Animasi */
@keyframes fadeSlideUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }

    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.scroll-animate {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.scroll-animate.show {
    opacity: 1;
    transform: translateY(0);
}

/* Hover */
.berita-img-wrapper {
    overflow: hidden;
    border-radius: 8px;
    position: relative;
}

.berita-img {
    transition: transform 0.6s ease;
}

.berita-img-wrapper:hover .berita-img {
    transform: scale(1.1);
}
</style>

@section('content')

{{-- ===== HEADER ===== --}}
<div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
    <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/55"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">BERITA</h1>
        <p class="max-w-2xl text-base md:text-lg">
            Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis pemerintah.
        </p>

        <nav class="mt-6 scroll-animate" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center text-sm md:text-base text-gray-200 gap-2">
                <li>
                    <a href="{{ route('umum.index') }}"
                        class="!text-[#38bdf8] hover:!text-white transition font-medium">
                        Beranda
                    </a>
                </li>
                <li class="opacity-60">›</li>
                <li class="font-semibold text-white">Informasi</li>
                <li class="opacity-60">›</li>
                <li class="font-semibold text-white">Berita</li>
            </ol>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 md:px-16 py-14">

    {{-- ===== SEARCH ===== --}}
    <form method="GET" action="{{ route('berita') }}" class="mb-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="judul" value="{{ request('judul') }}" placeholder="Cari judul berita..."
                class="w-full border rounded-md px-4 py-2">

            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                class="w-full border rounded-md px-4 py-2">

            <button type="submit" class="bg-blue-600 text-white rounded-md px-8 py-2 hover:bg-blue-700">
                Cari Berita
            </button>
        </div>
    </form>

    {{-- ===== LIST BERITA ===== --}}
    <div class="space-y-10">

        @forelse ($beritaumum as $item)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start scroll-animate">

            <a href="{{ route('berita.show', $item->id) }}">
                <div class="md:col-span-1 berita-img-wrapper">
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                        class="w-full h-[200px] object-cover berita-img">
                </div>
            </a>

            <div class="md:col-span-2">
                <div class="flex items-center gap-4 mb-3">
                    <span class="px-3 py-1 text-sm bg-blue-600 text-white rounded">
                        {{ $item->kategori->nama_kategori ?? 'Berita PKK' }}
                    </span>
                    <span class="text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($item->tanggal_publish)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <a href="{{ route('berita.show', $item->id) }}">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-3">
                        {{ $item->judul }}
                    </h3>
                </a>

                <p class="text-gray-600">
                    {{ Str::limit(strip_tags($item->ringkasan), 300) }}
                </p>
            </div>
        </div>

        @empty
        {{-- ===== ERROR HANDLING ===== --}}
        <div class="text-center py-20 rounded-xl">
            <h3 class="text-xl font-semibold text-gray-700 mb-2">
                @if(request('judul') || request('tanggal'))
                Berita Tidak Ditemukan
                @else
                Belum Ada Berita
                @endif
            </h3>

            <p class="text-gray-500 max-w-md mx-auto">
                @if(request()->filled('judul') || request()->filled('tanggal'))
            <p class="text-gray-500">
                Coba gunakan kata kunci atau tanggal yang berbeda.
            </p>

            {{-- Tombol reset --}}
            <a href="{{ route('berita') }}"
                class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Tampilkan Semua Berita
            </a>
            @else
            <p class="text-gray-500">
                Berita akan ditampilkan setelah admin menambahkan data.
            </p>
            @endif
            </p>
        </div>
        @endforelse

    </div>
</div>
@endsection