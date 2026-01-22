@extends('layouts.admin')
@section('title', 'Manajemen Anggota POKJA III')

<style>
    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
    <div class="p-6 space-y-6">

        {{-- CARD --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">
                    Manajemen Anggota POKJA III
                </h2>

                <button onclick="openCreateModal()" class="px-4 py-2 bg-green-600 text-white rounded">
                    Tambah Anggota
                </button>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-center">Foto</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggota as $item)
                                            <tr class="border-t">
                                                <td class="px-4 py-3 text-center">
                                                    @if($item->foto)
                                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                                            class="w-16 h-16 object-cover rounded border mx-auto">
                                                    @else
                                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center mx-auto">
                                                            <span class="text-gray-500 text-sm">No Foto</span>
                                                        </div>
                                                    @endif
                                                </td>

                                                <td class="px-4 py-3 font-medium">
                                                    {{ $item->nama }}
                                                </td>

                                                <td class="px-4 py-3">
                                                    {{ $item->jabatan }}
                                                </td>

                                                <td class="px-4 py-3 text-center flex justify-center gap-2">

                                                    <button type="button" class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 transition"
                                                        onclick="openEditModal(
                                '{{ $item->id }}',
                                '{{ $item->nama }}',
                                '{{ $item->jabatan }}',
                                '{{ route('admin.anggotapokja3.update', $item->id) }}'
                            )">
                                                        Update
                                                    </button>


                                                    {{-- Tombol Delete --}}
                                                    <form action="{{ route('admin.anggotapokja3.destroy', $item->id) }}" method="POST"
                                                        class="form-delete">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 transition">
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </td>
                                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500 italic">
                                    Belum ada anggota POKJA III
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ================= MODAL TAMBAH / UPDATE ================= --}}
    <div id="modalAnggota" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-lg w-full max-w-2xl p-6 relative">

            <h3 id="modalTitle" class="text-lg font-semibold mb-4">
                Input Anggota POKJA III
            </h3>

            <form method="POST" id="formAnggota" action="{{ route('admin.anggotapokja3.store') }}"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="POST"> {{-- default POST untuk create --}}

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="font-semibold">Nama</label>
                        <input type="text" name="nama" id="namaAnggota" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="font-semibold">Jabatan</label>
                        <select name="jabatan" id="jabatanAnggota" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="Ketua Bidang">Ketua Bidang</option>
                            <option value="Ketua Pokja III">Ketua Pokja III</option>
                            <option value="Wakil Ketua Pokja III">Wakil Ketua Pokja III</option>
                            <option value="Sekretaris">Sekretaris</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="font-semibold">Foto</label>
                        <input type="file" name="foto" class="w-full border rounded p-2">
                    </div>

                </div>

                <div class="flex justify-end gap-2 mt-6">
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

    <script>
        function openCreateModal() {
            document.getElementById('modalTitle').innerText = 'Input Anggota POKJA III';
            const form = document.getElementById('formAnggota');
            form.action = "{{ route('admin.anggotapokja3.store') }}";
            form.querySelector('input[name="_method"]').value = 'POST'; // reset ke POST
            document.getElementById('namaAnggota').value = '';
            document.getElementById('jabatanAnggota').value = '';
            document.getElementById('modalAnggota').classList.remove('hidden');
        }
        function openEditModal(id, nama, jabatan, url) {
            const form = document.getElementById('formAnggota');
            form.action = url; // URL pasti sesuai route Laravel
            form.querySelector('input[name="_method"]').value = 'PUT';

            document.getElementById('namaAnggota').value = nama;
            document.getElementById('jabatanAnggota').value = jabatan;

            document.getElementById('modalTitle').innerText = 'Update Anggota POKJA III';
            document.getElementById('modalAnggota').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modalAnggota').classList.add('hidden');
            const putMethod = document.querySelector('#formAnggota input[name="_method"]');
            if (putMethod) putMethod.value = 'POST';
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: 'Data anggota POKJA II akan dihapus permanen',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

@endpush