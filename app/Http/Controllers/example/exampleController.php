<?php

namespace App\Http\Controllers\example;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class exampleController extends Controller
{
    public function index()
    {

        $dataExample = [
            (object) [
                'name' => 'example',
                'description' => 'hello from example',
                'date' => date('Y-m-d')
            ],
            (object)[
                'name' => 'example',
                'description' => 'hello from example',
                'date' => date('Y-m-d')
            ],
            (object)[
                'name' => 'example',
                'description' => 'hello from example',
                'date' => date('Y-m-d')
            ],
            (object)[
                'name' => 'example',
                'description' => 'hello from example',
                'date' => date('Y-m-d')
            ]
        ];

        return view('content.example.example-page', compact('dataExample'));
    }
}
