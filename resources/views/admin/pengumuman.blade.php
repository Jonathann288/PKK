@extends('layouts.admin')
@section('title', 'Manajemen Pengumuman')

<style>
table tbody tr:hover {
    background-color: #f9fafb;
}

.hide-scrollbar {
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.hide-scrollbar::-webkit-scrollbar {
    display: none;
}
</style>

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow p-6">

        {{-- HEADER --}}
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <h2 class="text-xl font-semibold">Manajemen Pengumuman</h2>

            <button onclick="openCreateModal()"
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                + Tambah Pengumuman
            </button>
        </div>

        {{-- TABLE --}}
        <table class="w-full border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 border text-left">Judul</th>
            <th class="p-3 border text-left w-96">Ringkasan</th>
            <th class="p-3 border w-36">Tanggal Publish</th>
            <th class="p-3 border w-28">Status</th>
            <th class="p-3 border w-36">Isi</th>
            <th class="p-3 border w-44">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($pengumuman as $item)
        <tr class="align-top">

            <td class="p-3 border font-medium">
                {{ $item->judul }}
            </td>

            <td class="p-3 border text-gray-600">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->ringkasan), 100, '...') }}
            </td>

            <td class="p-3 border text-center">
                {{ $item->tanggal_publish
                    ? \Carbon\Carbon::parse($item->tanggal_publish)->format('d M Y')
                    : '-' }}
            </td>

            <td class="p-3 border text-center">
                <span class="px-3 py-1 text-xs text-white rounded
                    {{ $item->status === 'publish' ? 'bg-green-600' : 'bg-gray-500' }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>

            <td class="p-3 border text-gray-600">
                {!! $item->isi !!}
            </td>

            <td class="p-3 border">
                <div class="flex justify-center gap-2">

                    <button
                        class="px-3 py-1.5 bg-blue-600 text-white rounded text-xs edit-btn"
                        data-id="{{ $item->id }}"
                        data-judul="{{ $item->judul }}"
                        data-ringkasan="{{ e($item->ringkasan) }}"
                        data-tanggal_publish="{{ $item->tanggal_publish ? \Carbon\Carbon::parse($item->tanggal_publish)->format('Y-m-d') : '' }}"
                        data-status="{{ $item->status }}"
                        data-prioritas="{{ $item->prioritas }}"
                        data-isi='{!! $item->isi !!}'
                    >
                        Edit
                    </button>

                    <button onclick="confirmDelete({{ $item->id }})"
                        class="px-3 py-1.5 bg-red-600 text-white rounded text-xs">
                        Hapus
                    </button>

                    <form id="delete-form-{{ $item->id }}"
                        action="{{ route('admin.pengumuman.destroy', $item->id) }}"
                        method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>

                </div>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="6" class="p-4 text-center text-gray-500">
                Belum ada pengumuman.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
    </div>
</div>

{{-- MODAL --}}
<div id="modalPengumuman" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto hide-scrollbar">
    <div class="flex min-h-screen items-start justify-center p-6">
        <div class="bg-white rounded-lg w-full max-w-3xl p-6 relative">

            <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

            <form id="pengumumanForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="formMethod">

                <div class="space-y-4">

                    <div>
                        <label class="block mb-1 font-medium">Judul</label>
                        <input type="text" name="judul" id="judul" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Ringkasan</label>
                        <textarea name="ringkasan" id="ringkasan" rows="3" class="w-full border rounded p-2"></textarea>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Isi Pengumuman</label>
                        <textarea name="isi" id="isi"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 font-medium">Tanggal Publish</label>
                            <input type="date" name="tanggal_publish" id="tanggal_publish"
                                class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Status</label>
                            <select name="status" id="status" class="w-full border rounded p-2">
                                <option value="draft">Draft</option>
                                <option value="publish">Publish</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Prioritas</label>
                        <select name="prioritas" id="prioritas" class="w-full border rounded p-2">
                            <option value="biasa">Biasa</option>
                            <option value="penting">Penting</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>

            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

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


<script>
document.getElementById('pengumumanForm').addEventListener('submit', function () {
    if (editorPengumuman) {
        editorPengumuman.updateElement();
    }
});
</script>


<script>
let editorPengumuman;

function openModal() {
    document.getElementById('modalPengumuman').classList.remove('hidden');

    if (!editorPengumuman) {
        editorPengumuman = CKEDITOR.replace('isi', {
            height: 250
        });
    }
}

function closeModal() {
    document.getElementById('modalPengumuman').classList.add('hidden');
}

function openCreateModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Pengumuman';
    document.getElementById('pengumumanForm').action = "{{ route('admin.pengumuman.store') }}";
    document.getElementById('formMethod').value = '';
    document.getElementById('judul').value = '';
    document.getElementById('ringkasan').value = '';
    document.getElementById('tanggal_publish').value = '';
    document.getElementById('status').value = 'draft';
    document.getElementById('prioritas').value = 'biasa';


    openModal();

    setTimeout(() => {
        editorPengumuman.setData('');
    }, 100);
}

document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {

        document.getElementById('modalTitle').innerText = 'Edit Pengumuman';
document.getElementById('pengumumanForm').action =
    "{{ route('admin.pengumuman.update', ':id') }}".replace(':id', this.dataset.id);

        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('judul').value = this.dataset.judul;
        document.getElementById('ringkasan').value = this.dataset.ringkasan;
        document.getElementById('tanggal_publish').value = this.dataset.tanggal_publish;
        document.getElementById('status').value = this.dataset.status;
        document.getElementById('prioritas').value = this.dataset.prioritas;


        openModal();

        setTimeout(() => {
            editorPengumuman.setData(this.dataset.isi);
        }, 100);
    });
});

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Pengumuman akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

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
</script>

@endpush