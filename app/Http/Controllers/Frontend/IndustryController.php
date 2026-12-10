<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class IndustryController extends Controller
{

    public function index(string $slug)
    {
        // Load industries
        $industries = json_decode(
            File::get(resource_path('data/industries.json')),
            true
        );

        // Load qualifications
        $allQualifications = json_decode(
            File::get(resource_path('data/qualifications.json')),
            true
        );

        // Find selected industry by slug
        $industry = collect($industries)->firstWhere('slug', $slug);

        abort_if(!$industry, 404);

        // Get qualifications belonging to this industry
        $qualifications = collect($allQualifications)
            ->where('industry', $slug)
            ->values();

        // Get available qualifications levels
        $courseLevels = $qualifications
            ->pluck('level')
            ->filter()
            ->unique()
            ->values();

        // return $industry;

        return view('frontend.pages.industry.index', [
            'industry' => $industry,
            'courses' => $qualifications,
            'courseLevels' => $courseLevels,
        ]);
    }

    public function qualifications(){

     $qualifications = json_decode(
            File::get(resource_path('data/qualifications.json')),
            true
        );

        return view('frontend.pages.industry.qualifications', ['courses' => $qualifications]);

    }

    public function show(string $slug)
    {
        $qualifications = json_decode(
            File::get(resource_path('data/qualifications.json')),
            true
        );

        $qualification = collect($qualifications)->firstWhere('slug', $slug);

        abort_if(!$qualification, 404);

        // return $qualification;
        return view('frontend.pages.industry.show', ['course' => $qualification]);
    }

    // public function industryEnrollment()
    // {
    //     return view('frontend.pages.industry.enrollment');
    // }

    //     public function courseEnrollment()
    // {
    //     return view('frontend.pages.industry.enrollment');
    // }
}
