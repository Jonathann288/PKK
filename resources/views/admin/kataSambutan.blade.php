@extends('layouts.admin')
@section('title', 'Manajemen Kata Sambutan')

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

    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
    <div class="p-6">
        <div class="bg-white rounded-lg shadow p-6">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Manajemen Kata Sambutan</h2>

                <button onclick="openSambutanModal()" class="px-4 py-2 bg-green-600 text-white rounded">
                    Edit Kata Sambutan
                </button>
            </div>

            {{-- PREVIEW --}}
            @if($sambutan)
                <div class="border rounded p-4 flex gap-4 items-start">
                    <div class="w-32 h-32 flex-shrink-0">
                        <img src="{{ asset('storage/' . $sambutan->foto) }}"
                            class="w-full h-full object-cover rounded-lg border">
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg font-bold">
                            {{ $sambutan->nama }}
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">
                            {{ $sambutan->gelar }}
                        </p>

                        <div class="ck-content text-gray-700">
                            {!! $sambutan->isi !!}
                        </div>
                    </div>
                </div>
            @else
                <div class="p-4 text-gray-500 border rounded">
                    Belum ada data kata sambutan
                </div>
            @endif

        </div>
    </div>

    {{-- MODAL --}}
    <div id="modalSambutan" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-lg w-full max-w-4xl p-6 relative">
            <h3 class="text-lg font-semibold mb-4">Edit Kata Sambutan</h3>

            <form id="sambutanForm" method="POST" enctype="multipart/form-data"
                action="{{ $sambutan ? route('admin.sambutan.update') : route('admin.sambutan.store') }}">
                @csrf

                @if($sambutan)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" name="nama" value="{{ $sambutan->nama ?? '' }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Gelar</label>
                        <input type="text" name="gelar" value="{{ $sambutan->gelar ?? '' }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1">Foto</label>
                    <input type="file" name="foto" class="w-full border rounded px-3 py-2" accept="image/*" {{ !$sambutan ? 'required' : '' }}>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1">Isi Kata Sambutan</label>
                    <textarea name="isi" id="sambutan_isi">{!! $sambutan->isi ?? '' !!}</textarea>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeSambutanModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>

            <button onclick="closeSambutanModal()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

    <script>
        let isiEditor;

        function openSambutanModal() {
            const modal = document.getElementById('modalSambutan');
            modal.classList.remove('hidden');

            if (!isiEditor) {
                isiEditor = CKEDITOR.replace('sambutan_isi', {
                    height: 220,
                    removeButtons: 'Image,Flash,Table,HorizontalRule'
                });
            }
        }

        function closeSambutanModal() {
            document.getElementById('modalSambutan').classList.add('hidden');
        }

        // sync ckeditor -> textarea
        document.getElementById('sambutanForm').addEventListener('submit', function () {
            if (isiEditor) isiEditor.updateElement();
        });

        // SweetAlert feedback
        @if(session('swal_success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('swal_success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,

                // STYLE
                background: '#ffffff',
                color: '#374151', // gray-700
                iconColor: '#22c55e', // green-500
                customClass: {
                    popup: 'snackbar-toast'
                },

                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        @endif

        @if(session('swal_error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('swal_error') }}",
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,

                background: '#ffffff',
                color: '#374151',
                iconColor: '#ef4444', // red-500
                customClass: {
                    popup: 'snackbar-toast'
                },

                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        @endif
    </script>
@endpush