@extends('layouts.umum')
@section('title', $berita->judul)

<style>
/* ================= SIDEBAR ================= */
.sidebar-title {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.sidebar-title .text {
    font-size: 18px;
    font-weight: 700;
    color: #111827;
}

.sidebar-title .text span {
    font-weight: 400;
    color: #6b7280;
}

.sidebar-line {
    width: 100%;
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    position: relative;
}

.sidebar-line::before {
    content: "";
    position: absolute;
    width: 90px;
    height: 100%;
    background: #38bdf8;
    border-radius: 2px;
}

/* ================= GARIS JUDUL ================= */
.section-title {
    position: relative;
    display: inline-block;
    padding-bottom: 12px;
}

.section-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 70%;
    height: 4px;
    background: linear-gradient(90deg, #38bdf8, #22c55e, #38bdf8);
    border-radius: 999px;
    box-shadow: 0 0 12px rgba(56, 189, 248, 0.6);
}

/* ================= CARD BERITA ================= */
.news-card {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.news-card img {
    transition: transform 0.6s ease;
}

.news-card:hover img {
    transform: scale(1.1);
}
</style>

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-16 py-12">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

        {{-- ================= KONTEN UTAMA ================= --}}
        <div class="lg:col-span-3">

            <div class="flex flex-wrap items-center text-sm text-gray-500 mb-4 gap-2">
                <span class="font-semibold text-blue-600">
                    {{ $berita->kategori->nama_kategori ?? 'Berita PKK' }}
                </span>
                <span>|</span>
                <span>
                    {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
                </span>
            </div>

            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-6">
                {{ $berita->judul }}
            </h1>

            <img src="{{ asset('storage/' . $berita->gambar) }}"
                class="w-full h-[260px] md:h-[420px] object-cover rounded-lg mb-8">

            <div class="ck-content text-gray-800 leading-relaxed text-justify">
                {!! $berita->konten !!}
            </div>
        </div>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="space-y-8 sticky top-24 self-start transition-all duration-300">

            {{-- ================= KATEGORI ================= --}}
            <div class="rounded-md p-5 bg-white shadow-sm">
                <div class="sidebar-title mb-5">
                    <div class="text">KATEGORI <span>BERITA</span></div>
                    <div class="sidebar-line"></div>
                </div>

                <ul class="space-y-2">
                    @foreach ($kategoriBerita as $kat)
                    <li class="flex justify-between text-gray-700 hover:text-blue-600 transition">
                        <span>{{ $kat->nama_kategori }}</span>
                        <span class="text-sm text-gray-400">
                            ({{ $kat->berita_count ?? 0 }})
                        </span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- ================= Pengumuman ================= --}}
            <div class="rounded-md p-5 bg-white shadow-sm">
                <div class="sidebar-title mb-5">
                    <div class="text">PENGUMUMAN <span>KEGIATAN</span></div>
                    <div class="sidebar-line"></div>
                </div>

                <ul class="space-y-4">
                    @forelse ($pengumuman as $item)

                    @php
                    $borderColor = match($item->prioritas) {
                    'urgent' => 'border-red-500',
                    'penting' => 'border-yellow-500',
                    default => 'border-blue-500',
                    };
                    @endphp

                    <li class="border-l-4 {{ $borderColor }} pl-4">
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $item->judul }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ \Carbon\Carbon::parse($item->tanggal_publish)->translatedFormat('d F Y') }}
                        </p>

                        @if(!empty($item->lokasi))
                        <p class="text-xs text-gray-400">
                            {{ $item->lokasi }}
                        </p>
                        @endif
                    </li>

                    @empty
                    <li class="text-sm text-gray-500">
                        Belum ada pengumuman kegiatan.
                    </li>
                    @endforelse
                </ul>
            </div>


        </aside>
    </div>

    {{-- ================= BERITA LAINNYA ================= --}}
    <div class="mt-24">
        <h2 class="text-2xl font-extrabold text-gray-900 mb-10 section-title">
            Berita Lainnya
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse ($beritaLainnya as $item)
            <a href="{{ route('berita.show', $item->id) }}" class="news-card group">

                <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-48 object-cover">

                <div class="p-5">
                    <span class="text-xs text-gray-500 block mb-2">
                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                    </span>

                    <h3 class="text-base font-bold text-gray-800">
                        {{ Str::limit($item->judul, 70) }}
                    </h3>
                </div>

            </a>
            @empty
            <p class="text-gray-500">Belum ada berita lainnya.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection