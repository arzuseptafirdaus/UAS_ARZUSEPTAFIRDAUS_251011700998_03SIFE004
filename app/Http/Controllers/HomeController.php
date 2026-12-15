<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('level_pedas')->get();
        return view('web.app.home-app', compact('menus'));
    }

    public function katalog()
    {
        $menus = Menu::orderBy('level_pedas')->get();
        return view('web.app.katalog-app', compact('menus'));
    }
}