<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Afficher les paramètres date et num
     */
    public function show($date, $num)
    {
        return view('order.show', [
            'date' => $date,
            'num'  => $num,
        ]);
    }
}