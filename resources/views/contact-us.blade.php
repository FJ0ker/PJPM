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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Hubungi</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Hubungi Kami</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Ada Sebarang Pertanyaan?</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600">
                Sebarang pertanyaan boleh hantarkan ke emel kami di: <br>
                <a href="mailto:dentherapistmsia@gmail.com" class="font-bold text-pjpm-600 hover:text-pjpm-800 transition-colors">dentherapistmsia@gmail.com</a>
            </p>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2">
            <div class="bg-white p-8 md:p-10 rounded-2xl border border-gray-100 shadow-xl shadow-gray-200/50">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Hantar Mesej</h3>
                <p class="text-gray-500 mb-8">Sila isikan borang di bawah untuk sebarang pertanyaan. Kami akan membalas emel anda secepat mungkin.</p>
                
                <form action="mailto:dentherapistmsia@gmail.com" method="GET" enctype="text/plain" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="Nama" required placeholder="Nama Penuh" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 hover:bg-white focus:bg-white">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Emel <span class="text-red-500">*</span></label>
                            <!-- Note: The email field won't automatically populate the 'From' address in a mailto link due to security reasons in modern browsers, but we keep it to structure the body -->
                            <input type="email" id="email" name="Emel_Pengirim" required placeholder="Alamat Emel" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 hover:bg-white focus:bg-white">
                        </div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Perkara <span class="text-red-500">*</span></label>
                        <input type="text" id="subject" name="subject" required placeholder="Perkara mesej anda" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 hover:bg-white focus:bg-white">
                    </div>

                    <div>
                        <label for="body" class="block text-sm font-medium text-gray-700 mb-2">Mesej <span class="text-red-500">*</span></label>
                        <textarea id="body" name="body" rows="6" required placeholder="Tulis mesej anda di sini..." class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors bg-gray-50 hover:bg-white focus:bg-white"></textarea>
                    </div>
                    
                    <!-- Anti-spam hidden field -->
                    <div class="hidden">
                        <label>If you are a human seeing this field, please leave it empty.</label>
                        <input type="text" name="bot_catcher">
                    </div>
                    
                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 text-base font-bold text-white bg-pjpm-600 rounded-xl hover:bg-pjpm-700 transition-all duration-300 shadow-lg shadow-pjpm-600/30 hover:shadow-xl hover:shadow-pjpm-600/40 hover:-translate-y-0.5">
                            <i class="fas fa-paper-plane mr-2"></i> Hantar Mesej
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection