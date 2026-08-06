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

        <div class="bg-gray-50 p-8 md:p-10 rounded-3xl border border-gray-100 shadow-sm">
            <form action="#" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" required placeholder="Nama Penuh" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Emel <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="Alamat Emel" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors">
                    </div>
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Mesej <span class="text-red-500">*</span></label>
                    <textarea id="message" name="message" rows="5" required placeholder="Tulis mesej anda di sini..." class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pjpm-500 focus:border-pjpm-500 transition-colors"></textarea>
                </div>
                
                <!-- Anti-spam hidden field -->
                <div class="hidden">
                    <label>If you are a human seeing this field, please leave it empty.</label>
                    <input type="text" name="bot_catcher">
                </div>
                
                <div class="text-center pt-4">
                    <button type="submit" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-bold text-white bg-pjpm-600 rounded-full hover:bg-pjpm-700 transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                        Hantar Mesej
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection