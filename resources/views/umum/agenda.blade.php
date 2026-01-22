@extends('layouts.umum')
@section('title', 'Agenda')

@section('content')

    {{-- ================= HERO ================= --}}
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
                AGENDA KEGIATAN
            </h1>
            <p class="max-w-2xl text-base md:text-lg leading-relaxed">
                Informasi agenda dan kegiatan PKK Provinsi Papua Selatan.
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
                    <li class="font-semibold text-white">Informasi</li>
                    <li class="opacity-60">›</li>
                    <li class="font-semibold text-white">Agenda</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ================= KALENDER AGENDA ================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- HEADER KONTROL KALENDER --}}
        <div class="mb-10 bg-white rounded-2xl shadow-lg p-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                {{-- TITLE --}}
                <div class="text-center md:text-left">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">
                        {{ \Carbon\Carbon::create($tahun, $bulan)->translatedFormat('F Y') }}
                    </h2>
                    <p class="text-gray-600">Kalender Kegiatan PKK Provinsi Papua Selatan</p>
                </div>

                {{-- NAVIGASI & TOMBOL --}}
                <div class="flex items-center gap-4">
                    {{-- TOMBOL HARI INI --}}
                    <a href="?bulan={{ date('m') }}&tahun={{ date('Y') }}"
                        class="px-5 py-2.5 bg-blue-50 text-blue-600 rounded-lg font-medium hover:bg-blue-100 transition-colors border border-blue-200 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                clip-rule="evenodd" />
                        </svg>
                        Hari Ini
                    </a>

                    {{-- NAVIGASI BULAN --}}
                    <div class="flex items-center bg-gray-50 rounded-lg p-1">
                        <a href="?bulan={{ \Carbon\Carbon::create($tahun, $bulan)->subMonth()->month }}&tahun={{ \Carbon\Carbon::create($tahun, $bulan)->subMonth()->year }}"
                            class="p-2.5 rounded-lg hover:bg-white transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-gray-600 group-hover:text-blue-600 transition-colors" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>

                        <span class="px-4 py-2 text-gray-700 font-medium">
                            {{ \Carbon\Carbon::create($tahun, $bulan)->translatedFormat('F Y') }}
                        </span>

                        <a href="?bulan={{ \Carbon\Carbon::create($tahun, $bulan)->addMonth()->month }}&tahun={{ \Carbon\Carbon::create($tahun, $bulan)->addMonth()->year }}"
                            class="p-2.5 rounded-lg hover:bg-white transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-gray-600 group-hover:text-blue-600 transition-colors" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= AGENDA LIST (MOBILE) ================= --}}
        <div class="md:hidden space-y-4">
            @forelse($agenda as $tanggal => $items)
                <div class="bg-white rounded-xl shadow p-4">
                    <h3 class="font-bold text-gray-800 mb-3">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                    </h3>

                    <div class="space-y-2">
                        @foreach($items as $item)
                                    <button onclick="openAgendaModal({{ json_encode([
                                'id' => $item->id,
                                'judul' => $item->judul,
                                'deskripsi' => $item->deskripsi,
                                'waktu' => $item->waktu,
                                'lokasi' => $item->lokasi ?? '-',
                                'tanggal' => \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y'),
                                'status' => $item->status
                            ]) }})" class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50">

                                        <div class="font-semibold text-gray-800 truncate">
                                            {{ $item->judul }}
                                        </div>

                                        <div class="flex items-center gap-2 text-xs text-gray-600 mt-1">
                                            @if($item->waktu)
                                                <span>🕒 {{ $item->waktu }}</span>
                                            @endif
                                            <span>{{ $item->lokasi ?? '-' }}</span>
                                        </div>
                                    </button>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">Belum ada agenda</p>
            @endforelse
        </div>


        {{-- KALENDER MODERN --}}
        <div class="hidden md:block bg-white rounded-2xl shadow-lg overflow-hidden">
            {{-- HEADER HARI --}}
            <div class="grid grid-cols-7 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                @foreach(['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                    <div class="p-4 text-center">
                        <div class="font-bold text-gray-700 text-sm uppercase tracking-wide">{{ $day }}</div>
                    </div>
                @endforeach
            </div>

            {{-- GRID HARI --}}
            <div class="grid grid-cols-7 divide-x divide-y divide-gray-100">
                @php $day = 1; @endphp
                @for($row = 0; $row < 6; $row++)
                    @for($col = 0; $col < 7; $col++)
                        @php
                            $isToday = false;
                            $isWeekend = $col === 0 || $col === 6;
                            $isCurrentMonth = !($row === 0 && $col < $startDay) && !($day > $daysInMonth);

                            if ($isCurrentMonth) {
                                $tanggal = sprintf('%04d-%02d-%02d', $tahun, $bulan, $day);
                                $carbonDate = \Carbon\Carbon::create($tahun, $bulan, $day);
                                $isToday = $carbonDate->isToday();
                            }
                        @endphp

                        <div class="min-h-[140px] p-3 relative 
                                                            {{ $isWeekend ? 'bg-gray-50' : 'bg-white' }}
                                                            {{ $isToday ? 'ring-2 ring-blue-500 ring-inset' : '' }}
                                                            hover:bg-gray-50 transition-colors">

                            {{-- NOMOR HARI --}}
                            <div class="mb-2">
                                @if($isCurrentMonth)
                                    <div class="flex items-center justify-between">
                                        <span class="
                                                                                        text-lg font-bold
                                                                                        {{ $isToday ? 'text-white bg-blue-500 w-8 h-8 flex items-center justify-center rounded-full' : 'text-gray-800' }}
                                                                                        {{ $isWeekend && !$isToday ? 'text-red-600' : '' }}
                                                                                    ">
                                            {{ $day }}
                                        </span>

                                        {{-- BADGE HARI INI --}}
                                        @if($isToday)
                                            <span class="text-xs font-medium px-2 py-1 bg-blue-100 text-blue-700 rounded-full">
                                                Hari Ini
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-300 text-lg font-bold">
                                        @if($row === 0 && $col < $startDay)
                                            {{ \Carbon\Carbon::create($tahun, $bulan, 1)->subDays($startDay - $col)->day }}
                                        @elseif($day > $daysInMonth)
                                            {{ $day - $daysInMonth }}
                                        @endif
                                    </span>
                                @endif
                            </div>

                            {{-- DAFTAR AGENDA --}}
                            @if($isCurrentMonth && isset($agenda[$tanggal]))
                                <div class="space-y-1.5 max-h-[90px] overflow-y-auto pr-1">
                                    @foreach($agenda[$tanggal] as $item)
                                            <button onclick="openAgendaModal({{ json_encode([
                                            'id' => $item->id,
                                            'judul' => $item->judul,
                                            'deskripsi' => $item->deskripsi,
                                            'waktu' => $item->waktu,
                                            'lokasi' => $item->lokasi ?? '-',
                                            'tanggal' => \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y'),
                                            'status' => $item->status,
                                            'color' => $item->status == 'selesai' ? 'green' : ($item->status == 'berlangsung' ? 'blue' : 'purple')
                                        ]) }})" class="w-full text-left group relative">
                                                <div class="
                                                                                                                    text-xs px-3 py-2 rounded-lg cursor-pointer
                                                                                                                    {{ $item->status == 'selesai' ? 'bg-green-50 text-green-700 border-l-4 border-green-500 hover:bg-green-100' : '' }}
                                                                                                                    {{ $item->status == 'berlangsung' ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 hover:bg-blue-100' : '' }}
                                                                                                                    {{ !in_array($item->status, ['selesai', 'berlangsung']) ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 hover:bg-blue-100' : '' }}
                                                                                                                    hover:shadow-md transition-all duration-200
                                                                                                                ">
                                                    <div class="font-semibold truncate">{{ $item->judul }}</div>
                                                    @if($item->waktu)
                                                        <div class="flex items-center gap-1 mt-1 text-xs opacity-75">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            {{ $item->waktu }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </button>
                                    @endforeach
                                </div>
                            @elseif($isCurrentMonth)
                                <div class="text-center pt-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto text-gray-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs text-gray-400 mt-1">Tidak ada agenda</p>
                                </div>
                            @endif
                        </div>

                        @if($isCurrentMonth) @php $day++; @endphp @endif
                    @endfor
                @endfor
            </div>
        </div>

    </div>

    {{-- MODAL AGENDA (FIXED SIZE) --}}
    <div id="agendaModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">

        {{-- OVERLAY --}}
        <div class="fixed inset-0 bg-black/50" onclick="closeAgendaModal()"></div>

        {{-- MODAL CONTENT - FIXED HEIGHT --}}
        <div class="relative w-full max-w-2xl max-h-[85vh] flex flex-col bg-white rounded-2xl shadow-xl">
            {{-- MODAL HEADER --}}
            <div id="modalHeader" class="flex-shrink-0 px-6 py-4 border-b">
                <div class="flex items-center justify-between">
                    <h3 id="modalTitle" class="text-xl font-bold text-gray-900 truncate pr-2"></h3>
                    <button onclick="closeAgendaModal()"
                        class="flex-shrink-0 p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                {{-- STATUS BADGE --}}
                <div id="modalStatus" class="mt-2"></div>
            </div>

            {{-- MODAL BODY - SCROLLABLE AREA --}}
            <div class="flex-1 overflow-y-auto p-6">
                {{-- INFORMASI DETAIL --}}
                <div class="space-y-4">
                    {{-- TANGGAL & WAKTU --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="p-2 bg-blue-50 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-medium text-gray-500">Tanggal</h4>
                                <p id="modalTanggal" class="mt-1 text-base font-semibold text-gray-900 truncate"></p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="p-2 bg-green-50 rounded-lg">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-medium text-gray-500">Waktu</h4>
                                <p id="modalWaktu" class="mt-1 text-base font-semibold text-gray-900 truncate"></p>
                            </div>
                        </div>
                    </div>

                    {{-- TEMPAT --}}
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="p-2 bg-purple-50 rounded-lg">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="text-sm font-medium text-gray-500">Tempat</h4>
                            <p id="modalTempat" class="mt-1 text-base font-semibold text-gray-900 break-words"></p>
                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mt-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi Kegiatan</h4>
                        <div id="modalDeskripsi"
                            class="text-gray-700 bg-gray-50 p-4 rounded-lg max-h-[200px] overflow-y-auto">
                            {{-- Deskripsi akan dimuat di sini --}}
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL FOOTER --}}
            <div class="flex-shrink-0 px-6 py-4 bg-gray-50 border-t rounded-b-2xl">
                <div class="flex justify-end">
                    <button type="button" onclick="closeAgendaModal()"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Data agenda yang sedang dilihat
        let currentAgenda = null;

        // Fungsi untuk membuka modal
        function openAgendaModal(agenda) {
            currentAgenda = agenda;

            // Set judul
            document.getElementById('modalTitle').textContent = agenda.judul;

            // Set status badge
            const statusBadge = document.getElementById('modalStatus');
            let badgeClass = '';
            let badgeText = '';

            switch (agenda.status) {
                case 'selesai':
                    badgeClass = 'bg-green-100 text-green-800';
                    badgeText = 'Selesai';
                    break;
                case 'berlangsung':
                    badgeClass = 'bg-blue-100 text-blue-800';
                    badgeText = 'Sedang Berlangsung';
                    break;
                default:
                    badgeClass = 'bg-purple-100 text-purple-800';
                    badgeText = 'Akan Datang';
            }

            statusBadge.innerHTML = `
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${badgeClass}">
                            ${badgeText}
                        </span>
                    `;

            // Set detail informasi
            document.getElementById('modalTanggal').textContent = agenda.tanggal;
            document.getElementById('modalWaktu').textContent = agenda.waktu || 'Belum ditentukan';
            document.getElementById('modalTempat').textContent = agenda.lokasi;

            // Set deskripsi
            const deskripsiEl = document.getElementById('modalDeskripsi');
            if (agenda.deskripsi && agenda.deskripsi.trim() !== '') {
                // Format deskripsi dengan line breaks dan truncate jika terlalu panjang
                deskripsiEl.innerHTML = agenda.deskripsi.replace(/\n/g, '<br>');
            } else {
                deskripsiEl.innerHTML = '<p class="text-gray-500 italic">Tidak ada deskripsi tersedia</p>';
            }

            // Tampilkan modal
            document.getElementById('agendaModal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            // Tambahkan event listener untuk ESC key
            document.addEventListener('keydown', handleEscKey);
        }

        // Fungsi untuk menutup modal
        function closeAgendaModal() {
            document.getElementById('agendaModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            document.removeEventListener('keydown', handleEscKey);
        }

        // Fungsi untuk menangani tombol ESC
        function handleEscKey(event) {
            if (event.key === 'Escape') {
                closeAgendaModal();
            }
        }

        // Tutup modal ketika klik di luar konten modal
        document.getElementById('agendaModal').addEventListener('click', function (event) {
            if (event.target.id === 'agendaModal') {
                closeAgendaModal();
            }
        });

        // Pastikan modal tidak overflow pada mobile
        function adjustModalHeight() {
            const modal = document.getElementById('agendaModal');
            if (modal && !modal.classList.contains('hidden')) {
                const viewportHeight = window.innerHeight;
                const modalContent = modal.querySelector('.max-h-\\[85vh\\]');
                if (modalContent) {
                    // Set max height berdasarkan viewport
                    modalContent.style.maxHeight = `${viewportHeight * 0.85}px`;
                }
            }
        }

        // Panggil fungsi saat resize
        window.addEventListener('resize', adjustModalHeight);
        // Panggil sekali saat pertama kali
        adjustModalHeight();
    </script>

    <style>
        /* Custom scrollbar untuk konten modal */
        #agendaModal .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }

        #agendaModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #agendaModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        #agendaModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* Animasi modal */
        #agendaModal {
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        #agendaModal:not(.hidden) {
            opacity: 1;
            animation: modalFadeIn 0.2s ease-out;
        }

        #agendaModal>div:last-child {
            transform: translateY(-10px) scale(0.98);
            transition: transform 0.2s ease;
        }

        #agendaModal:not(.hidden)>div:last-child {
            transform: translateY(0) scale(1);
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Prevent text overflow */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .break-words {
            overflow-wrap: break-word;
            word-wrap: break-word;
        }
    </style>

@endsection