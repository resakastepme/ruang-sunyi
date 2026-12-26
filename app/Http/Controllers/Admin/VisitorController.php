<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;

class VisitorController extends Controller
{
    /**
     * Tampilkan log kunjungan halaman depan (terbaru dulu).
     */
    public function index()
    {
        $visitors = Visitor::latest('id')->paginate(25);

        return view('admin.visitors', compact('visitors'));
    }
}
