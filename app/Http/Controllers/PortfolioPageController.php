<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortfolioPageController extends Controller
{
    public function index(){
        $skills = Skill::all();
        $offers = Offer::all();

        return view('pages.portfolio-index', compact('skills', 'offers'));
    }
}
