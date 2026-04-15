<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request, Chirp $chirp)
    {
        $request->user()->likes()->syncWithoutDetaching([$chirp->id]);

        return back();
    }

    public function destroy(Request $request, Chirp $chirp)
    {
        $request->user()->likes()->detach($chirp->id);

        return back();
    }
}
