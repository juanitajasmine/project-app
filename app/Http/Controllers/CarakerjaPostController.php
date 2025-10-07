<?php

namespace App\Http\Controllers;

use App\Models\CarakerjaPost;
use App\Models\JelajahiPost;
use App\Models\FaqPost;

use Illuminate\Http\Request;

class CarakerjaPostController extends Controller
{
    public function index()
    {
        $caraKerjaPost=CarakerjaPost::all();
        $jelajahiPost=JelajahiPost::all();
        $faqPost=FaqPost::all();
        return view('index', compact(['caraKerjaPost', 'jelajahiPost', 'faqPost']));
    }

   
}
