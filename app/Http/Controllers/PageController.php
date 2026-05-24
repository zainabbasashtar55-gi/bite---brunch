<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() { return view('pages.home'); }
    public function about() { return view('pages.about'); }
    public function menu() { return view('pages.menu'); }
    public function chefs() { return view('pages.chefs'); }
    public function contact() { return view('pages.contact'); }
    public function book() { return view('pages.book'); }
    public function events() { return view('pages.events'); }
    public function booktable() { return view('booktable'); }
   
}
