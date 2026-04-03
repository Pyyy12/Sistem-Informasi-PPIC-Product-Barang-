<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Tambahkan baris di bawah ini:
use App\Models\ProductionPlan; 

class ProductionController extends Controller
{
    public function index() {
        // Sekarang Laravel tahu ProductionPlan ada di mana
        $plans = ProductionPlan::with('product')->orderBy('plan_date', 'desc')->get();
        return view('ppc.index', compact('plans'));
    }
}