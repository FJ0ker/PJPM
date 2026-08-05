@extends('layouts.app')

@section('title', 'Laman Presiden - PJPM')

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
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Laman Presiden</h1>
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
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2">Berita</span>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Laman Presiden</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden">
            <div class="flex flex-col md:flex-row">
                
                <!-- Left Column: Photo & Name -->
                <div class="md:w-1/3 bg-gray-50 p-8 md:p-12 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-gray-100">
                    <div class="relative w-48 h-48 mb-6 group">
                        <div class="absolute inset-0 bg-pjpm-200 rounded-full transform group-hover:scale-105 transition-transform duration-300"></div>
                        <img src="https://placehold.co/400x400/2563eb/ffffff?text=Fatimah+Rahman" alt="Fatimah Rahman - Presiden PJPM" class="relative z-10 w-48 h-48 object-cover rounded-full border-4 border-white shadow-lg">
                    </div>
                    
                    <div class="text-center">
                        <h2 class="text-2xl font-bold text-gray-900 mb-1">Fatimah Rahman</h2>
                        <p class="text-pjpm-600 font-semibold mb-6">Presiden<br><span class="text-sm text-gray-500 font-normal">Persatuan Juruterapi Pergigian Malaysia</span></p>
                        
                        <div class="inline-block bg-white border border-gray-200 rounded-lg px-4 py-3 shadow-sm">
                            <p class="text-pjpm-800 font-bold italic">"One Team – One Voice"</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Message Content -->
                <div class="md:w-2/3 p-8 md:p-12">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 border-b-2 border-pjpm-100 pb-4 inline-block">Mesej Presiden</h3>
                    
                    <div class="prose prose-lg text-gray-700 max-w-none space-y-6 leading-relaxed">
                        <p class="font-medium text-xl text-gray-900">
                            Selamat datang ke Laman web rasmi Persatuan Juruterapi Pergigian Malaysia.
                        </p>
                        
                        <p>
                            Alhamdulillah, PJPM mengorak langkah setapak lagi dengan laman web rasmi baharu dan ini adalah sebahagian daripada evolusi berterusan PJPM. Adalah diharapkan melalui laman web ini, dapat menawarkan platform yang lebih mantap dan mampu menjadi wadah aspirasi dalam perkongsian ilmu dan maklumat yang bermanfaat agar selari dengan objektif penubuhan PJPM.
                        </p>
                        
                        <p>
                            Fokus penubuhan PJPM adalah sebagai penggerak, mengerat dan mengukuhkan hubungan muhibah sesama ahli melalui kerjasama dan persefahaman disamping menjaga kebajikan, serta kesejahteraan ahli. Selain itu melalui Persatuan ini adalah diharap dapat memperkasa dan memartabatkan profesionalisme ahli dalam bidang kesihatan pergigian.
                        </p>
                        
                        <p>
                            Selaku Presiden PJPM, saya bersyukur diberi kepercayaan untuk menerajui persatuan ini dengan dibantu oleh barisan jawatankuasa yang proaktif dan komited dalam merancang dan melaksanakan program yang mampan dan berimpak positif yang menjadi pemangkin untuk memperkasakan ahli. Saya juga menyeru kepada semua agar bersama-sama berganding bahu bekerjasama dan menyumbang tenaga, idea serta kepakaran masing-masing untuk manfaat semua. Sesungguhnya kita semua memerlukan semangat yang jitu dan usaha yang gigih tanpa jemu dari segenap sudut kearah transformasi diri yang lebih positif.
                        </p>
                        
                        <p>
                            Akhir kata, saya ingin merakamkan setinggi-tinggi penghargaan kepada semua ahli jawatankuasa atas penglibatan dan usaha gigih yang telah dicurahkan. Tidak ketinggalan ucapan terima kasih kepada semua mantan Presiden terdahulu yang telah membina landasan yang kukuh buat kami, Semoga kita terus bergerak maju kehadapan dalam mencapai misi dan visi PJPM. Harapan saya, semoga PJPM ini akan terus kekal relevan dengan keperluan semasa dan masa hadapan.
                        </p>
                        
                        <div class="pt-6 mt-8 border-t border-gray-100">
                            <p class="font-bold text-gray-900 mb-1">Salam aspirasi,</p>
                            <img src="https://placehold.co/150x60/ffffff/a8a29e?text=Tandatangan" alt="Tandatangan Fatimah Rahman" class="my-3 opacity-80">
                            <p class="font-bold text-pjpm-900 text-lg">Fatimah Rahman</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection