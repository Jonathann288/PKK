@extends('layouts.admin')
@section('title', 'Manajemen Berita')

<style>
    .ck-content ul,
    .ck-content ol {
        margin-left: 1.5rem;
    }

    table tbody tr:hover {
        background-color: #f9fafb;
    }

    .hide-scrollbar {
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE & Edge lama */
    }

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari, Edge */
    }
</style>

@section('content')
    <div class="p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                <h2 class="text-xl font-semibold">Manajemen Berita</h2>

                <div class="flex gap-2">
                    <button onclick="openKategoriModal()"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                        Kelola Kategori
                    </button>

                    <button onclick="openCreateModal()"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                        + Tambah Berita
                    </button>
                </div>
            </div>



            <table class="w-full border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 border text-left">Judul</th>
            <th class="p-3 border text-left w-36">Gambar</th>
            <th class="p-3 border text-left w-36">Kategori</th>
            <th class="p-3 border text-left w-32">Penulis</th>
            <th class="p-3 border text-left w-80">Konten</th>
            <th class="p-3 border w-32">Tgl Publish</th>
            <th class="p-3 border w-24">Status</th>
            <th class="p-3 border text-left">Ringkasan</th>
            <th class="p-3 border w-44">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($berita as $item)
            <tr class="hover:bg-gray-50 align-top">

                {{-- JUDUL --}}
                <td class="p-3 border font-medium">
                    {{ $item->judul }}
                </td>

       <td class="p-3 border text-center">
    @if ($item->gambar)
        <img
            src="{{ asset('storage/' . $item->gambar) }}"
            alt="Gambar Berita"
            class="w-24 h-16 object-cover rounded shadow mx-auto"
        >
    @else
        <span class="text-gray-400 text-sm">-</span>
    @endif
