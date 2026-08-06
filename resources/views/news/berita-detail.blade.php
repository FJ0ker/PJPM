@extends('layouts.app')

@section('title', $berita->title . ' - PJPM')

@section('content')
<div class="bg-pjpm-900 py-12 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/3 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex text-sm text-pjpm-200 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ url('/') }}" class="hover:text-white transition-colors">Laman Utama</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <a href="{{ url('berita-terkini') }}" class="hover:text-white transition-colors">Berita Terkini</a>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight leading-tight mb-4">
            {{ $berita->title }}
        </h1>
        <div class="flex items-center text-pjpm-100 text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            {{ $berita->created_at->format('d F Y') }}
        </div>
    </div>
</div>

<div class="py-16 bg-gray-50 min-h-[50vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <article class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            
            @php
                $directory = storage_path('app/public/berita/' . $berita->id);
                $images = [];
                if (File::exists($directory)) {
                    $files = File::files($directory);
                    // Sort files alphabetically by filename
                    usort($files, function ($a, $b) {
                        return strnatcasecmp($a->getFilename(), $b->getFilename());
                    });
                    
                    foreach ($files as $file) {
                        if (in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            $images[] = 'storage/berita/' . $berita->id . '/' . $file->getFilename();
                        }
                    }
                }
            @endphp

            @if(count($images) > 0)
                <div class="p-6 md:p-10 pb-4 bg-gray-50/50">
                    <div class="flex flex-col gap-8 max-w-4xl mx-auto">
                        @foreach($images as $index => $image)
                            <!-- Document Wrapper -->
                            <figure class="relative bg-white rounded-xl border border-gray-200 shadow-md p-2 sm:p-3 overflow-hidden">
                                <img src="{{ asset($image) }}" alt="Dokumen {{ $index + 1 }} - {{ $berita->title }}" class="w-full h-auto rounded-lg">
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Content Section -->
            <div class="p-8 md:p-12">
                <div class="prose prose-lg prose-pjpm max-w-none text-gray-700 leading-relaxed">
                    {!! $berita->description !!}
                </div>
            </div>

            <!-- Share / Footer Actions -->
            <div class="bg-gray-50 p-6 md:px-12 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ url('berita-terkini') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-pjpm-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Berita Terkini
                </a>
            </div>

        </article>

    </div>
</div>

<style>
    .prose-pjpm a {
        color: #1e40af; /* pjpm-800 */
        text-decoration: underline;
    }
    .prose-pjpm a:hover {
        color: #1e3a8a; /* pjpm-900 */
    }
    .prose-pjpm h2, .prose-pjpm h3 {
        color: #111827; /* gray-900 */
        font-weight: 700;
        margin-top: 2em;
        margin-bottom: 1em;
    }
    .prose-pjpm b, .prose-pjpm strong {
        color: #1f2937;
        font-weight: 600;
    }
    .prose-pjpm ul, .prose-pjpm ol {
        margin-top: 1em;
        margin-bottom: 1em;
        padding-left: 1.5em;
    }
    .prose-pjpm li {
        margin-bottom: 0.5em;
    }
</style>
@endsection