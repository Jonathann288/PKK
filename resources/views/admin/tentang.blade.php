@extends('layouts.admin')
@section('title', 'Manajemen Tentang PKK')

<style>
    /* Styling CKEditor list agar bullet/number muncul dengan rapi */
    .ck-content ul,
    .ck-content ul li {
        list-style-type: disc;
        margin-left: 1.25rem;
    }

    .ck-content ol,
    .ck-content ol li {
        list-style-type: decimal;
        margin-left: 1.25rem;
    }

    /* Optional: styling hover table row */
    table tbody tr:hover {
        background-color: #f9fafb;
    }

    /* Kelas default elemen sebelum muncul */
    .scroll-animate {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }

    /* Kelas aktif saat muncul */
    .scroll-animate.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

@section('content')
    <div class="p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Manajemen Tentang PKK</h2>

                <button onclick="openCreateModal()" class="px-4 py-2 bg-green-600 text-white rounded">
                    Tambah Tentang PKK
                </button>
            </div>

            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border text-left">Isi</th>
                        <th class="p-3 border w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($tentang)
                        <tr>
                            <td class="p-3 border ck-content">{!! $tentang->description !!}</td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <!-- EDIT -->
                                    <button
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2 edit-btn"
                                        data-id="{{ $tentang->id }}" data-description='@json($tentang->description)'>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path
                                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                        Edit
                                    </button>

                                    <!-- DELETE -->
                                    <button onclick="confirmDelete({{ $tentang->id }})"
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Hapus
                                    </button>

                                    <!-- FORM DELETE -->
                                    <form id="delete-form-{{ $tentang->id }}"
                                        action="{{ url('admin/tentang/' . $tentang->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="2" class="p-3 text-center text-gray-500">
                                Belum ada data
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>

    {{-- MODAL --}}
    <div id="modalTentang" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-lg w-full max-w-3xl p-6 relative">
            <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

            <form id="TentangForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod">

                <textarea name="description" id="description"></textarea>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-500 text-white rounded">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>
            </form>

            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
                ✕
            </button>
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
            document.getElementById('modalTitle').innerText = 'Tambah Tentang PKK';
            document.getElementById('TentangForm').action = "{{ route('admin.tentang.store') }}";
            document.getElementById('formMethod').value = '';
            editor.setData('');
        }

        function openModal() {
            const modal = document.getElementById('modalTentang');
            modal.classList.remove('hidden');

            if (!editor) {
                editor = CKEDITOR.replace('description', {
                    height: 250,
                    removeButtons: 'Image,Flash'
                });
            }
        }

        function closeModal() {
            document.getElementById('modalTentang').classList.add('hidden');
        }
    </script>

    <script>
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const description = JSON.parse(this.dataset.description);

                openModal();
                document.getElementById('modalTitle').innerText = 'Edit Tentang PKK';
                document.getElementById('TentangForm').action =
                    "{{ url('admin/tentang') }}/" + id;
                document.getElementById('formMethod').value = 'PUT';
                editor.setData(description);
            });
        });
    </script>


    <script>
        /* =======================
           DELETE CONFIRMATION
        ======================= */
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data Tentang PKK akan dihapus permanen!',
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
    </script>

    <script>
        // CONFIG TOAST (SNACKBAR)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('swal_success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('swal_success') }}'
            });
        @endif

        @if(session('swal_error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('swal_error') }}'
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'warning',
                title: 'Validasi gagal, cek input!'
            });
        @endif
    </script>

    {{-- Script Scroll Animation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target); // sekali muncul
                    }
                });
            }, { threshold: 0.2 }); // 20% elemen terlihat

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
@endpush