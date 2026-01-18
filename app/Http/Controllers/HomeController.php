<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function index()
    {
        // جلب 3 مواقع الأعلى مشاهدة ثم خلطها shuffle
        $places = Place::orderBy('view_count', 'desc')
                        ->take(3)
                        ->get()
                        ->shuffle();

        // جلب كل المواقع ثم خلطها shuffle
        $allPlaces = Place::all()->shuffle();

        return view('welcome', compact('places','allPlaces'));
    }
}
