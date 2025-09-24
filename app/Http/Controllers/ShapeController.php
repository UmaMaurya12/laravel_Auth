<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Circle;
use App\Models\Rectangle;

class ShapeController extends Controller {
    public function index() {
        $shapes = [
            new Circle(5),
            new Rectangle(4, 6)
        ];

        return view('shapes', ['shapes' => $shapes]);
    }
}