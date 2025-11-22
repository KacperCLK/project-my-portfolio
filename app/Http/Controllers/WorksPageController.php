<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;

class WorksPageController extends Controller
{
    public function index(){
        $works = Work::all();
        return view('pages.works-index', compact( 'works'));
    }
}
