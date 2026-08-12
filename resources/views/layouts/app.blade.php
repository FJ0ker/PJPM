<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Persatuan Juruterapi Pergigian Malaysia - PJPM')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X2F32TPTZM"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-X2F32TPTZM');
    </script>

    <!-- Configuring Tailwind Theme and Custom Styles -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        pjpm: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Styles for Desktop Dropdown Hover */
        .group:hover .group-hover\:block { display: block; }
        .group:hover .group-hover\:opacity-100 { opacity: 1; visibility: visible; }
        
        /* Smooth scrolling */
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">

    <!-- Header / Navigation -->
    <header class="bg-white shadow-md fixed w-full top-0 z-40 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <img src="{{ asset('storage/asset/Logo-PJPM.svg') }}"
                        alt="Logo PJPM"
                        class="w-30 h-12">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-6">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-pjpm-600 font-medium transition px-3 py-2 rounded-md hover:bg-pjpm-50">Laman Utama</a>
                    
                    <!-- Dropdown: Mengenai Kami -->
                    <div class="relative group h-full">
                        <button class="flex items-center text-gray-600 hover:text-pjpm-600 font-medium transition px-3 py-8">
                            Mengenai Kami
                            <svg class="ml-1 w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown Content -->
                        <div class="absolute left-0 top-[4.5rem] w-64 bg-white border border-gray-100 shadow-xl rounded-lg hidden group-hover:block transition-all z-50 overflow-hidden">
                            <div class="py-2">
                                <a href="{{ url('visi-misi-objektif') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Visi, Misi & Objektif</a>
                                <a href="{{ url('carta-organisasi') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Carta Organisasi</a>
                                <a href="{{ url('perlembagaan-persatuan') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Perlembagaan Persatuan</a>
                                <a href="{{ url('sejarah') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Sejarah</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown: Berita -->
                    <div class="relative group h-full">
                        <button class="flex items-center text-gray-600 hover:text-pjpm-600 font-medium transition px-3 py-8">
                            Berita
                            <svg class="ml-1 w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown Content -->
                        <div class="absolute left-0 top-[4.5rem] w-56 bg-white border border-gray-100 shadow-xl rounded-lg hidden group-hover:block transition-all z-50 overflow-hidden">
                            <div class="py-2">
                                <a href="{{ url('laman-presiden') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Laman Presiden</a>
                                <a href="{{ url('berita-terkini') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Berita Terkini</a>
                                <a href="{{ url('program-aktiviti') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Program/Aktiviti</a>
                                <a href="{{ url('buletin') }}" class="block px-5 py-3 text-sm text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 border-l-4 border-transparent hover:border-pjpm-600 transition-colors">Buletin</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ url('galeri') }}" class="text-gray-600 hover:text-pjpm-600 font-medium transition px-3 py-2 rounded-md hover:bg-pjpm-50">Galeri</a>
                    
                    <!-- Call to Action Button -->
                    <div class="pl-2">
                        <a href="{{ url('hubungi-kami') }}" class="bg-pjpm-600 text-white px-6 py-2.5 rounded-full hover:bg-pjpm-700 transition-colors font-medium shadow-md hover:shadow-lg">
                            Hubungi Kami
                        </a>
                    </div>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button id="mobile-menu-open" class="text-gray-600 hover:text-pjpm-600 focus:outline-none p-2 rounded-md hover:bg-gray-100 transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Sidebar Menu -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-pjpm-900 bg-opacity-40 backdrop-blur-sm z-40 hidden transition-opacity opacity-0 duration-300"></div>
    
    <div id="mobile-sidebar" class="fixed inset-y-0 right-0 w-80 bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col h-full overflow-hidden">
        
        <!-- Sidebar Header -->
        <div class="p-5 flex justify-between items-center border-b border-gray-100 bg-gray-50">
            <div class="flex items-center gap-3">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <img src="{{ asset('storage/asset/Logo-PJPM.svg') }}"
                        alt="Logo PJPM"
                        class="w-30 h-12">
                    </a>
                </div>
            </div>
            <button id="mobile-menu-close" class="text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full p-2 transition-colors focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="overflow-y-auto flex-grow px-4 py-6">
            <nav class="flex flex-col space-y-1">
                <a href="{{ url('/') }}" class="px-4 py-3.5 text-base font-semibold text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 rounded-lg transition-colors">Laman Utama</a>
                
                <!-- Mobile Dropdown: Mengenai Kami -->
                <div class="border-b border-gray-50 pb-1">
                    <button class="mobile-dropdown-btn flex items-center justify-between w-full px-4 py-3.5 text-base font-semibold text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 rounded-lg transition-colors">
                        Mengenai Kami
                        <svg class="w-5 h-5 transition-transform duration-300 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="mobile-dropdown-content hidden flex-col pl-4 pr-4 py-2 space-y-1 bg-gray-50 rounded-lg mt-1 mx-2">
                        <a href="{{ url('visi-misi-objektif') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Visi, Misi & Objektif</a>
                        <a href="{{ url('carta-organisasi') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Carta Organisasi</a>
                        <a href="{{ url('perlembagaan-persatuan') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Perlembagaan Persatuan</a>
                        <a href="{{ url('sejarah') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Sejarah</a>
                    </div>
                </div>

                <!-- Mobile Dropdown: Berita -->
                <div class="border-b border-gray-50 pb-1 pt-1">
                    <button class="mobile-dropdown-btn flex items-center justify-between w-full px-4 py-3.5 text-base font-semibold text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 rounded-lg transition-colors">
                        Berita
                        <svg class="w-5 h-5 transition-transform duration-300 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="mobile-dropdown-content hidden flex-col pl-4 pr-4 py-2 space-y-1 bg-gray-50 rounded-lg mt-1 mx-2">
                        <a href="{{ url('laman-presiden') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Laman Presiden</a>
                        <a href="{{ url('berita-terkini') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Berita Terkini</a>
                        <a href="{{ url('program-aktiviti') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Program/Aktiviti</a>
                        <a href="{{ url('buletin') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-pjpm-600 rounded-md hover:bg-white transition-colors">Buletin</a>
                    </div>
                </div>

                <a href="{{ url('galeri') }}" class="px-4 py-3.5 mt-1 text-base font-semibold text-gray-700 hover:bg-pjpm-50 hover:text-pjpm-600 rounded-lg transition-colors">Galeri</a>
            </nav>
        </div>
        
        <!-- Sidebar Footer/CTA -->
        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <a href="{{ url('hubungi-kami') }}" class="flex items-center justify-center w-full bg-pjpm-600 text-white px-5 py-3.5 rounded-lg hover:bg-pjpm-700 transition-colors font-medium shadow-md">
                Hubungi Kami
            </a>
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow pt-20" id="content">
        @yield('content')
    </main>

    <!-- Footer Section -->
    <footer class="bg-pjpm-900 text-white pt-16 pb-8 border-t-4 border-pjpm-500 relative overflow-hidden">
        
        <!-- Background Pattern (Optional subtle design) -->
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 mb-12">
                
                <!-- About Column -->
                <div class="lg:pr-8">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('storage/asset/Logo-PJPM-White.svg') }}"
                        alt="Logo PJPM"
                        class="w-30 h-30">
                    </div>
                    <p class="text-blue-100 text-sm leading-relaxed mb-6 font-light text-justify">
                        Juruterapi Pergigian adalah personel 'front-line' pergigian yang memainkan peranan penting
                        dalam perkhidmatan kesihatan pergigian kepada kumpulan sasar umur 18 tahun ke bawah.
                    </p>
                </div>

                <!-- Contact Info Column -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-white flex items-center">
                        <span class="border-b-2 border-pjpm-500 pb-1">Pejabat Kami</span>
                    </h4>
                    <ul class="space-y-5 text-sm text-blue-100">
                        <li class="flex items-start group">
                            <div class="bg-pjpm-800 p-2 rounded-lg mr-4 group-hover:bg-pjpm-600 transition-colors">
                                <svg class="w-5 h-5 text-pjpm-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <a href="https://maps.app.goo.gl/Xqaq3N5QyKbyAPHY7" target="_blank" class="hover:text-white transition-colors pt-1 leading-relaxed">
                                Cyberjaya, 63000<br>Cyberjaya, Selangor
                            </a>
                        </li>
                        <li class="flex items-center group">
                            <div class="bg-pjpm-800 p-2 rounded-lg mr-4 group-hover:bg-pjpm-600 transition-colors">
                                <svg class="w-5 h-5 text-pjpm-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <a href="mailto:dentherapistmsia@gmail.com" class="hover:text-white transition-colors">
                                dentherapistmsia@gmail.com
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Pengenalan Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-white flex items-center">
                        <span class="border-b-2 border-pjpm-500 pb-1">Pengenalan</span>
                    </h4>
                    <ul class="space-y-3 text-sm text-blue-100 font-light">
                        <li><a href="{{ url('sejarah') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Sejarah</a></li>
                        <li><a href="{{ url('visi-misi-objektif') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Objektif</a></li>
                        <li><a href="{{ url('perlembagaan-persatuan') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Perlembagaan</a></li>
                        <li><a href="{{ url('carta-organisasi') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Carta Organisasi</a></li>
                    </ul>
                </div>

                <!-- Pautan Pantas Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6 text-white flex items-center">
                        <span class="border-b-2 border-pjpm-500 pb-1">Pautan Pantas</span>
                    </h4>
                    <ul class="space-y-3 text-sm text-blue-100 font-light">
                        <li><a href="{{ url('berita-terkini') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Berita Terkini</a></li>
                        <li><a href="{{ url('program-aktiviti') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Program/Aktiviti</a></li>
                        <li><a href="{{ url('buletin') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Buletin</a></li>
                        <li><a href="{{ url('hubungi-kami') }}" class="flex items-center hover:text-white hover:translate-x-2 transition-transform"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Hubungi Kami</a></li>
                    </ul>
                    <div class="mt-8 pt-6 border-t border-gray-700/50">
                        <h4 class="text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">Pelawat</h4>
                        <div class="flex items-center space-x-2 text-pjpm-400 font-mono bg-gray-800/50 inline-flex px-4 py-2 rounded-lg border border-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <span class="text-xl font-bold tracking-widest">
                                {{ number_format(($totalVisitors ?? 0) + 8000) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer bar -->
            <div class="pt-8 border-t border-pjpm-800 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-blue-200 text-sm text-center md:text-left font-light">
                    &copy; Hak Cipta Terpelihara 2024 &ndash; {{ date('Y') }} Persatuan Juruterapi Pergigian Malaysia
                </div>
                
                <!-- Social Media -->
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-blue-200 mr-2 font-medium">Ikuti Kami di:</span>
                    <a href="https://www.facebook.com/profile.php?id=61556244089184" target="_blank" class="w-10 h-10 rounded-full bg-pjpm-800 flex items-center justify-center hover:bg-pjpm-600 hover:-translate-y-1 transition-all duration-300 shadow-md" aria-label="Facebook">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/dentherapistmsia/" target="_blank" class="w-10 h-10 rounded-full bg-pjpm-800 flex items-center justify-center hover:bg-pink-600 hover:-translate-y-1 transition-all duration-300 shadow-md" aria-label="Instagram">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Vanilla JS Scripts for UI Interaction -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const mobileMenuBtn = document.getElementById('mobile-menu-open');
            const mobileCloseBtn = document.getElementById('mobile-menu-close');
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('mobile-menu-overlay');
            const dropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');

            // Toggle Sidebar Function
            function toggleMenu() {
                const isOpen = !sidebar.classList.contains('translate-x-full');
                
                if (isOpen) {
                    // Close menu
                    sidebar.classList.add('translate-x-full');
                    
                    // Fade out overlay
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                    setTimeout(() => overlay.classList.add('hidden'), 300);
                    
                    document.body.style.overflow = '';
                } else {
                    // Open menu
                    sidebar.classList.remove('translate-x-full');
                    
                    // Fade in overlay
                    overlay.classList.remove('hidden');
                    // Small delay to allow display:block to apply before animating opacity
                    setTimeout(() => {
                        overlay.classList.remove('opacity-0');
                        overlay.classList.add('opacity-100');
                    }, 10);
                    
                    document.body.style.overflow = 'hidden'; // Prevent scrolling under the overlay
                }
            }

            // Event Listeners for menu toggle
            mobileMenuBtn.addEventListener('click', toggleMenu);
            mobileCloseBtn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);

            // Accordion logic for mobile dropdowns
            dropdownBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('svg');
                    
                    if (content.classList.contains('hidden')) {
                        // Close all other dropdowns first (Optional: for accordion style)
                        document.querySelectorAll('.mobile-dropdown-content').forEach(el => {
                            if(el !== content) {
                                el.classList.add('hidden');
                                el.classList.remove('flex');
                            }
                        });
                        document.querySelectorAll('.mobile-dropdown-btn svg').forEach(el => {
                            if(el !== icon) el.classList.remove('rotate-180');
                        });

                        // Open clicked dropdown
                        content.classList.remove('hidden');
                        content.classList.add('flex');
                        icon.classList.add('rotate-180');
                    } else {
                        // Close clicked dropdown
                        content.classList.add('hidden');
                        content.classList.remove('flex');
                        icon.classList.remove('rotate-180');
                    }
                });
            });
            
            // Header shadow on scroll effect
            const header = document.querySelector('header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 10) {
                    header.classList.add('shadow-md');
                    header.classList.remove('shadow-sm');
                } else {
                    header.classList.remove('shadow-md');
                    header.classList.add('shadow-sm');
                }
            });
        });
    </script>
</body>
</html>