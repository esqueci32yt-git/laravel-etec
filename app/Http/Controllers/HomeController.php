<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCourses = Course::limit(3)->get();
        $latestNews = News::orderBy('published_at', 'desc')->limit(3)->get();

        return view('home', [
            'featuredCourses' => $featuredCourses,
            'latestNews' => $latestNews,
        ]);
    }
}
