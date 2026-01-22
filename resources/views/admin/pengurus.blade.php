@extends('layouts.admin')

@section('title', 'Manajemen Pengurus PKK')

<style>
    table tbody tr:hover {
        background-color: #f9fafb;
    }
</style>

@section('content')
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-xl font-semibold">Manajemen Pengurus PKK</h2>
            <button onclick="openCreateModal()" class="px-4 py-2 bg-green-600 text-white rounded">
                Tambah Pengurus
            </button>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-3 w-16">No</th>
                        <th class="border px-4 py-3 text-left">Nama</th>
                        <th class="border px-4 py-3 text-left">Bagian</th>
                        <th class="border px-4 py-3 text-left">Jabatan</th>
                        <th class="border px-4 py-3 w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengurus as $index => $item)
                        <tr>
                            <td class="border px-4 py-3">{{ $index + 1 }}</td>
                            <td class="border px-4 py-3">{{ $item->nama }}</td>
                            <td class="border px-4 py-3 font-semibold">{{ $item->bagian }}</td>
                            <td class="border px-4 py-3">{{ $item->jabatan }}</td>
                            <td class="border px-4 py-3">
                                <div class="flex gap-2">
                                    <button class="px-3 py-1 bg-blue-600 text-white rounded edit-btn" data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama }}" data-bagian="{{ $item->bagian }}"
                                        data-jabatan="{{ $item->jabatan }}">
                                        Edit
                                    </button>

                                    <button onclick="confirmDelete({{ $item->id }})"
                                        class="px-3 py-1 bg-red-600 text-white rounded">
                                        Hapus
                                    </button>

                                    <form id="delete-form-{{ $item->id }}"
                                        action="{{ route('admin.pengurus.destroy', $item->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border px-4 py-6 text-center text-gray-500">
                                Data pengurus belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= MODAL ================= --}}
    <div id="modalPengurus" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-xl p-6 relative">
            
            <h3 id="modalTitle" class="text-lg font-semibold mb-4"></h3>

            <div class="mb-2 rounded border-l-4 border-yellow-400 bg-yellow-50 px-2 py-1 text-yellow-800 text-xs">
                <span class="font-semibold">Perhatian:</span>
                Harap input pengurus sesuai <b>urutan jabatan yang benar</b>.
                Data akan ditampilkan mengikuti urutan tersebut.
            </div>

            <form id="pengurusForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod">

                <div class="space-y-4">

                    <div>
                        <label class="font-semibold">Nama</label>
                        <input type="text" name="nama" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="font-semibold">Bagian</label>
                        <select name="bagian" id="bagian" class="w-full border rounded p-2" required
                            onchange="updateJabatan()">
                            <option value="">-- Pilih Bagian --</option>
                            <option value="Sekretariat">Sekretariat</option>
                            <option value="POKJA I">POKJA I</option>
                            <option value="POKJA II">POKJA II</option>
                            <option value="POKJA III">POKJA III</option>
                            <option value="POKJA IV">POKJA IV</option>
                            <option value="POKSUS">POKSUS</option>
                            <option value="STAFF AHLI">STAFF AHLI</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold">Jabatan</label>
                        <select name="jabatan" id="jabatan" class="w-full border rounded p-2" required>
                            <option value="">-- Pilih Jabatan --</option>
                        </select>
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
        /* ================= TOAST ================= */
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        @if(session('swal_success'))
            Toast.fire({ icon: 'success', title: "{{ session('swal_success') }}" });
        @endif

        @if(session('swal_error'))
            Toast.fire({ icon: 'error', title: "{{ session('swal_error') }}" });
        @endif

        @if($errors->any())
            Toast.fire({ icon: 'warning', title: 'Validasi gagal!' });
        @endif
    </script>

    <script>
                    /* ================= JABATAN MAP ================= */
                    const jabatanMap = {
            "Sekretariat": ["Sekretaris", "Sekretaris I", "Bendahara"],
            "POKJA I": ["Ketua Pokja I", "Wakil Ketua Pokja I", "Sekretaris Pokja I", "Anggota Pokja I"],
            "POKJA II": ["Ketua Pokja II", "Wakil Ketua Pokja II", "Sekretaris Pokja II", "Anggota Pokja II"],
            "POKJA III": ["Ketua Pokja III", "Wakil Ketua Pokja III", "Sekretaris Pokja III", "Anggota Pokja III"],
            "POKJA IV": ["Ketua Pokja IV", "Wakil Ketua Pokja IV", "Sekretaris Pokja IV", "Anggota Pokja IV"],
            "POKSUS": ["Ketua Poksus", "Wakil Ketua Poksus", "Sekretaris Poksus", "Anggota Poksus"],
            "STAFF AHLI": ["Staff Ahli"]
        };

        function updateJabatan(selected = null) {
            const bagian = document.getElementById('bagian').value;
            const jabatanSelect = document.getElementById('jabatan');
            jabatanSelect.innerHTML = '<option value="">-- Pilih Jabatan --</option>';

            if (jabatanMap[bagian]) {
                jabatanMap[bagian].forEach(jabatan => {
                    const opt = document.createElement('option');
                    opt.value = jabatan;
                    opt.textContent = jabatan;
                    if (jabatan === selected) opt.selected = true;
                    jabatanSelect.appendChild(opt);
                });
            }
        }

        /* ================= MODAL ================= */
        function openCreateModal() {
            document.getElementById('modalPengurus').classList.remove('hidden');
            document.getElementById('modalTitle').innerText = 'Tambah Pengurus';
            document.getElementById('pengurusForm').action = "{{ route('admin.pengurus.store') }}";
            document.getElementById('formMethod').value = '';

            document.querySelector('[name=nama]').value = '';
            document.querySelector('[name=bagian]').value = '';
            updateJabatan();
        }

        function closeModal() {
            document.getElementById('modalPengurus').classList.add('hidden');
        }

        /* ================= EDIT ================= */
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('modalPengurus').classList.remove('hidden');
                document.getElementById('modalTitle').innerText = 'Edit Pengurus';

                document.getElementById('pengurusForm').action =
                    "{{ url('admin/pengurus') }}/" + this.dataset.id;

                document.getElementById('formMethod').value = 'PUT';

                document.querySelector('[name=nama]').value = this.dataset.nama;
                document.querySelector('[name=bagian]').value = this.dataset.bagian;

                updateJabatan(this.dataset.jabatan);
            });
        });

        /* ================= DELETE ================= */
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data pengurus akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endpush