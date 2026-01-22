@extends('layouts.umum')
@section('title', 'Kontak')

<style>
    @keyframes fadeSlideUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .scroll-animate {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }

    .scroll-animate.show {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .float-animation {
        animation: float 3s ease-in-out infinite;
    }

    .contact-card {
        transition: all 0.3s ease;
        border-left: 4px solid #3b82f6;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .form-input {
        transition: all 0.3s ease;
        border: 2px solid #e5e7eb;
    }

    .form-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .icon-wrapper {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(59, 130, 246, 0.1);
        transition: all 0.3s ease;
    }

    .contact-item:hover .icon-wrapper {
        background: #38bdf8;
        transform: scale(1.1);
    }

    .contact-item:hover .icon-wrapper i {
        color: white;
    }

    .map-container {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .pulse-dot {
        width: 12px;
        height: 12px;
        background: #ef4444;
        border-radius: 50%;
        position: relative;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }
    }
</style>

@section('content')

    {{-- ===== ENHANCED HEADER ===== --}}
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4">KONTAK</h1>
            <p class="max-w-2xl text-base md:text-lg">
                Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis pemerintah.
            </p>

            <nav class="mt-6 scroll-animate" aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center text-sm md:text-base text-gray-200 gap-2">
                    <li>
                        <a href="{{ route('umum.index') }}"
                            class="!text-[#38bdf8] hover:!text-white transition font-medium">
                            Beranda
                        </a>
                    </li>
                    <li class="opacity-60">›</li>
                    <li class="font-semibold text-white">Kontak</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ===== ENHANCED CONTENT ===== --}}
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-16 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                {{-- ===== ENHANCED INFO KONTAK ===== --}}
                <div class="lg:col-span-1 space-y-8">
                    <div class="scroll-animate">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6">Mari Berkomunikasi</h2>
                        <p class="text-gray-600 mb-8">
                            Tim kami siap membantu Anda dengan senang hati. Hubungi kami melalui berbagai cara di bawah ini.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="contact-item scroll-animate">
                            <div class="contact-card bg-white p-6 rounded-xl shadow-sm border">
                                <div class="flex items-start gap-4">
                                    <div class="icon-wrapper">
                                        <i class="fas fa-phone text-[#38bdf8] text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">Telepon</h3>
                                        <p class="text-gray-600">{{ $kontak->no_telepon ?? '-' }}</p>
                                        <p class="text-sm text-gray-500 mt-1">Senin - Jumat, 08:00 - 17:00</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item scroll-animate">
                            <div class="contact-card bg-white p-6 rounded-xl shadow-sm border">
                                <div class="flex items-start gap-4">
                                    <div class="icon-wrapper">
                                        <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">Alamat</h3>
                                        <p class="text-gray-600">{{ $kontak->alamat ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item scroll-animate">
                            <div class="contact-card bg-white p-6 rounded-xl shadow-sm border">
                                <div class="flex items-start gap-4">
                                    <div class="icon-wrapper">
                                        <i class="fas fa-clock text-purple-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 mb-1">Jam Operasional</h3>
                                        <p class="text-gray-600">{{ $kontak->jam_operasional ?? '-' }}</p>
                                        <div class="flex items-center gap-2 mt-2">
                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                            <span class="text-sm text-green-600">Sedang Buka</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===== ENHANCED FORM PESAN ===== --}}
                <div class="lg:col-span-2">
                    <div class="scroll-animate">
                        <div class="rounded-2xl p-8 shadow-lg">
                            <div class="text-center mb-8">
                                <h2 class="text-3xl font-bold text-gray-800 mb-2">Kirim Pesan</h2>
                                <p class="text-gray-600">Hubungi kami dengan mengisi form dibawah ini</p>
                            </div>

                            <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6">
                                @csrf

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block mb-2 font-medium text-gray-700">
                                            <i class="fas fa-user mr-2 text-[#38bdf8]"></i>Nama Lengkap
                                        </label>
                                        <input type="text" name="nama" value="{{ old('nama') }}"
                                            class="form-input w-full rounded-lg px-4 py-3 focus:outline-none"
                                            placeholder="Masukkan nama Anda" required>
                                    </div>

                                    <div>
                                        <label class="block mb-2 font-medium text-gray-700">
                                            <i class="fas fa-envelope mr-2 text-[#38bdf8]"></i>Email
                                        </label>
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            class="form-input w-full rounded-lg px-4 py-3 focus:outline-none"
                                            placeholder="email@contoh.com" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-2 font-medium text-gray-700">
                                        <i class="fas fa-tag mr-2 text-[#38bdf8]"></i>Subjek
                                    </label>
                                    <input type="text" name="subjek" value="{{ old('subjek') }}"
                                        class="form-input w-full rounded-lg px-4 py-3 focus:outline-none"
                                        placeholder="Apa yang bisa kami bantu?" required>
                                </div>

                                <div>
                                    <label class="block mb-2 font-medium text-gray-700">
                                        <i class="fas fa-comment-dots mr-2 text-[#38bdf8]"></i>Pesan
                                    </label>
                                    <textarea name="pesan" rows="5"
                                        class="form-input w-full rounded-lg px-4 py-3 focus:outline-none resize-none"
                                        placeholder="Tulis pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                                </div>

                                <div class="flex items-center justify-between">
                                    <button type="submit"
                                        class="bg-[#38bdf8] to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:from-[#38bdf8] hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center">
                                        <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                                    </button>
                                </div>
                            </form>

                            {{-- Success Message Preview --}}
                            <div class="mt-8 p-4 bg-green-50 rounded-lg border border-green-200 hidden" id="successPreview">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                                    <div>
                                        <p class="font-medium text-green-800">Pesan Terkirim!</p>
                                        <p class="text-sm text-green-600">Terima kasih telah menghubungi kami. Kami akan
                                            segera merespons.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>

    <script>
        // ===== SCROLL ANIMATION =====
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.scroll-animate')
            .forEach(el => observer.observe(el));

        // ===== CHARACTER COUNTER =====
        const textarea = document.querySelector('textarea[name="pesan"]');
        const charCount = document.getElementById('charCount');

        textarea.addEventListener('input', function () {
            const length = this.value.length;
            charCount.textContent = length;

            if (length > 450) {
                charCount.classList.add('text-orange-500');
                charCount.classList.remove('text-gray-500');
            } else {
                charCount.classList.remove('text-orange-500');
                charCount.classList.add('text-gray-500');
            }

            if (length > 500) {
                this.value = this.value.substring(0, 500);
                charCount.textContent = 500;
            }
        });

        // ===== FORM VALIDATION ENHANCEMENT =====
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input, textarea');

        inputs.forEach(input => {
            input.addEventListener('blur', function () {
                if (this.value.trim() === '') {
                    this.classList.add('border-red-300');
                } else {
                    this.classList.remove('border-red-300');
                }
            });

            input.addEventListener('input', function () {
                if (this.value.trim() !== '') {
                    this.classList.remove('border-red-300');
                    this.classList.add('border-green-300');
                }
            });
        });

        // ===== FORM SUBMIT ANIMATION =====
        form.addEventListener('submit', function (e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
            submitBtn.disabled = true;

            // Preview success message
            setTimeout(() => {
                document.getElementById('successPreview').classList.remove('hidden');
                document.getElementById('successPreview').classList.add('flex');
            }, 1000);
        });

        // ===== SWEETALERT ENHANCED =====
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('swal_success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('swal_success') }}',
                background: '#10b981',
                color: '#ffffff',
                iconColor: '#ffffff'
            });
        @endif

        @if(session('swal_error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('swal_error') }}',
                background: '#ef4444',
                color: '#ffffff',
                iconColor: '#ffffff'
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'warning',
                title: 'Silakan periksa form Anda',
                background: '#f59e0b',
                color: '#ffffff',
                iconColor: '#ffffff'
            });

            // Highlight error fields
            @foreach($errors->keys() as $key)
                const errorField = document.querySelector('[name="{{ $key }}"]');
                if (errorField) {
                    errorField.classList.add('border-red-500');
                    errorField.focus();
                }
            @endforeach
        @endif

        // ===== HOVER EFFECTS =====
        document.querySelectorAll('.contact-item').forEach(item => {
            item.addEventListener('mouseenter', function () {
                this.style.transform = 'translateY(-5px)';
            });

            item.addEventListener('mouseleave', function () {
                this.style.transform = 'translateY(0)';
            });
        });

        // ===== TYPEWRITER EFFECT FOR HEADER =====
        const headerText = "Hubungi Kami";
        const headerElement = document.querySelector('h1');
        let i = 0;

        function typeWriter() {
            if (i < headerText.length) {
                headerElement.innerHTML += headerText.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        }

        // Start typewriter effect when page loads
        window.addEventListener('load', () => {
            headerElement.innerHTML = '';
            typeWriter();
        });
    </script>
@endpush