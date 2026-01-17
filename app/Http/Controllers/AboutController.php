<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\SettingApp;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about = About::first();
        $meta_title = $about->meta_title ?? 'About Us';
        $meta_description = $about->meta_description ?? 'Learn more about us.';
        $meta_keywords = $about->meta_keywords ?? 'about, company, info';

        $kepalaDivisi = [];

        if ($about && $about->kepala_divisi) {
            $kepalaDivisi = is_string($about->kepala_divisi)
                ? json_decode($about->kepala_divisi, true)
                : $about->kepala_divisi;
        }

        return view('components.web.about', compact('about', 'kepalaDivisi','meta_title','meta_description','meta_keywords'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
