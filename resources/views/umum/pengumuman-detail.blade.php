@extends('layouts.umum')

@section('title', 'Detail Pengumuman')

@section('content')

    {{-- ================= HEADER / HERO ================= --}}
    <div class="relative w-full h-[260px] md:h-[340px] overflow-hidden">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-3">
                {{ $pengumuman->judul }}
            </h1>

            <p class="text-sm md:text-base text-gray-200">
                {{ \Carbon\Carbon::parse($pengumuman->tanggal_publish)->translatedFormat('d F Y') }}
                | Prioritas:
                <span class="uppercase font-semibold">
                    {{ $pengumuman->prioritas }}
                </span>
            </p>
        </div>
    </div>

    {{-- ================= CONTENT ================= --}}
    <div class="max-w-5xl mx-auto px-6 md:px-0 py-14">

        {{-- Isi Pengumuman --}}
        <article class="prose prose-lg max-w-none text-gray-700">
            {!! $pengumuman->isi !!}
        </article>

        {{-- Tombol Kembali --}}
        <div class="mt-12">
            <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600
                      hover:bg-teal-700 text-white font-semibold rounded-lg transition">
                ← Kembali ke Pengumuman
            </a>
        </div>

    </div>

@endsection