<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $listings = Listing::where('user_id', auth()->id())->get();

        return Inertia::render('Listings/Index', [
            'listings' => $listings
        ]);
    }

    public function create()
    {
        return Inertia::render('Listings/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'price' => 'required|numeric',
            'rooms' => 'required|integer',
        ]);

        Listing::create([
            'title' => $request->title,
            'location' => $request->location,
            'price' => $request->price,
            'rooms' => $request->rooms,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('listings.index');
    }
}
