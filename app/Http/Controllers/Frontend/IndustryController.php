<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class IndustryController extends Controller
{
    // public function index(string $slug)
    // {
    //     $categories = json_decode(
    //         File::get(resource_path('data/categories.json')),
    //         true
    //     );

    //     $courses = json_decode(
    //         File::get(resource_path('data/courses.json')),
    //         true
    //     );

    //     // Find category
    //     $industry = collect($categories)
    //         ->firstWhere('slug', $slug);

    //     abort_if(!$industry, 404);

    //     // Get courses for this category
    //     $categoryCourses = collect($courses)
    //         ->where('category_slug', $slug)
    //         ->values()
    //         ->all();

    //     $courseLevels = [
    //         'All',
    //         'Certificate II',
    //         'Certificate III',
    //         'Certificate IV',
    //         'Diploma',
    //         'Advance Diploma',
    //         'Graduate Diploma',
    //     ];

    //     // return $categoryCourses;

    //     return view('frontend.pages.industry.index', [
    //         'industry' => $industry,
    //         'courses' => $categoryCourses,
    //         'courseLevels' => $courseLevels,
    //     ]);
    // }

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

    public function show(string $slug)
    {
        $courses = json_decode(
            File::get(resource_path('data/courses.json')),
            true
        );

        $categories = json_decode(
            File::get(resource_path('data/categories.json')),
            true
        );

        // Find course by slug
        $course = collect($courses)
            ->firstWhere('slug', $slug);

        abort_if(!$course, 404);

        // Find category
        $category = collect($categories)
            ->firstWhere('slug', $course['category_slug']);

        abort_if(!$category, 404);

        // return $course;

        return view('frontend.pages.industry.show', [
            'course' => $course,
            'category' => $category,
        ]);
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
