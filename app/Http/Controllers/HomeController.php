<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        $favorites = MenuItem::available()->featured()->orderBy('sort_order')->limit(4)->get();

        // Fill up to 4 if featured < 4
        if ($favorites->count() < 4) {
            $ids   = $favorites->pluck('id');
            $extra = MenuItem::available()
                ->whereNotIn('id', $ids)
                ->orderBy('rating', 'desc')
                ->limit(4 - $favorites->count())
                ->get();
            $favorites = $favorites->concat($extra);
        }

        return view('home', compact('favorites'));
    }
}
