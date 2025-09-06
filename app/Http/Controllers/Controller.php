<?php

namespace App\Http\Controllers;

abstract class Controller
{
   protected $fillable = [
        'modelo',
        'marca',
        'ano',
        'potencia'
    ];
}
