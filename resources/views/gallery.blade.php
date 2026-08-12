@extends('layouts.app')

@section('title', 'Galeri - PJPM')

@section('content')
<div class="bg-pjpm-900 py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Media</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Galeri Keahlian</h1>
    </div>
</div>

<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Aktiviti & Program</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600">
                Kompilasi gambar dan memori sepanjang aktiviti dan program yang dianjurkan oleh PJPM.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            
            {{-- 
                NOTE: Dummy data retained for preview. 
                Added 'link' property to demonstrate opening in a new tab.
            --}}
            @php
                $galleries = $galleries ?? collect([
                    (object)[
                        'id' => 1,
                        'title' => 'Persidangan Juruterapi Pergigian Ke-7',
                        'date' => '2026-02-15',
                        'link' => 'https://dentherapistmsia.com',
                        'images' => ['https://ui-avatars.com/api/?name=1&background=random', 'https://ui-avatars.com/api/?name=2&background=random', 'https://ui-avatars.com/api/?name=3&background=random', 'https://ui-avatars.com/api/?name=4']
                    ],
                    (object)[
                        'id' => 2,
                        'title' => 'Webinar Ramadhan 2026 Bersama Ahli',
                        'date' => '2026-02-02',
                        'link' => null, // No link provided for this item
                        'images' => ['https://ui-avatars.com/api/?name=A&background=random', 'https://ui-avatars.com/api/?name=B&background=random', 'https://ui-avatars.com/api/?name=C&background=random']
                    ],
                    (object)[
                        'id' => 3,
                        'title' => 'Lawatan Sambil Belajar ke Klinik Kesihatan Cyberjaya',
                        'date' => '2026-01-20',
                        'link' => 'https://google.com',
                        'images' => ['https://ui-avatars.com/api/?name=X&background=random', 'https://ui-avatars.com/api/?name=Y&background=random']
                    ]
                ]);
            @endphp

            @forelse($galleries as $gallery)
                
                {{-- Change wrapper from div to 'a' tag to make it clickable --}}
                <a href="{{ !empty($gallery->link) ? $gallery->link : '#' }}" 
                   {{ !empty($gallery->link) ? 'target="_blank" rel="noopener noreferrer"' : '' }} 
                   class="group cursor-pointer flex flex-col h-full bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-gray-100 {{ empty($gallery->link) ? 'cursor-default' : '' }}">
                    
                    <!-- Facebook-style Image Grid (Same Thumbnail Space) -->
                    <div class="relative w-full aspect-[4/3] flex gap-1 bg-gray-100 overflow-hidden">
                        @php
                            $images = [];
                            $galleryId = $gallery->id ?? null;
                            
                            if ($galleryId) {
                                // Scan the storage/app/public/gallery/{id} directory
                                $disk = \Illuminate\Support\Facades\Storage::disk('public');
                                $directory = 'gallery/' . $galleryId;
                                
                                if ($disk->exists($directory)) {
                                    $files = $disk->files($directory);
                                    
                                    // Filter to only include image files
                                    $files = array_filter($files, function($file) {
                                        return preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file);
                                    });

                                    foreach ($files as $file) {
                                        $images[] = asset('storage/' . $file);
                                    }
                                }
                            }

                            // Fallback to dummy images if the local folder is empty
                            if (empty($images) && isset($gallery->images)) {
                                $images = is_array($gallery->images) ? $gallery->images : (json_decode($gallery->images, true) ?? []);
                            }

                            $imageCount = count($images);
                        @endphp

                        @if($imageCount == 1)
                            <!-- 1 Image Layout -->
                            <img src="{{ $images[0] }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        @elseif($imageCount == 2)
                            <!-- 2 Images Layout -->
                            <div class="w-1/2 h-full overflow-hidden">
                                <img src="{{ $images[0] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="w-1/2 h-full overflow-hidden">
                                <img src="{{ $images[1] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        
                        @elseif($imageCount >= 3)
                            <!-- 3+ Images Layout (Facebook Style) -->
                            <div class="w-[65%] h-full overflow-hidden">
                                <img src="{{ $images[0] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="w-[35%] h-full flex flex-col gap-1">
                                <div class="w-full h-1/2 overflow-hidden">
                                    <img src="{{ $images[1] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <div class="w-full h-1/2 relative overflow-hidden">
                                    <img src="{{ $images[2] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    
                                    <!-- Overlay for extra images -->
                                    @if($imageCount > 3)
                                        <div class="absolute inset-0 bg-black/60 flex items-center justify-center hover:bg-black/70 transition-colors">
                                            <span class="text-white font-bold text-xl">+{{ $imageCount - 3 }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Fallback if no images -->
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>

                    <!-- Text Details -->
                    <div class="p-5 flex flex-col flex-grow">
                        <p class="text-xs font-semibold text-pjpm-500 mb-2 uppercase tracking-wider">
                            {{ \Carbon\Carbon::parse($gallery->date ?? $gallery->created_at)->translatedFormat('d F Y') }}
                        </p>
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-pjpm-600 transition-colors line-clamp-2 leading-tight">
                            {{ $gallery->title }}
                        </h3>
                        
                        {{-- Show Link Indicator (Optional visual cue) --}}
                        @if(!empty($gallery->link))
                            <div class="mt-4 flex items-center text-sm font-medium text-pjpm-500 mt-auto pt-2">
                                <span>Gallery Penuh</span>
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </div>
                        @endif
                    </div>
                    
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-gray-500">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <p class="text-lg">Tiada galeri setakat ini.</p>
                </div>
            @endforelse

        </div>

    </div>
</div>
@endsection