<?php

namespace App\Http\Controllers;

use App\Support\SampleContentData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('fasilitas.index', [
            'facilities' => SampleContentData::facilities(),
        ]);
    }
}
