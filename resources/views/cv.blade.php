<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - {{ $biodata->nama_lengkap ?? 'Nama Mahasiswa' }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Font default */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #a8e0ff 0%, #6f9dff 100%); /* Warna Rimuru */
            color: #1a202c;
            position: relative; 
            overflow-x: hidden; 
        }

        /* [EFEK BARU 1: LIQUID SPOTLIGHT] */
        #spotlight {
            position: fixed;
            inset: 0;
            z-index: 10;
            pointer-events: none;
            background: radial-gradient(circle at 50% 50%, rgba(173, 216, 230, 0.3), rgba(173, 216, 230, 0) 350px);
            filter: blur(8px);
            transition: background 0.1s ease-out;
        }

        /* Mengatur agar semua konten ada di atas spotlight */
        header, main, footer {
            position: relative;
            z-index: 20;
        }

        /* Efek Glassmorphism (Nuansa Kaca Apple) */
        .glassmorphism {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }

        /* Hover effect untuk navigasi/tombol */
        .nav-link, .hero-button {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .nav-link::before, .hero-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: skewX(-20deg);
            transition: all 0.5s ease;
        }
        .nav-link:hover::before, .hero-button:hover::before {
            left: 100%;
        }

        /* Styling header */
        header {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* [EFEK BARU 2: SCROLL REVEAL ANIMATION] */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            will-change: opacity, transform;
        }
        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* [VIDEO BACKGROUND UNTUK TENTANG SAYA] */
        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* Pastikan video menutupi area */
            /* [PERUBAHAN] Dibuat lebih gelap agar kontras */
            filter: grayscale(20%) brightness(50%); 
            z-index: -1; /* Di belakang konten */
        }
        .about-content-wrapper {
            position: relative;
            z-index: 1; /* Konten di atas video */
        }
        
        /* [PERUBAHAN UNTUK READABILITY] */
        .text-on-video {
            color: #f3f4f6; /* text-gray-100 */
            /* Menambahkan bayangan tipis agar teks 'pop out' dari video */
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }
        .title-on-video {
            color: #ffffff; /* Putih */
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
        }

        /* [RIMURU ILLUSTRATION ANIMATION] */
        #rimuru-illustration {
            animation: float 6s ease-in-out infinite; /* Animasi mengambang */
            transition: transform 0.3s ease-out;
        }
        #rimuru-illustration:hover {
            transform: scale(1.05) translateY(-5px); /* Sedikit membesar saat hover */
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.5); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.7); }
    </style>
