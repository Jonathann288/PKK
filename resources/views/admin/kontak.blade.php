@extends('layouts.admin')
@section('title', 'Manajemen Kontak')

<style>
    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
    <div class="p-6 space-y-6">

        {{-- ================= INFO KONTAK ================= --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Informasi Kontak</h2>

            <form action="{{ route('admin.kontak.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf

                <div>
                    <label class="block mb-1 font-medium">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $kontak->no_telepon ?? '') }}"
                        class="w-full border rounded p-2" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-1 font-medium">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $kontak->alamat ?? '') }}"
                        class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">Jam Operasional</label>
                    <input type="text" name="jam_operasional"
                        value="{{ old('jam_operasional', $kontak->jam_operasional ?? '') }}"
                        class="w-full border rounded p-2" placeholder="08.00 - 16.00" required>
                </div>

                <div class="md:col-span-3 text-right mt-2">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        {{-- ================= PESAN MASUK ================= --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Pesan Masuk</h2>

            <table class="w-full border text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border text-left">Nama</th>
                        <th class="p-3 border text-left">Email</th>
                        <th class="p-3 border text-left">Subjek</th>
                        <th class="p-3 border text-left">Pesan</th>
                        <th class="p-3 border w-36">Tanggal</th>
                        <th class="p-3 border w-32">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesan as $item)
                        <tr class="align-top">
                            <td class="p-3 border font-medium">{{ $item->nama }}</td>
                            <td class="p-3 border">{{ $item->email }}</td>
                            <td class="p-3 border">{{ $item->subjek }}</td>
                            <td class="p-3 border text-gray-600">
                                {{ \Illuminate\Support\Str::limit($item->pesan, 120) }}
                            </td>
                            <td class="p-3 border text-center">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3 border text-center">
                                <button onclick="confirmDelete({{ $item->id }})"
                                    class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                    Hapus
                                </button>

                                <form id="delete-form-{{ $item->id }}"
                                    action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Pesan akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        // ===== SWEETALERT TOAST (KONSISTEN DENGAN BERITA & DOWNLOAD) =====
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
        });

        @if(session('swal_success'))
            Toast.fire({ icon: 'success', title: '{{ session('swal_success') }}' });
        @endif

        @if(session('swal_error'))
            Toast.fire({ icon: 'error', title: '{{ session('swal_error') }}' });
        @endif

        @if($errors->any())
            Toast.fire({ icon: 'warning', title: 'Validasi gagal, cek input!' });
        @endif
    </script>
@endpush