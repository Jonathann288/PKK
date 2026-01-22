@extends('layouts.umum')
@section('title', 'Download')

<style>
@keyframes fadeSlideUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.scroll-animate {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity .6s ease-out, transform .6s ease-out;
}

.scroll-animate.show {
    opacity: 1;
    transform: translateY(0);
}

.download-card {
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.download-card:hover {
    border-color: #3b82f6;
    transform: translateY(-4px);
    box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.1);
}

.file-icon { transition: transform 0.3s ease; }
.download-card:hover .file-icon { transform: scale(1.1); }

.download-btn {
    background: linear-gradient(to right, #3b82f6, #2563eb);
    transition: all 0.3s ease;
}
.download-btn:hover {
    background: linear-gradient(to right, #2563eb, #1d4ed8);
    transform: translateY(-2px);
}

.category-tag {
    background: #f3f4f6;
}
</style>

@section('content')

{{-- ================= HEADER ================= --}}
<div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
    <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/55"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">UNDUH</h1>
        <p class="max-w-2xl text-base md:text-lg">
            Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis pemerintah.
        </p>

        <nav class="mt-6">
            <ol class="flex items-center text-sm md:text-base text-gray-200 gap-2">
                <li>
                    <a href="{{ route('umum.index') }}"
                       class="!text-[#38bdf8] hover:!text-white transition font-medium">
                        Beranda
                    </a>
                </li>
                <li class="opacity-60">›</li>
                <li class="font-semibold text-white">Unduh</li>
            </ol>
        </nav>
    </div>
</div>

{{-- ================= CONTENT ================= --}}
<div class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-6 md:px-16">

        {{-- SEARCH --}}
        <div class="mb-10 scroll-animate">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-1">Dokumen Tersedia</h2>
                    <p class="text-gray-600">Pilih dokumen yang ingin Anda unduh</p>
                </div>

                <form method="GET" action="{{ route('download') }}" class="relative w-full md:w-64">
                    <input type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari dokumen..."
                        class="w-full pl-10 pr-4 py-2 border rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
            </div>
        </div>

        {{-- GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($downloads as $item)
            <div class="download-card bg-white rounded-xl p-6 scroll-animate">

                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="file-icon w-12 h-12 flex items-center justify-center bg-blue-50 rounded-lg">
                            <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">
                    {{ $item->judul }}
                </h3>

                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ $item->deskripsi ?? 'Dokumen resmi yang dapat diunduh.' }}
                </p>

                <div class="text-sm text-gray-500 mb-4">
                    {{ $item->created_at->format('d M Y') }}
                </div>

                <a href="{{ asset('storage/'.$item->file) }}" target="_blank"
                   class="download-btn inline-flex items-center justify-center w-full gap-2
                          text-white font-medium py-3 rounded-lg">
                    Unduh Sekarang
                </a>
            </div>
            @empty

            {{-- EMPTY STATE --}}
            <div class="col-span-full text-center py-20 scroll-animate">
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    @if(request('q'))
                        Dokumen Tidak Ditemukan
                    @else
                        Belum Ada Dokumen
                    @endif
                </h3>

                <p class="text-gray-500 mb-6">
                    @if(request('q'))
                        Coba gunakan kata kunci lain.
                    @else
                        Dokumen akan ditampilkan setelah admin menambahkan data.
                    @endif
                </p>

                @if(request('q'))
                    <a href="{{ route('download') }}"
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        Tampilkan Semua Dokumen
                    </a>
                @endif
            </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($downloads->hasPages())
        <div class="mt-12 flex justify-center scroll-animate">
            {{ $downloads->links() }}
        </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('show');
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.scroll-animate')
        .forEach(el => observer.observe(el));
</script>
@endpush
