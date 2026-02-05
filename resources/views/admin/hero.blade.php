@extends('layouts.admin')

@section('title', 'Manajemen Hero PKK')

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
                <h2 class="text-xl font-semibold">Manajemen Hero</h2>

                <button onclick="openHeroModal()" class="px-4 py-2 bg-green-600 text-white rounded">
                    Edit Hero
                </button>
            </div>

            {{-- PREVIEW HERO --}}
            {{-- PREVIEW HERO --}}
            @if($hero)
                <div class="border rounded p-4 space-y-4">

                    {{-- TEXT --}}
                    <div>
                        <h1 class="text-2xl font-bold ck-content">{!! $hero->title !!}</h1>
                        <div class="mt-2 text-gray-600 ck-content">{!! $hero->subTitle !!}</div>
                    </div>

                    {{-- IMAGE PREVIEW --}}
                    @if($hero->image)
                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">Background Image</p>
                            <img src="{{ asset('storage/' . $hero->image) }}"
                                class="w-full max-h-72 object-cover rounded-lg border shadow-sm">
                        </div>
                    @endif

                </div>
            @else
                <div class="p-4 text-gray-500 border rounded">Belum ada data hero</div>
            @endif

        </div>
    </div>

    {{-- MODAL --}}
    <div id="modalHero" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-lg w-full max-w-3xl p-6 relative">
            <h3 id="modalTitle" class="text-lg font-semibold mb-4">Edit Hero</h3>

            <form id="heroForm" method="POST" enctype="multipart/form-data"
                action="{{ $hero ? route('admin.hero.update', $hero->id) : route('admin.hero.store') }}">
                @csrf

                @if($hero)
                    @method('PUT') {{-- update --}}
                @endif

                <label class="block text-sm font-medium mb-1">Title</label>
                <textarea name="title" id="hero_title">{!! $hero->title ?? '' !!}</textarea>

                <label class="block text-sm font-medium mt-4 mb-1">subTitle</label>
                <textarea name="subTitle" id="hero_subtitle">{!! $hero->subTitle ?? '' !!}</textarea>

                <label class="block text-sm font-medium mt-4 mb-1">Background Image</label>
                <input type="file" name="image" class="w-full border rounded px-3 py-2" accept="image/*" {{ !$hero ? 'required' : '' }}>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeHeroModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>

            <button onclick="closeHeroModal()" class="absolute top-3 right-3 text-gray-500 hover:text-red-500">✕</button>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

    <script>
        let titleEditor, subtitleEditor;

        function openHeroModal() {
            const modal = document.getElementById('modalHero');
            modal.classList.remove('hidden');

            if (!titleEditor) {
                titleEditor = CKEDITOR.replace('hero_title', {
                    height: 120,
                    removeButtons: 'Image,Flash,Table,HorizontalRule'
                });
            }

            if (!subtitleEditor) {
                subtitleEditor = CKEDITOR.replace('hero_subtitle', {
                    height: 160,
                    removeButtons: 'Image,Flash,Table,HorizontalRule'
                });
            }
        }

        function closeHeroModal() {
            document.getElementById('modalHero').classList.add('hidden');
        }

        // sync ckeditor -> textarea
        document.getElementById('heroForm').addEventListener('submit', function () {
            if (titleEditor) titleEditor.updateElement();
            if (subtitleEditor) subtitleEditor.updateElement();
        });
    </script>
@endpush