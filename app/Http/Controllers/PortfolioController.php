<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolio = app(PortfolioService::class)->get();

        return view('home', compact('portfolio'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thanks for reaching out! I will get back to you shortly.');
    }
}
