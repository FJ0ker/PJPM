@extends('layouts.app')

@section('title', 'Program & Aktiviti - PJPM')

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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Program & Aktiviti</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Program & Aktiviti PJPM</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 leading-relaxed">
                Ketahui pelbagai program, latihan, dan aktiviti yang dianjurkan oleh Persatuan Juruterapi Pergigian Malaysia untuk memperkasakan ahli.
            </p>
        </div>

        @php
            $directory = storage_path('app/public/program');
            $images = [];
            
            if (\Illuminate\Support\Facades\File::exists($directory)) {
                $files = \Illuminate\Support\Facades\File::files($directory);
                // Sort files alphabetically by filename so they appear in order
                usort($files, function ($a, $b) {
                    return strnatcasecmp($a->getFilename(), $b->getFilename());
                });
                
                foreach ($files as $file) {
                    if (in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $images[] = 'storage/program/' . $file->getFilename();
                    }
                }
            }
        @endphp

        @if(count($images) > 0)
            <!-- Image Gallery Section -->
            <div class="relative w-full mt-12 bg-gray-50/50 py-10 px-4 md:px-8 rounded-3xl border border-gray-100">
                
                <!-- Vertical Stack Layout -->
                <div class="flex flex-col items-center gap-10 max-w-4xl mx-auto">
                    @foreach($images as $index => $image)
                        <!-- Individual Document -->
                        <figure class="w-full bg-white rounded-xl border border-gray-200 shadow-md p-2 sm:p-4">
                            <img src="{{ asset($image) }}" alt="Program dan Aktiviti {{ $index + 1 }}" class="w-full h-auto rounded-lg">
                        </figure>
                    @endforeach
                </div>
                
            </div>
            
        @else
            <!-- Placeholder for when there are no specific programs -->
            <div class="mt-12 bg-gray-50 rounded-2xl border border-gray-100 p-12 text-center max-w-3xl mx-auto shadow-sm">
                <div class="w-20 h-20 bg-white shadow-sm rounded-full flex items-center justify-center mx-auto mb-6 text-pjpm-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tiada program baharu pada masa ini</h3>
                <p class="text-gray-500">Sila semak semula halaman ini kelak untuk kemaskini mengenai aktiviti akan datang.</p>
            </div>
        @endif

    </div>
</div>

@endsection