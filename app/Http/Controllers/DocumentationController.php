<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    /**
     * Menampilkan halaman dokumentasi
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('documentation.index');
    }
}