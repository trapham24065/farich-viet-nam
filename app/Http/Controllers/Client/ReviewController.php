<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ReviewController extends Controller
{

    public function index()
    {
        return view('client.introduce.review');
    }

}
