@extends('layouts.umum')
@section('title', 'Pengumuman')

<style>
    /* From Uiverse.io by Voxybuns */
    button {
        /* Variables */
        --button_radius: 0.75em;
        --button_color: #e8e8e8;
        --button_outline_color: #000000;
        font-size: 17px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        border-radius: var(--button_radius);
        background: var(--button_outline_color);
    }

    .button_top {
        display: block;
        box-sizing: border-box;
        border: 2px solid var(--button_outline_color);
        border-radius: var(--button_radius);
        padding: 0.75em 1.5em;
        background: var(--button_color);
        color: var(--button_outline_color);
        transform: translateY(-0.2em);
        transition: transform 0.1s ease;
    }

    button:hover .button_top {
        /* Pull the button upwards when hovered */
        transform: translateY(-0.33em);
    }

    button:active .button_top {
        /* Push the button downwards when pressed */
        transform: translateY(0);
    }
</style>

@section('content')

    {{-- ================= HERO SECTION ================= --}}
    <div class="relative overflow-hidden">
        <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
            <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/55"></div>

            <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
                <h1 class="text-3xl md:text-5xl font-extrabold mb-4 scroll-animate">
                    PENGUMUMAN
                </h1>
                <p class="max-w-2xl text-base md:text-lg leading-relaxed scroll-animate">
                    Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
                    pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
                    dan berkualitas.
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
                        <li class="font-semibold text-white">Pengumuman</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    {{-- ================= MAIN CONTENT ================= --}}
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-12">
        {{-- PENGUMUMAN GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($pengumuman as $item)
                    <article
                        class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 
                                                                      overflow-hidden border border-gray-200 transform hover:-translate-y-1">

                        {{-- PRIORITY HEADER --}}
                        <div class="relative h-100px overflow-hidden">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="{{ $item->judul }}">
                            @else
                                <div
                                    class="w-full h-[90px] flex items-center justify-center 
                                                                                              @if($item->prioritas == 'urgent') bg-red-500
                                                                                              @elseif($item->prioritas == 'penting') bg-orange-400
                                                                                              @else bg-gradient-to-br from-blue-500 to-blue-600 @endif">
                                </div>
                            @endif

                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold 
                                                                               @if($item->prioritas == 'urgent') bg-red-600 text-white
                                                                               @elseif($item->prioritas == 'penting') bg-yellow-500 text-gray-900
                                                                               @else bg-blue-600 text-white @endif">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ strtoupper($item->prioritas ?? 'INFO') }}
                                </span>
                            </div>

                            {{-- NEW BADGE --}}
                            @if($item->created_at->diffInDays(now()) < 3)
                                <div class="absolute top-4 right-4">
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs font-bold rounded-full animate-pulse">
                                        BARU
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- CONTENT --}}
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>{{ \Carbon\Carbon::parse($item->tanggal_publish)->translatedFormat('d F Y') }}</span>

                                <svg class="w-4 h-4 ml-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $item->created_at->diffForHumans() }}</span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-700 transition-colors">
                                {{ $item->judul }}
                            </h3>

                            <p class="text-gray-600 leading-relaxed mb-4 line-clamp-2">
                                {!! \Illuminate\Support\Str::limit(strip_tags($item->isi), 120) !!}
                            </p>

                            {{-- TAGS --}}
                            @if($item->kategori)
                                <div class="mb-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $item->kategori }}
                                    </span>
                                </div>
                            @endif

                            {{-- READ MORE --}}
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <a href="{{ route('pengumuman.detail', [
                    'prioritas' => $item->prioritas,
                    'id' => $item->id
                ]) }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800
                                              transition-colors group-hover:translate-x-1 duration-300">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>

                            </div>
                        </div>
                    </article>
            @empty
                {{-- EMPTY STATE --}}
                <div class="col-span-full">
                    <div class="text-center py-20">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 mx-auto mb-6 text-gray-300">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-700 mb-3">Belum Ada Pengumuman</h3>
                            <p class="text-gray-500 mb-6">
                                Saat ini belum ada pengumuman yang tersedia. Silakan kembali lagi nanti.
                            </p>
                            <!-- From Uiverse.io by Voxybuns -->
                            <button onclick="window.location='{{ route('umum.index') }}'">
                                <span class="button_top"> Kembali Ke Beranda </span>
                            </button>

                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- STYLES FOR ANIMATIONS --}}
    <style>
        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .animate-shimmer {
            animation: shimmer 3s infinite;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }
    </style>

@endsection