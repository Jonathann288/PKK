@extends('layouts.admin')
@section('title', 'Manajemen Unduhan')

<style>
    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow p-6">

        {{-- HEADER (SAMA DENGAN BERITA) --}}
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <h2 class="text-xl font-semibold">Manajemen Unduhan</h2>

            <button onclick="openCreateModal()"
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                + Tambah Dokumen
            </button>
        </div>

        {{-- TABLE --}}
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border text-left">Judul</th>
                    <th class="p-3 border text-left">Deskripsi</th>
                    <th class="p-3 border w-40">File</th>
                    <th class="p-3 border w-36">Tanggal</th>
                    <th class="p-3 border w-44">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($downloads as $item)
                <tr class="align-top">

                    <td class="p-3 border font-medium">
                        {{ $item->judul }}
                    </td>

                    <td class="p-3 border text-gray-600">
                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) ?? '-' }}
                    </td>

                    <td class="p-3 border text-center">
                        <a href="{{ asset('storage/'.$item->file) }}"
                           target="_blank"
                           class="text-blue-600 hover:underline text-sm">
                            Lihat PDF
                        </a>
                    </td>

                    <td class="p-3 border text-center">
                        {{ $item->created_at->format('d M Y') }}
                    </td>

                    <td class="p-3 border">
                        <div class="flex flex-wrap justify-center gap-2">

                            <button
                                class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs edit-btn"
                                data-id="{{ $item->id }}"
                                data-judul="{{ $item->judul }}"
                                data-deskripsi="{{ e($item->deskripsi) }}">
                                Edit
                            </button>

                            <button
                                onclick="confirmDelete({{ $item->id }})"
                                class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                Hapus
                            </button>

                            <form id="delete-form-{{ $item->id }}"
                                action="{{ route('admin.download.destroy', $item->id) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        Belum ada dokumen.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

{{-- MODAL CREATE & EDIT (POLA SAMA DENGAN BERITA) --}}
<div id="modalDownload"
     class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto">

    <div class="flex min-h-screen items-start justify-center p-6">
        <div class="bg-white rounded-lg w-full max-w-xl p-6 relative">

            <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

            <form id="downloadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="formMethod">

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Judul</label>
                    <input type="text" name="judul" id="judul"
                           class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi"
                              rows="3" class="w-full border rounded p-2"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">File PDF</label>
                    <input type="file" name="file" id="file"
                           class="w-full border rounded p-2">
                    <small class="text-gray-500">
                        Kosongkan saat edit jika tidak ingin mengganti file
                    </small>
                </div>

                <div class="flex justify-end gap-2 mt-4">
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
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function openCreateModal() {
        openModal();
        document.getElementById('modalTitle').innerText = 'Tambah Dokumen';
        document.getElementById('downloadForm').action = "{{ route('admin.download.store') }}";
        document.getElementById('formMethod').value = '';
        document.getElementById('judul').value = '';
        document.getElementById('deskripsi').value = '';
        document.getElementById('file').value = '';
    }

    function openModal() {
        document.getElementById('modalDownload').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalDownload').classList.add('hidden');
    }

    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            openModal();
            document.getElementById('modalTitle').innerText = 'Edit Dokumen';
            document.getElementById('downloadForm').action =
                "{{ url('admin/download') }}/" + this.dataset.id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('judul').value = this.dataset.judul;
            document.getElementById('deskripsi').value = this.dataset.deskripsi;
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Dokumen akan dihapus permanen!',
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

    // === SWEETALERT TOAST (SAMA DENGAN BERITA) ===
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
