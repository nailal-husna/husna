<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class EkskulController extends Controller
{
   public function index () {
    $data = Ekskul::all();
    return view ('ekstrakurikuler', compact('data'));
   }
}
