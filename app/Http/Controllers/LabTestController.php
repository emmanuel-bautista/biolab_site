<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use Illuminate\View\View;

class LabTestController extends Controller
{
    public function show(string $slug): View
    {
        $labTest = LabTest::where('slug', $slug)->first();

        if (! $labTest) {
            abort(404);
        }

        return view('lab_test.show', compact('labTest'));
    }
}