</head>
<body class="text-gray-900">

    <div id="spotlight"></div>
    
    <header class="fixed top-0 left-0 w-full z-50 shadow-md">
        <nav class="max-w-7xl mx-auto flex items-center justify-between p-4">
            <div class="text-2xl font-extrabold text-blue-800">
                {{ $biodata->nama_lengkap ?? 'Nama Anda' }}
            </div>
            <div class="flex items-center space-x-6 font-medium text-gray-700">
                <a href="#about" class="nav-link hover:text-blue-600">Tentang</a>
                <a href="#education" class="nav-link hover:text-blue-600">Pendidikan</a>
                <a href="#experience" class="nav-link hover:text-blue-600">Pengalaman</a>
                <a href="#skills" class="nav-link hover:text-blue-600">Keahlian</a>
                <a href="#contact" class="nav-link hover:text-blue-600">Kontak</a>
            </div>
        </nav>
    </header>

    <main class="w-full">
        
        <section id="hero" class="relative h-screen flex items-center justify-center text-center overflow-hidden">
            <div class="absolute inset-0 z-0 opacity-80" style="
                background: linear-gradient(135deg, #a8e0ff 0%, #6f9dff 100%);
                animation: bg-animate 15s ease infinite alternate;
                background-size: 200% 200%;
            "></div>
            <style>
                @keyframes bg-animate {
                    0% { background-position: 0% 50%; }
                    50% { background-position: 100% 50%; }
                    100% { background-position: 0% 50%; }
                }
            </style>
            <div class="relative z-10 glassmorphism p-10 md:p-16 rounded-3xl max-w-4xl mx-auto text-white shadow-2xl">
                <img src="{{ $biodata->foto_profil ?? 'https://via.placeholder.com/300' }}" 
                     alt="Foto Profil {{ $biodata->nama_lengkap }}" 
                     class="w-40 h-40 md:w-48 md:h-48 rounded-full object-cover border-4 border-white shadow-lg mx-auto mb-6">
                
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight text-blue-900 drop-shadow-lg">
                    Hallo, Saya {{ $biodata->nama_lengkap ?? 'Nama Kamu' }}
                </h1>
                <p class="text-xl md:text-2xl font-light text-blue-700 mt-4 max-w-2xl mx-auto">
                    Mahasiswa Teknik Informatika dengan minat di bidang Digital Content Creation dan Creative Design.
                </p>
                <div class="mt-8 flex justify-center space-x-4">
                    <a href="#about" class="hero-button bg-blue-700 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-blue-800 flex items-center gap-2">
                        <i class="fas fa-arrow-down"></i> Lihat Selengkapnya
                    </a>
                </div>
            </div>
            
            {{-- [RIMURU ILLUSTRATION DI HERO SECTION] --}}
            <img id="rimuru-illustration" 
                 src="{{ asset('assets/images/zimuru.png') }}" 
                 alt="Zimuru Illustration" 
                 class="absolute bottom-5 right-5 w-32 md:w-48 lg:w-64 z-10 opacity-90">
        </section>

        
        <section id="about" class="relative max-w-7xl mx-auto p-8 md:p-12 mt-16 glassmorphism rounded-3xl shadow-lg reveal-on-scroll overflow-hidden">
            {{-- [VIDEO AUTOPLAY SEBAGAI BACKGROUND] --}}
            <video class="video-background" autoplay loop muted playsinline>
                <source src="{{ asset('assets/video/tentangsaya.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>

            <div class="about-content-wrapper">
                <h2 class="text-5xl md:text-6xl font-black text-white mb-12 title-on-video">
                    Tentang Saya
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                    
                    <div class="glassmorphism rounded-2xl p-6">
                        <div class="text-on-video leading-relaxed text-lg">
                            <p class="mb-4">
                                {{ $biodata->tentang_saya ?? 'Silakan isi deskripsi tentang diri Anda di sini. Jelaskan minat, passion, dan apa yang ingin Anda capai.' }}
                            </p> 
                            <p class="mb-4">
                                Saya memiliki pengalaman dalam organisasi sebagai Ketua OSIS dan terampil menggunakan tools desain grafis, editing video, dan fotografi. Sedang aktif mempelajari web framework CodeIgniter 4 sebagai bekal dalam pengembangan aplikasi.
                            </p>
                            
                            <div class="p-4 bg-white/70 rounded-2xl border border-white/50 mt-6 flex items-center gap-3">
                                <i class="fas fa-map-marker-alt text-blue-700 text-xl"></i>
                                <strong class="text-blue-800">Alamat:</strong> 
                                <span class="text-gray-900 font-medium">{{ $biodata->alamat ?? 'Belum Diisi' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-center">
                        {{-- Kolom ini sengaja dikosongkan agar teks ada di kiri --}}
                    </div>
                </div>
            </div>
        </section>

        
        <section id="education" class="max-w-7xl mx-auto p-8 md:p-12 mt-16 glassmorphism rounded-3xl shadow-lg reveal-on-scroll">
            <h2 class="text-5xl md:text-6xl font-black text-blue-900 mb-12">
                Riwayat Pendidikan
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($biodata->pendidikan as $sekolah)
                    <div class="history-card bg-white/70 p-6 rounded-2xl shadow-md border border-white/50">
                        <h4 class="text-2xl font-semibold text-blue-700 mb-1">{{ $sekolah->institusi }}</h4>
                        <p class="text-lg text-gray-800 font-medium">{{ $sekolah->jurusan }}</p>
                        <p class="text-md text-gray-600 mt-2">
                            <i class="far fa-calendar-alt mr-2"></i>{{ $sekolah->tahun_mulai }} - {{ $sekolah->tahun_selesai }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center col-span-2">Data pendidikan belum diisi.</p>
                @endforelse
            </div>
        </section>

        
        <section id="experience" class="max-w-7xl mx-auto p-8 md:p-12 mt-16 glassmorphism rounded-3xl shadow-lg reveal-on-scroll">
            <h2 class="text-5xl md:text-6xl font-black text-blue-900 mb-12">
                Pengalaman
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($biodata->pengalaman as $kerja)
                    <div class="history-card bg-white/70 p-6 rounded-2xl shadow-md border border-white/50">
                        <h4 class="text-2xl font-semibold text-blue-700 mb-1">{{ $kerja->posisi }}</h4>
                        <p class="text-lg text-gray-800 font-medium mb-2">{{ $kerja->perusahaan }}</p>
                        <p class="text-md text-gray-700 leading-relaxed mb-3">{{ $kerja->deskripsi }}</p>
                        <p class="text-md text-gray-600 text-right">
                            <i class="far fa-calendar-alt mr-2"></i>{{ $kerja->tahun_mulai }} - {{ $kerja->tahun_selesai }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center col-span-2">Belum ada pengalaman profesional/organisasi.</p>
                @endforelse
            </div>
        </section>

        
        <section id="skills" class="max-w-7xl mx-auto p-8 md:p-12 mt-16 glassmorphism rounded-3xl shadow-lg reveal-on-scroll">
            <h2 class="text-5xl md:text-6xl font-black text-blue-900 mb-12">
                Keahlian
            </h2>
            <p class="text-gray-700 max-w-2xl mb-10 text-lg">
                Berikut adalah beberapa keahlian (soft skills dan teknis) yang saya kuasai.
            </p>
            <div class="flex flex-wrap gap-4">
                @forelse($biodata->keahlian as $skill)
                    <span class="bg-blue-600 text-white text-lg font-medium px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transform hover:scale-105 transition duration-300">
                        {{ $skill->nama_keahlian }} 
                        @if($skill->level_keahlian)
                            <span class="font-light text-blue-200">({{ $skill->level_keahlian }})</span>
                        @endif
                    </span>
                @empty
                    <p class="text-gray-500">Data keahlian belum diisi.</p>
                @endforelse
            </div>
        </section>

        
        <section id="contact" class="max-w-7xl mx-auto p-8 md:p-12 mt-16 glassmorphism rounded-3xl shadow-lg mb-20 reveal-on-scroll">
            <h2 class="text-5xl md:text-6xl font-black text-blue-900 mb-12">
                Kontak Saya
            </h2>
            <p class="text-gray-700 max-w-2xl mb-10 text-lg">
                Jangan ragu untuk menghubungi saya melalui platform di bawah ini.
            </p>
            
            <div class="flex flex-col md:flex-row justify-start gap-6">
                <a href="mailto:{{ $biodata->email }}" class="flex items-center gap-3 p-4 bg-white/70 rounded-2xl hover:bg-white transition duration-300 shadow-md border border-white/50 nav-link">
                    <i class="fas fa-envelope h-6 w-6 text-blue-600"></i>
                    <span class="font-medium text-gray-800 text-lg">{{ $biodata->email ?? 'email@example.com' }}</span>
                </a>
                <a href="tel:{{ $biodata->telepon }}" class="flex items-center gap-3 p-4 bg-white/70 rounded-2xl hover:bg-white transition duration-300 shadow-md border border-white/50 nav-link">
                    <i class="fas fa-phone h-6 w-6 text-blue-600"></i>
                    <span class="font-medium text-gray-800 text-lg">{{ $biodata->telepon ?? '+62 812-3456-7890' }}</span>
                </a>
                <a href="https://github.com/mzidaneazzam" target="_blank" class="flex items-center gap-3 p-4 bg-white/70 rounded-2xl hover:bg-white transition duration-300 shadow-md border border-white/50 nav-link">
                    <i class="fab fa-github h-6 w-6 text-blue-600"></i>
                    <span class="font-medium text-gray-800 text-lg">mzidaneazzam</span>
                </a>
                @if($biodata->instagram)
                <a href="https://instagram.com/{{ $biodata->instagram }}" target="_blank" class="flex items-center gap-3 p-4 bg-white/70 rounded-2xl hover:bg-white transition duration-300 shadow-md border border-white/50 nav-link">
                    <i class="fab fa-instagram h-6 w-6 text-blue-600"></i> 
                    <span class="font-medium text-gray-800 text-lg">{{ $biodata->instagram }}</span>
                </a>
                @endif
            </div>
        </section>
    </main>

    <footer class="text-center py-8 text-gray-700 bg-white/60 glassmorphism mt-10">
        <p>&copy; {{ date('Y') }} {{ $biodata->nama_lengkap ?? 'Nama Anda' }}. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // --- [LIQUID SPOTLIGHT] ---
            const spotlight = document.getElementById('spotlight');
            if (spotlight) {
                window.addEventListener('mousemove', (e) => {
                    const { clientX: x, clientY: y } = e;
                    spotlight.style.background = `radial-gradient(circle at ${x}px ${y}px, rgba(173, 216, 230, 0.3), rgba(173, 216, 230, 0) 350px)`;
                });
            }

            // --- [SCROLL REVEAL ANIMATION] ---
            const revealElements = document.querySelectorAll('.reveal-on-scroll');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1 // Pemicu: saat 10% dari elemen terlihat
            });

            revealElements.forEach(el => {
                observer.observe(el);
            });

            // --- [NAVIGASI SMOOTH SCROLL] ---
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

        });
    </script>

</body>
</html>