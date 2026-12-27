<?php

namespace App\Http\Controllers;

use App\Support\SampleContentData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('profil.index', [
            'profile' => SampleContentData::profile(),
        ]);
    }
}