</td>


                {{-- KATEGORI --}}
                <td class="p-3 border">
                    {{ $item->kategori->nama_kategori ?? '-' }}
                </td>

                {{-- PENULIS --}}
                <td class="p-3 border">
                    {{ $item->penulis ?? '-' }}
                </td>

                <td class="p-3 border">
                    {!! $item->konten ?? '-' !!}
                </td>

                {{-- TANGGAL PUBLISH --}}
                <td class="p-3 border text-center">
                    {{ $item->tanggal_publish
                        ? \Carbon\Carbon::parse($item->tanggal_publish)->format('d M Y')
                        : '-' }}
                </td>

                {{-- STATUS --}}
                <td class="p-3 border text-center">
                    <span
                        class="px-3 py-1 text-white text-xs rounded
                        {{ $item->status === 'publish' ? 'bg-green-600' : 'bg-gray-500' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>

                {{-- RINGKASAN --}}
                <td class="p-3 border text-gray-600">
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->ringkasan), 80, '...') }}
                </td>

                {{-- AKSI --}}
                <td class="p-3 border">
                    <div class="flex flex-wrap justify-center gap-2">

                        <button
                            class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs edit-btn"
                            data-id="{{ $item->id }}"
                            data-judul="{{ $item->judul }}"
                            data-ringkasan="{{ e($item->ringkasan) }}"
                            data-kategori="{{ $item->kategori_id }}"
                            data-tanggal_publish="{{ $item->tanggal_publish ? \Carbon\Carbon::parse($item->tanggal_publish)->format('Y-m-d') : '' }}"
                            data-status="{{ $item->status }}"
                            data-konten="{!! e($item->konten) !!}">
                            Edit
                        </button>

                        <button
                            onclick="confirmDelete({{ $item->id }})"
                            class="px-3 py-1.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                            Hapus
                        </button>

                        <form id="delete-form-{{ $item->id }}"
                            action="{{ route('admin.berita.destroy', $item->id) }}"
                            method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="8" class="p-4 text-center text-gray-500">
                    Belum ada berita.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>


        </div>
    </div>

    {{-- =============== MODAL BERITA (CREATE & EDIT) =============== --}}
    <div id="modalBerita" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto hide-scrollbar">

        <div class="flex min-h-screen items-start justify-center p-6">

            <div class="bg-white rounded-lg w-full max-w-4xl p-6 relative">
                <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

                <form id="beritaForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="formMethod" name="_method">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 font-medium">Judul</label>
                            <input type="text" name="judul" id="judul" class="w-full border rounded p-2" required>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Kategori</label>
                            <select name="kategori_id" id="kategori_id" class="w-full border rounded p-2" required>
                                @foreach ($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium">Ringkasan</label>
                            <textarea name="ringkasan" id="ringkasan" rows="3" class="w-full border rounded p-2"></textarea>
                        </div>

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

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium">Gambar</label>
                            <input type="file" name="gambar" id="gambar" class="w-full border rounded p-2">
                        </div>
                    </div>


                    <div class="mt-4">
                        <label class="block mb-1 font-medium">Konten</label>
                        <textarea name="konten" id="konten"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="closeModal()"
                            class="px-4 py-2 bg-gray-500 text-white rounded">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                    </div>
                </form>

                <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
            </div>
        </div>
    </div>

    {{-- MODAL KATEGORI --}}
    <div id="modalKategori" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[999] flex items-center justify-center">

        <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
            <h3 class="text-lg font-semibold mb-3">Kelola Kategori</h3>

            <form action="{{ route('admin.kategori.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="text" name="nama_kategori" class="flex-1 border rounded p-2" placeholder="Nama kategori"
                    required>
                <button class="px-4 py-2 bg-green-600 text-white rounded">Tambah</button>
            </form>

            <ul class="space-y-2 max-h-60 overflow-y-auto">
                @foreach ($kategori as $k)
                    <li class="flex justify-between items-center border p-2 rounded">
                        <span>{{ $k->nama_kategori }}</span>
                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:text-red-800">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <div class="text-right mt-4">
                <button onclick="closeKategoriModal()" class="px-4 py-2 bg-gray-500 text-white rounded">Tutup</button>
            </div>

            <button onclick="closeKategoriModal()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

    <script>
        let editor;

        function openCreateModal() {
            openModal();
            document.getElementById('modalTitle').innerText = 'Tambah Berita';
            document.getElementById('beritaForm').action = "{{ route('admin.berita.store') }}";
            document.getElementById('formMethod').value = '';
            document.getElementById('judul').value = '';
            document.getElementById('ringkasan').value = '';
            document.getElementById('kategori_id').selectedIndex = 0; // ⭐ TAMBAHKAN
            document.getElementById('gambar').value = '';
            document.getElementById('tanggal_publish').value = '';
            document.getElementById('status').value = 'draft';
            if (editor) editor.setData('');
        }


        function openModal() {
            const modal = document.getElementById('modalBerita');
            modal.classList.remove('hidden');

            if (!editor) {
                editor = CKEDITOR.replace('konten', { height: 300 });
            }
        }

        function closeModal() {
            document.getElementById('modalBerita').classList.add('hidden');
        }

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                openModal();
                document.getElementById('modalTitle').innerText = 'Edit Berita';
                document.getElementById('beritaForm').action = "{{ url('admin/berita') }}/" + this.dataset.id;
                document.getElementById('formMethod').value = 'PUT';
                document.getElementById('judul').value = this.dataset.judul;
                document.getElementById('ringkasan').value = this.dataset.ringkasan;
                document.getElementById('kategori_id').value = this.dataset.kategori;
                document.getElementById('tanggal_publish').value = this.dataset.tanggal_publish;
                document.getElementById('status').value = this.dataset.status;
                editor.setData(this.dataset.konten);
                // Note: File input cannot be pre-filled for security reasons
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data berita akan dihapus permanen!',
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

        // ===== KATEGORI MODAL =====
        function openKategoriModal() {
            document.getElementById('modalKategori').classList.remove('hidden');
        }
        function closeKategoriModal() {
            document.getElementById('modalKategori').classList.add('hidden');
        }

        // ===== SWEETALERT TOAST =====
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