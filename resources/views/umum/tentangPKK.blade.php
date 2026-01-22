@extends('layouts.umum')
@section('title', 'Tentang PKK')

<style>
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
</style>

@section('content')

<!-- Sampul Spanduk -->
<div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
    <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/55"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            TENTANG PKK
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
                    Tentang PKK
                </li>

            </ol>
        </nav>
    </div>
</div>

<!-- Konten Card -->
<div class="container mx-auto px-4 md:px-12 lg:px-24 py-16 scroll-animate">
    <div class="grid grid-cols-1 gap-12">

        <!-- CARD VISI MISI -->
        <div class="bg-white rounded-md shadow-xl hover:shadow-2xl transition
                    p-8 md:p-12 lg:p-16 min-h-[400px]">

            @if($tentang)
            <div class="ck-content text-gray-700 leading-relaxed text-lg md:text-xl">
                {!! $tentang->description !!}
            </div>
            @else
            <p class="text-gray-500 italic text-center text-lg">
                Tentang PKK belum tersedia.
            </p>
            @endif

        </div>

    </div>
</div>
@endsection