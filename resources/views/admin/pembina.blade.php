@extends('layouts.admin')
@section('title', 'Manajemen Profil Pembina PKK')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold">Manajemen Profil Pembina PKK</h2>

        <div class="flex gap-2">
            {{-- BUTTON TAMBAH / EDIT --}}
            <button onclick="openModal()"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                {{ $pembina ? 'Edit Pembina' : 'Tambah Pembina' }}
            </button>

            {{-- BUTTON DELETE (HANYA JIKA ADA DATA) --}}
            @if($pembina)
            <button onclick="confirmDeletePembina()"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                Hapus
            </button>

            <form id="deletePembinaForm"
                action="{{ route('admin.pembina.destroy', $pembina->id) }}"
                method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
            @endif
        </div>
    </div>

    {{-- TABEL --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left">Foto</th>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">TTL</th>
                    <th class="px-4 py-3 text-left">Agama</th>
                    <th class="px-4 py-3 text-left">Riwayat Pendidikan</th>
                    <th class="px-4 py-3 text-left">Karir</th>
                </tr>
            </thead>
            <tbody>
                @if($pembina)
                <tr class="border-t">
                    <td class="px-4 py-3">
                        @if($pembina->foto)
                        <img src="{{ asset('storage/'.$pembina->foto) }}" class="w-16 rounded">
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-semibold">
                        {{ $pembina->nama }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $pembina->tempat_lahir }},
                        {{ \Carbon\Carbon::parse($pembina->tanggal_lahir)->format('d-m-Y') }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $pembina->agama }}
                    </td>
                    <td class="px-4 py-3">
                        <ul class="space-y-1">
                            @foreach($pembina->riwayat_pendidikan ?? [] as $item)
                            <li class="flex">
                                <span class="mr-2">-</span>
                                <span>{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </td>

                    <td class="px-4 py-3">
                        <ul class="space-y-1">
                            @foreach($pembina->karir ?? [] as $item)
                            <li class="flex">
                                <span class="mr-2">-</span>
                                <span>{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
                @else
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">
                        Data pembina belum tersedia
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

{{-- ================= MODAL ================= --}}
<div id="modalPembina" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">

    <div class="bg-white w-full max-w-3xl rounded-sm shadow-lg p-6 overflow-y-auto max-h-[90vh]">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">
                {{ $pembina ? 'Edit Profil Pembina' : 'Tambah Profil Pembina' }}
            </h3>
            <button onclick="closeModal()" class="text-gray-500 text-xl">&times;</button>
        </div>

        <form action="{{ $pembina ? route('admin.pembina.update', $pembina->id) : route('admin.pembina.store') }}"
            method="POST" enctype="multipart/form-data" class="space-y-4">

            @csrf
            @if($pembina) @method('PUT') @endif

            <input type="file" name="foto" class="w-full border rounded p-2">

            <input type="text" name="nama" placeholder="Nama" value="{{ old('nama', $pembina->nama ?? '') }}"
                class="w-full border rounded p-2" required>

            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"
                    value="{{ old('tempat_lahir', $pembina->tempat_lahir ?? '') }}" class="w-full border rounded p-2"
                    required>

                <input type="date" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', optional($pembina)->tanggal_lahir ? \Carbon\Carbon::parse($pembina->tanggal_lahir)->format('Y-m-d') : '') }}"
                    class="w-full border rounded p-2" required>

            </div>

            <input type="text" name="agama" placeholder="Agama" value="{{ old('agama', $pembina->agama ?? '') }}"
                class="w-full border rounded p-2" required>

            {{-- PENDIDIKAN --}}
            <div>
                <label class="font-semibold">Riwayat Pendidikan</label>
                <div id="pendidikanWrapper" class="space-y-2 mt-2">
                    @foreach(old('riwayat_pendidikan', $pembina->riwayat_pendidikan ?? []) as $item)
                    <div class="flex gap-2">
                        <input type="text" name="riwayat_pendidikan[]" value="{{ $item }}"
                            class="w-full border rounded p-2">
                        <button type="button" onclick="removeRow(this)"
                            class="px-3 bg-red-500 text-white rounded">×</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addPendidikan()" class="text-sm text-blue-600 mt-2">+ Tambah</button>
            </div>

            {{-- KARIR --}}
            <div>
                <label class="font-semibold">Karir</label>
                <div id="karirWrapper" class="space-y-2 mt-2">
                    @foreach(old('karir', $pembina->karir ?? []) as $item)
                    <div class="flex gap-2">
                        <input type="text" name="karir[]" value="{{ $item }}" class="w-full border rounded p-2">
                        <button type="button" onclick="removeRow(this)"
                            class="px-3 bg-red-500 text-white rounded">×</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addKarir()" class="text-sm text-blue-600 mt-2">+ Tambah</button>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

@if(session('swal_success'))
    Toast.fire({
        icon: 'success',
        title: "{{ session('swal_success') }}"
    });
@endif

@if(session('swal_error'))
    Toast.fire({
        icon: 'error',
        title: "{{ session('swal_error') }}"
    });
@endif

@if($errors->any())
    Toast.fire({
        icon: 'warning',
        title: 'Validasi gagal, periksa kembali inputan!'
    });
@endif
</script>


{{-- SCRIPT --}}
<script>
function openModal() {
    document.getElementById('modalPembina').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalPembina').classList.add('hidden');
}

function addPendidikan() {
    document.getElementById('pendidikanWrapper').insertAdjacentHTML('beforeend', `
        <div class="flex gap-2">
            <input type="text" name="riwayat_pendidikan[]" class="w-full border rounded p-2">
            <button type="button" onclick="removeRow(this)"
                class="px-3 bg-red-500 text-white rounded">×</button>
        </div>
    `);
}

function addKarir() {
    document.getElementById('karirWrapper').insertAdjacentHTML('beforeend', `
        <div class="flex gap-2">
            <input type="text" name="karir[]" class="w-full border rounded p-2">
            <button type="button" onclick="removeRow(this)"
                class="px-3 bg-red-500 text-white rounded">×</button>
        </div>
    `);
}

function removeRow(el) {
    el.parentElement.remove();
}
</script>

<script>
function confirmDeletePembina() {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Seluruh data pembina dan foto akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deletePembinaForm').submit();
        }
    });
}
</script>

@endsection