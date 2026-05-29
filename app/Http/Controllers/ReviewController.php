<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /* =========================================================
       STORE
    ========================================================= */

    public function store(Request $request)
    {
        Review::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success','Review berhasil ditambahkan');
    }

    /* =========================================================
       UPDATE
    ========================================================= */

    public function update(Request $request, Review $review)
    {
        /* hanya pemilik review */

        if($review->user_id != Auth::id()){

            abort(403);
        }

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success','Review berhasil diupdate');
    }

    /* =========================================================
       DELETE
    ========================================================= */

    public function destroy(Review $review)
    {
        /* hanya pemilik review */

        if($review->user_id != Auth::id()){

            abort(403);
        }

        $review->delete();

        return back()->with('success','Review berhasil dihapus');
    }
}