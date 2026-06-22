<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortofolioController extends Controller
{
    public function index()
    {
        $projects = DB::table('projects')->orderBy('sort_order')->get();

        $categories = $projects->pluck('category')->unique()->values();

        return view('home', compact('projects', 'categories'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|max:200',
            'message' => 'required|min:10',
        ]);

        DB::table('messages')->insert([
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Pesan berhasil terkirim! Aku akan segera merespons.');
    }
}
