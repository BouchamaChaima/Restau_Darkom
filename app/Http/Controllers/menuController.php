<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repa;
use Illuminate\Support\Facades\DB;

class menuController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('pages.menu');
    }
}
