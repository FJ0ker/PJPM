<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Buletin;
use App\Models\Gallery;
use App\Models\OrganizationPerson;

class BasicController extends Controller
{
    public function homepage()
    {
        $beritas = Berita::latest()
                    ->limit(3)
                    ->get();

        return view('home', compact('beritas'));
    }

    public function lamanPresiden()
    {
        $president = OrganizationPerson::where('position', 'Presiden')->first();

        return view('news.president-page', compact('president'));
    }

    public function bulletin()
    {
        $buletins = Buletin::orderBy('date_created', 'desc')->get();

        return view('news.bulletin', compact('buletins'));
    }

    public function berita()
    {
        $beritas = Berita::orderBy('created_at', 'desc')->get();

        return view('news.latest-news', compact('beritas'));
    }

    public function detailBerita($id)
    {
        $berita = Berita::findOrFail($id);

        return view('news.berita-detail', compact('berita'));
    }

    public function galleries()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();

        return view('gallery', compact('galleries'));
    }

    public function galleryDetail($id)
    {
        $gallery = \App\Models\Gallery::findOrFail($id);
        return view('gallery-detail', compact('gallery'));
    }
}