@extends('layouts.umum')

@section('title', 'Profil Ketua & Pengurus PKK')

@section('content')

    <!-- =================== SAMPUL =================== -->
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
                PROFIL KETUA & PENGURUS PKK
            </h1>
            <p class="max-w-2xl text-base md:text-lg leading-relaxed">
                Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis pemerintah
                dalam mewujudkan keluarga yang sejahtera, mandiri, dan berkualitas.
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
                        Profil Ketua & Pengurus PKK
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- =================== KONTEN =================== -->
    <div class="container mx-auto px-3 md:px-12 lg:px-20 py-12">

        <!-- =================== PEMIMPIN =================== -->
        <div class="bg-white shadow-lg p-8 mb-14 rounded-md">
            <div class="flex flex-col items-center text-center">

                @if($pemimpin)
                        <div class="w-[220px] md:w-[260px] mx-auto">
                            <img src="{{ $pemimpin->foto
                    ? asset('storage/' . $pemimpin->foto)
                    : asset('images/default-user.png') }}" class="w-full h-auto rounded-sm object-cover">
                        </div>

                        <h3 class="mt-6 text-lg md:text-xl font-semibold uppercase">
                            {{ $pemimpin->nama }}{{ $pemimpin->gelar ? ', ' . $pemimpin->gelar : '' }}
                        </h3>

                        <p class="mt-2 text-gray-700 uppercase">
                            {{ $pemimpin->jabatan }}
                        </p>

                        <p class="text-gray-700 uppercase">
                            Periode {{ $pemimpin->periode_awal }} – {{ $pemimpin->periode_akhir }}
                        </p>
                @else
                    <p class="text-gray-500">Data pemimpin belum tersedia.</p>
                @endif
            </div>

            <div class="bg-white shadow-sm p-6">

                <h2 class="text-center text-xl md:text-2xl font-bold mb-8">
                    SUSUNAN PENGURUS TP PKK PROVINSI PAPUA SELATAN<br>
                    <span class="text-base font-medium">MASA BAKTI 2025 – 2030</span>
                </h2>

                @php
                    $urutanBagian = [
                        'Ketua',
                        'Sekretariat',
                        'POKJA I',
                        'POKJA II',
                        'POKJA III',
                        'POKJA IV',
                        'POKSUS',
                        'STAFF AHLI',
                    ];

                    $urutanJabatan = [
                        'Ketua' => ['Ketua'],

                        'Sekretariat' => [
                            'Sekretaris',
                            'Sekretaris I',
                            'Bendahara',
                        ],

                        'POKJA I' => [
                            'Ketua Pokja I',
                            'Wakil Ketua Pokja I',
                            'Sekretaris Pokja I',
                            'Anggota Pokja I',
                        ],

                        'POKJA II' => [
                            'Ketua Pokja II',
                            'Wakil Ketua Pokja II',
                            'Sekretaris Pokja II',
                            'Anggota Pokja II',
                        ],

                        'POKJA III' => [
                            'Ketua Pokja III',
                            'Wakil Ketua Pokja III',
                            'Sekretaris Pokja III',
                            'Anggota Pokja III',
                        ],

                        'POKJA IV' => [
                            'Ketua Pokja IV',
                            'Wakil Ketua Pokja IV',
                            'Sekretaris Pokja IV',
                            'Anggota Pokja IV',
                        ],

                        'POKSUS' => [
                            'Ketua Poksus',
                            'Wakil Ketua Poksus',
                            'Sekretaris Poksus',
                            'Anggota Poksus',
                        ],

                        'STAFF AHLI' => [
                            'Staff Ahli',
                        ],
                    ];
                @endphp

                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-400 border-collapse text-sm md:text-base">
                        <tbody>

                            @foreach($urutanBagian as $bagian)
                                @if(isset($pengurus[$bagian]) && $pengurus[$bagian]->count())

                                    <!-- HEADER BAGIAN -->
                                    <tr class="bg-gray-100">
                                        <td colspan="2" class="border border-gray-400 px-4 py-2 font-bold text-center uppercase">
                                            {{ $bagian }}
                                        </td>
                                    </tr>

                                    @php
                                        $items = $pengurus[$bagian]->sortBy(function ($item) use ($bagian, $urutanJabatan) {
                                            return array_search(
                                                $item->jabatan,
                                                $urutanJabatan[$bagian] ?? []
                                            ) ?? 999;
                                        });
                                    @endphp

                                    <!-- ISI BAGIAN -->
                                    @foreach($items as $item)
                                        <tr>
                                            <td class="border border-gray-400 px-4 py-3 font-semibold">
                                                {{ $item->jabatan }}
                                            </td>
                                            <td class="border border-gray-400 px-4 py-3">
                                                {{ $item->nama }}
                                            </td>
                                        </tr>
                                    @endforeach

                                @endif
                            @endforeach

                            @if($pengurus->isEmpty())
                                <tr>
                                    <td colspan="2" class="border border-gray-400 px-4 py-4 text-center text-gray-500">
                                        Data pengurus belum tersedia
                                    </td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection