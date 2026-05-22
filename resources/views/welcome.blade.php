<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyNotepad - Catat Ide Brilianmu</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased bg-[#050505] text-white overflow-x-hidden selection:bg-purple-500/30">
    <!-- Dynamic grid background for premium feel -->
    <div class="fixed inset-0 z-[-2] h-screen w-screen bg-[#050505]">
        <div class="absolute h-full w-full bg-[radial-gradient(#ffffff11_1px,transparent_1px)] [background-size:16px_16px] [mask-image:radial-gradient(ellipse_50%_50%_at_50%_50%,#000_70%,transparent_100%)]"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 border-b border-white/5 bg-[#050505]/70 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center font-bold text-white shadow-[0_0_20px_rgba(168,85,247,0.4)]">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </div>
                <span class="font-semibold text-lg tracking-tight">MyNotepad</span>
            </div>
            
            <div class="flex items-center gap-5 text-sm font-medium">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/notes') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-white text-black hover:bg-gray-200 transition-all duration-200 hover:scale-105 shadow-[0_0_15px_rgba(255,255,255,0.1)]">Daftar Gratis</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative pt-32 pb-20 lg:pt-52 lg:pb-32 px-6 max-w-7xl mx-auto flex flex-col items-center text-center">
        <!-- Glow effect behind hero -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[400px] bg-purple-600/20 rounded-full blur-[120px] pointer-events-none -z-10"></div>
        
        <a href="#features" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-white/10 bg-white/5 backdrop-blur-md text-xs font-medium text-gray-300 mb-8 animate-fade-in-up hover:bg-white/10 transition-colors cursor-pointer">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
            </span>
            Memperkenalkan MyNotepad v1.0
        </a>
        
        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tighter mb-8 max-w-4xl mx-auto leading-[1.1] animate-fade-in-up" style="animation-delay: 100ms;">
            Cara <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">elegan</span> untuk<br class="hidden sm:block" /> mengelola pikiran Anda.
        </h1>
        
        <p class="text-lg text-gray-400 max-w-2xl mx-auto mb-12 animate-fade-in-up font-light" style="animation-delay: 200ms;">
            Platform pencatatan modern yang dibangun untuk kecepatan, privasi absolut, dan pengalaman menulis tanpa gangguan. Tinggalkan catatan lama Anda.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center gap-4 animate-fade-in-up" style="animation-delay: 300ms;">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-white text-black font-semibold hover:scale-105 hover:shadow-[0_0_30px_rgba(255,255,255,0.2)] transition-all duration-300 flex items-center justify-center gap-2">
                Mulai Gratis 
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="#features" class="w-full sm:w-auto px-8 py-3.5 rounded-full border border-white/10 bg-white/5 text-white font-medium hover:bg-white/10 hover:border-white/20 transition-all duration-300 flex items-center justify-center">
                Pelajari Fitur
            </a>
        </div>
    </main>

    <!-- Bento Grid Features Section -->
    <section id="features" class="py-24 px-6 max-w-5xl mx-auto relative z-10">
        <div class="flex flex-col items-center text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight mb-4">Kesederhanaan yang bertenaga</h2>
            <p class="text-gray-400 max-w-xl">MyNotepad membawa semua yang Anda butuhkan tanpa kerumitan yang tidak perlu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 auto-rows-[220px]">
            
            <!-- Feature 1: Privacy (Large horizontal) -->
            <div class="md:col-span-2 rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-transparent p-8 flex flex-col relative overflow-hidden group hover:border-white/20 transition-colors backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="h-12 w-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mb-auto relative z-10 group-hover:scale-110 group-hover:bg-indigo-500/20 transition-all duration-500">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <div class="relative z-10 mt-6">
                    <h3 class="text-xl font-semibold mb-2 text-white">Privasi Data Terjamin</h3>
                    <p class="text-sm text-gray-400 max-w-md">Arsitektur terisolasi memastikan catatan Anda tidak akan pernah bocor ke pengguna lain. Keamanan tingkat tinggi tanpa konfigurasi rumit.</p>
                </div>
            </div>

            <!-- Feature 2: Speed (Vertical) -->
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-transparent p-8 flex flex-col relative overflow-hidden group hover:border-white/20 transition-colors backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-b from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="h-12 w-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mb-auto relative z-10 group-hover:scale-110 group-hover:bg-purple-500/20 transition-all duration-500">
                    <svg class="w-6 h-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div class="relative z-10 mt-6">
                    <h3 class="text-xl font-semibold mb-2 text-white">Sangat Cepat</h3>
                    <p class="text-sm text-gray-400">Dibangun dengan teknologi terbaru untuk performa memukau.</p>
                </div>
            </div>

            <!-- Feature 3: Minimalist (Vertical) -->
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-transparent p-8 flex flex-col relative overflow-hidden group hover:border-white/20 transition-colors backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-tr from-pink-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="h-12 w-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mb-auto relative z-10 group-hover:scale-110 group-hover:bg-pink-500/20 transition-all duration-500">
                    <svg class="w-6 h-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"></path></svg>
                </div>
                <div class="relative z-10 mt-6">
                    <h3 class="text-xl font-semibold mb-2 text-white">UI Bebas Distraksi</h3>
                    <p class="text-sm text-gray-400">Tampilan bersih memungkinkan Anda fokus pada apa yang paling penting.</p>
                </div>
            </div>

            <!-- Feature 4: CRUD operations (Large horizontal) -->
            <div class="md:col-span-2 rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-transparent p-8 flex flex-col relative overflow-hidden group hover:border-white/20 transition-colors backdrop-blur-sm">
                <div class="absolute inset-0 bg-gradient-to-tl from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="absolute top-0 right-0 w-64 h-full bg-white/[0.02] border-l border-white/5 hidden md:block">
                    <!-- Faux UI for visual interest -->
                    <div class="p-6 h-full flex flex-col gap-3">
                        <div class="h-4 w-24 bg-white/10 rounded"></div>
                        <div class="h-2 w-full bg-white/5 rounded mt-4"></div>
                        <div class="h-2 w-4/5 bg-white/5 rounded"></div>
                        <div class="h-2 w-full bg-white/5 rounded"></div>
                    </div>
                </div>

                <div class="h-12 w-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mb-auto relative z-10 group-hover:scale-110 group-hover:bg-blue-500/20 transition-all duration-500">
                    <svg class="w-6 h-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <div class="relative z-10 mt-6 max-w-sm">
                    <h3 class="text-xl font-semibold mb-2 text-white">Pengelolaan Mudah</h3>
                    <p class="text-sm text-gray-400">Sistem CRUD (Create, Read, Update, Delete) yang intuitif. Mengedit pemikiran Anda menjadi semudah membalik telapak tangan.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 mt-20 bg-black/20">
        <div class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row items-center justify-between">
            <div class="flex items-center gap-2 mb-4 md:mb-0 opacity-80 hover:opacity-100 transition-opacity">
                <div class="w-6 h-6 rounded bg-gradient-to-br from-indigo-500 to-pink-500 flex items-center justify-center font-bold text-white text-xs">
                    <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </div>
                <span class="font-medium text-sm text-gray-300">MyNotepad © 2026</span>
            </div>
            <div class="text-sm text-gray-500 flex gap-6">
                <span>Ditenagai oleh Laravel</span>
                <span>Desain Premium</span>
            </div>
        </div>
    </footer>

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); filter: blur(5px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }
    </style>
</body>
</html>
