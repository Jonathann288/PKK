@extends('layouts.admin')
@section('title', 'Agenda')

@section('content')
    @php
        use Carbon\Carbon;

        $day = 1;
        $today = now()->format('Y-m-d');
    @endphp

    <div class="p-6">

        {{-- ================= HEADER ================= --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">
                Agenda {{ $startOfMonth->translatedFormat('F Y') }}
            </h1>

            <div class="flex gap-2">
                <a href="?bulan={{ $startOfMonth->copy()->subMonth()->month }}&tahun={{ $startOfMonth->copy()->subMonth()->year }}"
                    class="px-4 py-2 bg-gray-200 rounded">‹</a>

                <a href="?bulan={{ $startOfMonth->copy()->addMonth()->month }}&tahun={{ $startOfMonth->copy()->addMonth()->year }}"
                    class="px-4 py-2 bg-gray-200 rounded">›</a>

                <button onclick="openCreateAgenda()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Tambah Agenda
                </button>

            </div>

        </div>



        {{-- ================= KALENDER ================= --}}
        <div class="bg-white rounded-xl shadow overflow-hidden mb-10">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $d)
                            <th class="p-3 text-center font-semibold">{{ $d }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @for($row = 0; $row < 6; $row++)
                        <tr>
                            @for($col = 0; $col < 7; $col++)
                                <td
                                    class="border h-28 p-2 align-top
                                    {{ isset($tanggalAktif) && $tanggalAktif === sprintf('%04d-%02d-%02d', $tahun, $bulan, $day) ? 'bg-teal-50' : '' }}">
                                    @if($row === 0 && $col < $startDay)
                                        {{-- kosong --}}
                                    @elseif($day > $daysInMonth)
                                        {{-- kosong --}}
                                    @else
                                        @php
                                            $tanggal = sprintf('%04d-%02d-%02d', $tahun, $bulan, $day);
                                        @endphp

                                        <a href="?bulan={{ $bulan }}&tahun={{ $tahun }}&tanggal={{ $tanggal }}"
                                            class="font-bold text-sm
                                                                                                                                                                                                                                                                                                                       {{ $tanggal === $today ? 'text-teal-600' : 'text-gray-800' }}">
                                            {{ $day }}
                                        </a>

                                       @if(isset($agenda[$tanggal]))
                                        @foreach($agenda[$tanggal] as $item)
                                                <div class="mt-1 text-xs px-2 py-1 rounded
                                                        line-clamp-2
                                                        {{ $item->status === 'publish'
                                                                ? 'bg-teal-100 text-teal-800'
                                                                : 'bg-gray-200 text-gray-600' }}"
                                                    title="{{ $item->judul }}">
                                                    {{ $item->judul }}
                                                </div>
                                            @endforeach
                                        @endif
                                        @php $day++; @endphp
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        {{-- ================= MODAL TAMBAH AGENDA ================= --}}
        <div id="modalAgenda" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-lg rounded-xl p-6">
                <h3 class="text-lg font-bold mb-4">Tambah Agenda</h3>

                <form method="POST" action="{{ route('admin.agenda.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="text-sm font-medium">Judul</label>
                        <input type="text" name="judul" required class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="text-sm font-medium">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ $tanggalAktif ?? '' }}" required
                                class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="text-sm font-medium">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-sm font-medium">Lokasi</label>
                        <input type="text" name="lokasi" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="text-sm font-medium">Deskripsi</label>
                        <textarea id="deskripsi_create" name="deskripsi" class="w-full border rounded px-3 py-2"></textarea>
                    </div>


                    <div class="mb-4">
                        <label class="text-sm font-medium">Status</label>
                        <select name="status" class="w-full border rounded px-3 py-2">
                            <option value="publish">Publish</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modalAgenda').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-300 rounded">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>


        {{-- ================= AGENDA PER TANGGAL ================= --}}
        @if(isset($agendaTanggal))
            <div>
                <h2 class="text-xl font-bold mb-4">
                    Agenda Tanggal
                    {{ Carbon::parse($tanggalAktif)->translatedFormat('d F Y') }}
                </h2>

                @forelse($agendaTanggal as $item)
                    <div class="bg-white p-5 mb-4 rounded-xl shadow">
                        <div class="flex justify-between items-start gap-4">

                            {{-- ================= INFO AGENDA ================= --}}
                            <div class="flex-1 space-y-2">
                                {{-- Judul --}}
                                <h3 class="font-bold text-lg text-gray-800">
                                    {{ $item->judul }}
                                </h3>

                                {{-- Tanggal --}}
                                <p class="text-sm text-gray-600">
                                    <strong>Tanggal :</strong>
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                                    @if($item->tanggal_selesai)
                                        – {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                                    @endif
                                </p>

                                {{-- Lokasi --}}
                                @if($item->lokasi)
                                    <p class="text-sm text-gray-600">
                                        <strong>Lokasi :</strong> {{ $item->lokasi }}
                                    </p>
                                @endif

                                {{-- Deskripsi --}}
                                @if($item->deskripsi)
                                    <p class="text-sm text-gray-700">
                                        <strong>Deskripsi :</strong><br>
                                        {!! $item->deskripsi !!}
                                    </p>
                                @endif

                                {{-- Status --}}
                                <p class="text-sm">
                                    <strong>Status :</strong>
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold
                                                                                                                                                                                {{ $item->status === 'publish'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-gray-200 text-gray-600' }}">
                                        {{ strtoupper($item->status) }}
                                    </span>
                                </p>
                            </div>

                            {{-- ================= AKSI ================= --}}
                            <div class="flex flex-col gap-2">
                                <button onclick="openEditAgenda({{ $item->id }})"
                                    class="px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.agenda.destroy', $item->id) }}"
                                    onsubmit="return confirm('Hapus agenda ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                    {{-- MODAL EDIT (TIDAK PERLU DIUBAH) --}}
                    <div id="editAgenda{{ $item->id }}" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
                        <div class="bg-white w-full max-w-lg rounded-xl p-6">
                            <h3 class="text-lg font-bold mb-4">Edit Agenda</h3>

                            <form method="POST" action="{{ route('admin.agenda.update', $item->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="text-sm font-medium">Judul</label>
                                    <input type="text" name="judul" value="{{ $item->judul }}"
                                        class="w-full border rounded px-3 py-2" required>
                                </div>

                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="text-sm font-medium">Tanggal Mulai</label>
                                        <input type="date" name="tanggal_mulai" value="{{ $item->tanggal_mulai->format('Y-m-d') }}"
                                            class="w-full border rounded px-3 py-2" required>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium">Tanggal Selesai</label>
                                        <input type="date" name="tanggal_selesai"
                                            value="{{ optional($item->tanggal_selesai)->format('Y-m-d') }}"
                                            class="w-full border rounded px-3 py-2">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="text-sm font-medium">Lokasi</label>
                                    <input type="text" name="lokasi" value="{{ $item->lokasi }}"
                                        class="w-full border rounded px-3 py-2">
                                </div>

                                <div class="mb-3">
                                    <label class="text-sm font-medium">Deskripsi</label>
                                    <textarea id="deskripsi_edit_{{ $item->id }}" name="deskripsi"
                                        class="w-full border rounded px-3 py-2">
                                                                                                                                {{ $item->deskripsi }}
                                                                                                                            </textarea>
                                </div>


                                <div class="mb-4">
                                    <label class="text-sm font-medium">Status</label>
                                    <select name="status" class="w-full border rounded px-3 py-2">
                                        <option value="publish" {{ $item->status === 'publish' ? 'selected' : '' }}>
                                            Publish
                                        </option>
                                        <option value="draft" {{ $item->status === 'draft' ? 'selected' : '' }}>
                                            Draft
                                        </option>
                                    </select>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="closeEditAgenda({{ $item->id }})"
                                        class="px-4 py-2 bg-gray-300 rounded">
                                        Batal
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                @empty
                    <p class="text-gray-500">Tidak ada agenda pada tanggal ini.</p>
                @endforelse
            </div>

        @endif
    </div>
@endsection
<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

<script>
    // CKEditor - Tambah Agenda


    // CKEditor - Edit Agenda (loop aman)
    @if(isset($agendaTanggal))

    @endif
</script>

<script>
        function openCreateAgenda() {
            const modal = document.getElementById('modalAgenda');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // init CKEditor jika belum ada
            if (!CKEDITOR.instances.deskripsi_create) {
                CKEDITOR.replace('deskripsi_create', {
                    height: 180
                });
            }
        }
</script>


<script>
    function openEditAgenda(id) {
        const modal = document.getElementById('editAgenda' + id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        const editorId = 'deskripsi_edit_' + id;

        if (!CKEDITOR.instances[editorId]) {
            CKEDITOR.replace(editorId, {
                height: 180
            });
        }
    }

    function closeEditAgenda(id) {
        const modal = document.getElementById('editAgenda' + id);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Terjadi kesalahan!',
                text: '{{ $errors->first() }}',
                showConfirmButton: false,
                timer: 4000
            });
        @endif
    </script>
@endpush