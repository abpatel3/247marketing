<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function show(string $slug): View
    {
        $caseStudy = CaseStudy::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = CaseStudy::active()
            ->where('id', '!=', $caseStudy->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('case-studies.show', compact('caseStudy', 'related'));
    }
}
