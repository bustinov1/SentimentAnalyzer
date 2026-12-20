<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;


class StatisticsController extends Controller
{
    public function index()
    {
        $total = Review::count();

        $positive = Review::where('sentiment', 'Позитивний')->count();

        $negative = Review::where('sentiment', 'Негативний')->count();

        $neutral = Review::where('sentiment', 'Нейтральний')->count();

        return view('statistics', compact(
            'total',
            'positive',
            'negative',
            'neutral'
        ));
    }
}
