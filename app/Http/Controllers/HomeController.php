<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // Jika user adalah admin, redirect ke halaman admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.books.index');
        }

        // Query dasar
        $query = \App\Models\Book::query();

        // Pencarian
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        // Filter tahun
        if ($request->tahun) {
            $query->where('tahun_terbit', $request->tahun);
        }

        // Ambil data dengan pagination
        $books = $query->latest()->paginate(8)->withQueryString();
        return view('home', compact('books'));
    }
}
