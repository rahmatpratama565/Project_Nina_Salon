<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle($id)
    {
        $fav = Favorite::where('user_id', Auth::id())
            ->where('service_id', $id)
            ->first();

        if ($fav) {
            $fav->delete();
        } else {
            Favorite::create([
                'user_id' => Auth::id(),
                'service_id' => $id
            ]);
        }

        return back();
    }
}