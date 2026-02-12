<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Artist;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $artists=Artist::orderBy('created_at','desc')->paginate(15);
        return view('dashboard',['artists'=>$artists]);
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('artist.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'genre'=>'required|string|max:255',
            'bio'=>'required|string',
            'profile_image'=>'required|image|mimes:jpeg,png,jpg,gif,svg'

        ]);
        if( $request->hasFile('profile_image')){
            $image=Storage::disk('public')->put('/artist_images',$request->file('profile_image'));
            $validated['image_url']=$image;
        }
        Artist::create($validated);
        return redirect()->route('dashboard')->with('success','Artist created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $artist=Artist::findOrFail($id);
        return view('artist.view',['artist'=>$artist]);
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
    public function delete(Artist $artist)
    {
        $artist->delete();
        return redirect()->route('dashboard')->with('success','Artist has successfully removed!');
    }
}
