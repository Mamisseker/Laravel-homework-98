<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function filter()
    {
        $books = DB::table('books')
            ->where('author_id', 5)
            ->where('published_year', '>', 2020)
            ->where('rating', '>', 4.5)
            ->get();

        return response()->json($books);
    }

    public function averagePrice()
    {
        $averages = DB::table('books')
            ->select('author_id', DB::raw('AVG(price) as avg_price'))
            ->groupBy('author_id')
            ->orderBy('avg_price', 'desc')
            ->get();

        return response()->json($averages);
    }
}
