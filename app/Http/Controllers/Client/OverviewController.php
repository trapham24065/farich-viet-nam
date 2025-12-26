<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;

class OverviewController extends Controller
{

    public function index()
    {
        $about = AboutPage::first() ?? new AboutPage();

        return view('client.introduce.overview', compact('about'));
    }

}
