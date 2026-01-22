@extends('layouts.admin')
@section('title', 'Manajemen Profil Pemimpin PKK')

<style>
    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
<div class="p-6 space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold">Manajemen Profil Pemimpin PKK</h2>
        <button onclick="openCreateModal()"
            class="px-4 py-2 bg-green-600 text-white rounded">
            Tambah / Ubah Pemimpin
        </button>
    </div>
        @if($pemimpin)
            <div class="flex gap-6 items-center">
                @if($pemimpin->foto)
                    <img src="{{ asset('storage/'.$pemimpin->foto) }}"
                        class="w-32 h-40 object-cover border rounded">
                @endif

                <div>
                    <p><strong>Nama:</strong> {{ $pemimpin->nama }}</p>
                    <p><strong>Gelar:</strong> {{ $pemimpin->gelar }}</p>
                    <p><strong>Jabatan:</strong> {{ $pemimpin->jabatan }}</p>
                    <p><strong>Periode:</strong>
                        {{ $pemimpin->periode_awal }} – {{ $pemimpin->periode_akhir }}
                    </p>
                </div>
            </div>
        @else
            <p class="text-gray-500">Belum ada data pemimpin.</p>
        @endif
    </div>
</div>

{{-- ================= MODAL ================= --}}
<div id="modalPemimpin"
    class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

    <div class="bg-white rounded-lg w-full max-w-2xl p-6 relative">
        <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

        <form method="POST"
            action="{{ route('admin.pemimpin.store') }}"
            enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="font-semibold">Nama</label>
                    <input type="text" name="nama" id="nama"
                        class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="font-semibold">Gelar</label>
                    <input type="text" name="gelar" id="gelar"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="font-semibold">Jabatan</label>
                    <input type="text" name="jabatan" id="jabatan"
                        class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="font-semibold">Periode Awal</label>
                    <input type="number" name="periode_awal" id="periode_awal"
                        class="w-full border rounded p-2"
                        min="1900" max="2100" required>
                </div>

                <div>
                    <label class="font-semibold">Periode Akhir</label>
                    <input type="number" name="periode_akhir" id="periode_akhir"
                        class="w-full border rounded p-2"
                        min="1900" max="2100" required>
                </div>

                <div>
                    <label class="font-semibold">Foto</label>
                    <input type="file" name="foto"
                        class="w-full border rounded p-2">
                </div>

            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 bg-gray-500 text-white rounded">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>

        <button onclick="closeModal()"
            class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
            ✕
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const pemimpinData = @json($pemimpin);

    function openCreateModal() {
        document.getElementById('modalPemimpin').classList.remove('hidden');

        if (pemimpinData) {
            document.getElementById('modalTitle').innerText = 'Edit Pemimpin PKK';

            document.getElementById('nama').value = pemimpinData.nama ?? '';
            document.getElementById('gelar').value = pemimpinData.gelar ?? '';
            document.getElementById('jabatan').value = pemimpinData.jabatan ?? '';
            document.getElementById('periode_awal').value = pemimpinData.periode_awal ?? '';
            document.getElementById('periode_akhir').value = pemimpinData.periode_akhir ?? '';
        } else {
            document.getElementById('modalTitle').innerText = 'Input Pemimpin PKK';

            document.getElementById('nama').value = '';
            document.getElementById('gelar').value = '';
            document.getElementById('jabatan').value = '';
            document.getElementById('periode_awal').value = '';
            document.getElementById('periode_akhir').value = '';
        }
    }

    function closeModal() {
        document.getElementById('modalPemimpin').classList.add('hidden');
    }
</script>

<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });

    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: '{{ session('success') }}'
        });
    @endif

    @if($errors->any())
        Toast.fire({
            icon: 'warning',
            title: 'Validasi gagal, cek input!'
        });
    @endif
</script>
@endpush
