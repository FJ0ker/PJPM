@extends('layouts.app')

@section('title', 'Hubungi Kami - PJPM')

@section('content')
<!-- Page Header -->
<div class="bg-pjpm-900 py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Berhubung</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Hubungi Kami</h1>
    </div>
</div>

<!-- Breadcrumbs -->
<div class="bg-gray-100 border-b border-gray-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm font-medium text-gray-500" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ url('/') }}" class="hover:text-pjpm-600 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        Laman Utama
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Hubungi Kami</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 lg:py-24 bg-white relative">
    
    <!-- Decorative background element -->
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-pjpm-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-72 h-72 bg-blue-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden flex flex-col lg:flex-row">
            
            <!-- Left Side: Contact Form -->
            <div class="lg:w-3/5 p-8 md:p-12 lg:p-16">
                <div class="mb-10">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Hantar Pertanyaan</h2>
                    <p class="text-gray-600">Sebarang pertanyaan boleh hantarkan kepada kami melalui borang di bawah atau terus ke emel rasmi kami.</p>
                </div>
                
                <form action="#" method="POST" class="space-y-6">
                    <!-- CSRF Token would go here in Laravel -->
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Nama penuh anda">
                        </div>
                        
                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Alamat emel anda">
                        </div>
                    </div>

                    <!-- Message Field -->
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" id="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 focus:bg-white resize-none" placeholder="Tuliskan mesej atau pertanyaan anda di sini..."></textarea>
                    </div>

                    <!-- Honeypot field (as seen in source text) -->
                    <div class="hidden">
                        <label>If you are a human seeing this field, please leave it empty.</label>
                        <input type="text" name="bot_check" value="">
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-pjpm-600 hover:bg-pjpm-700 text-white font-bold rounded-xl transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center group">
                            Submit
                            <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Side: Contact Info -->
            <div class="lg:w-2/5 bg-gray-50 p-8 md:p-12 lg:p-16 border-t lg:border-t-0 lg:border-l border-gray-100 flex flex-col justify-center">
                
                <h3 class="text-2xl font-bold text-gray-900 mb-8 border-b-2 border-pjpm-200 pb-4 inline-block">Maklumat Hubungan</h3>
                
                <div class="space-y-8">
                    
                    <!-- Office -->
                    <div class="flex items-start group">
                        <div class="flex-shrink-0 w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center text-pjpm-600 group-hover:bg-pjpm-600 group-hover:text-white transition-colors duration-300 mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="ml-5">
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Pejabat</h4>
                            <a href="https://maps.app.goo.gl/Xqaq3N5QyKbyAPHY7" target="_blank" class="text-gray-600 hover:text-pjpm-600 transition-colors leading-relaxed">
                                Cyberjaya, 63000<br>
                                Cyberjaya, Selangor
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start group">
                        <div class="flex-shrink-0 w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center text-pjpm-600 group-hover:bg-pjpm-600 group-hover:text-white transition-colors duration-300 mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="ml-5">
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Emel Rasmi</h4>
                            <a href="mailto:dentherapistmsia@gmail.com" class="text-gray-600 hover:text-pjpm-600 transition-colors font-medium break-all">
                                dentherapistmsia@gmail.com
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Social Links Box -->
                <div class="mt-12 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wider">Ikuti Kami</p>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/profile.php?id=61556244089184" target="_blank" class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300" aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/dentherapistmsia/" target="_blank" class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center text-pink-600 hover:bg-pink-600 hover:text-white transition-all duration-300" aria-label="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</div>
@endsection