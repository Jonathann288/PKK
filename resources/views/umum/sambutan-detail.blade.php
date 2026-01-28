@extends('layouts.umum')
@section('title', 'Kata Sambutan')

@section('content')
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4 scroll-animate">
                KATA SAMBUTAN
            </h1>
            <p class="max-w-2xl text-base md:text-lg leading-relaxed scroll-animate">
                Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
                pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
                dan berkualitas.
            </p>
        </div>
    </div>
    <section class="container mx-auto px-6 md:px-12 lg:px-32 py-20">

        <div class="max-w-4xl mx-auto">

            {{-- HEADER --}}
            <div class="text-center mb-10">
                <div class="flex justify-center">
                    <img src="{{ asset('storage/' . $sambutan->foto) }}" alt="{{ $sambutan->nama }}"
                        class="max-w-full h-auto object-cover rounded-md">
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900">
                    {{ $sambutan->nama }}
                </h1>

                <p class="text-gray-600 italic">
                    {{ $sambutan->gelar }}
                </p>
            </div>

            {{-- ISI --}}
            <article class="ckeditor-content text-gray-700 leading-relaxed text-lg">
                {!! $sambutan->isi !!}
            </article>

        </div>

    </section>
@endsection