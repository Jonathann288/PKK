@extends('layouts.umum')
@section('title', 'Sekretariat')

@section('content')
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
                SEKRETARIAT
            </h1>
            <p class="max-w-2xl text-base md:text-lg leading-relaxed">
                Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
                pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
                dan berkualitas.
            </p>

            <!-- ===== BREADCRUMB ===== -->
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
                        Sekretariat
                    </li>

                    <li class="opacity-60">›</li>

                    <li class="font-semibold text-white">
                        Sekretariat
                    </li>

                </ol>
            </nav>
        </div>
    </div>

    <!-- Konten Card -->
    <div class="container mx-auto px-3 md:px-12 lg:px-20 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Card Tentang Badan OPD -->
            <div class="bg-white shadow-lg p-6 hover:shadow-2xl transition md:col-span-2 rounded-md">
                <p class="text-gray-600 leading-relaxed">
                    {!! optional($sekretariat)->description !!}

                </p>
            </div>
        </div>
    </div>
@endsection