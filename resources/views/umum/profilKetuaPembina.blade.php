@extends('layouts.umum')

@section('title', 'Profil Ketua Pembina')

@section('content')
<!-- Sampul -->
<div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
    <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/55"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            PROFIL KETUA PEMBINA PKK
        </h1>
        <p class="max-w-2xl text-base md:text-lg leading-relaxed">
            Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
            pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
            dan berkualitas.
        </p>

        <nav class="mt-6" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center text-sm md:text-base text-gray-200 gap-2">

                <li>
                    <a href="{{ route('umum.index') }}"
                        class="!text-[#38bdf8] hover:!text-white transition font-medium">
                        Beranda
                    </a>
                </li>

                <li class="opacity-60">›</li>

                <li class="font-semibold text-white">
                    Profil
                </li>

                <li class="opacity-60">›</li>

                <li class="font-semibold text-white">
                    Profil Ketua Pembina PKK
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Konten -->
<div class="container mx-auto px-4 md:px-12 lg:px-20 py-12">
    <div class="bg-white shadow-lg rounded-md p-6 md:p-10">

        @if($pembina)
        <div class="flex flex-col items-left text-left">

            {{-- FOTO --}}
            <div class="w-[220px] md:w-[260px] items-center mx-auto">
                <img src="{{ $pembina->foto
                ? asset('storage/' . $pembina->foto)
                : asset('images/default-user.png') }}" class="w-full h-auto rounded-md shadow-lg object-cover">
            </div>

            {{-- NAMA --}}
            <h3 class="mt-2 text-lg md:text-xl font-semibold text-gray-900 uppercase text-center">
                {{ $pembina->nama }}
            </h3>

            <p class="mt-8 text-gray-600">Profil :</p>
            <p class="mt-1 text-gray-600">
                Nama : {{ $pembina->nama }}{{ $pembina->gelar ? ', ' . $pembina->gelar : '' }}
            </p>

            {{-- TTL --}}
            <p class="mt-1 text-gray-600">
                Lahir : {{ $pembina->tempat_lahir }},
                {{ \Carbon\Carbon::parse($pembina->tanggal_lahir)->translatedFormat('d F Y') }}
            </p>

            {{-- AGAMA --}}
            <p class="mt-1 text-gray-600">
                Agama : {{ $pembina->agama }}
            </p>
        </div>

        {{-- RIWAYAT PENDIDIKAN --}}
        @if(!empty($pembina->riwayat_pendidikan))
        <div class="mt-10">
            <h4 class="text-lg font-semibold mb-3 border-b pb-2">
                Riwayat Pendidikan
            </h4>
            <ul class="pl-4 space-y-2 text-gray-700">
                @foreach($pembina->riwayat_pendidikan as $item)
                <li class="flex items-start">
                    <span class="mr-2">-</span>
                    <span>{{ $item }}</span>
                </li>
                @endforeach
            </ul>

        </div>
        @endif

        {{-- KARIR --}}
        @if(!empty($pembina->karir))
        <div class="mt-8">
            <h4 class="text-lg font-semibold mb-3 border-b pb-2">
                Riwayat Karir
            </h4>
            <ul class="pl-4 space-y-2 text-gray-700">
                @foreach($pembina->karir as $item)
                <li class="flex items-start">
                    <span class="mr-2">-</span>
                    <span>{{ $item }}</span>
                </li>
                @endforeach
            </ul>

        </div>
        @endif

        @else
        {{-- JIKA DATA BELUM ADA --}}
        <div class="text-center py-16 text-gray-500">
            <p class="text-lg font-semibold">Profil Pembina belum tersedia</p>
        </div>
        @endif

    </div>
</div>
@endsection