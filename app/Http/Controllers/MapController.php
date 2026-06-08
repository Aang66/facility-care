<?php

namespace App\Http\Controllers;

class MapController extends Controller
{
    /**
     * Display the school map page.
     */
    public function index()
    {
        return view('map.index');
    }
}
