<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $activeCategory = $request->get('category', 'all');
        $menuItems      = MenuItem::available()->orderBy('sort_order')->get();
        return view('menu', compact('menuItems', 'activeCategory'));
    }
}
