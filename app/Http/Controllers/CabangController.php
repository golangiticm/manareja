<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\CabangPage;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cabang = CabangPage::first();
        $meta_title = $cabang->meta_title ?? 'cabang Us';
        $meta_description = $cabang->meta_description ?? 'Learn more cabang us.';
        $meta_keywords = $cabang->meta_keywords ?? 'cabang, company, info';
        $cabangs = Cabang::all();
        return view('components.web.cabang', compact('cabangs','meta_title','meta_description','meta_keywords'));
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
