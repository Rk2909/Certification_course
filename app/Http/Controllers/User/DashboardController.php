<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CoursesModel;
use App\Models\TopicsModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = CoursesModel::get();
        return view('user.index', compact('courses'));
    }
    public function htmlPage()
    {
        return view('user.courses.html');
    }
    public function cssPage()
    {
        return view('user.courses.css');
    }
    public function javascriptPage()
    {
        return view('user.courses.javascript');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($course_slug)
    {
        // $course = CoursesModel::where('slug',$course_slug)->firstOrFail();
        // $topics = $course->topics;
        // $subtopics = $topics->subTopics;
        // return view('user.detailed_topics.index',compact('course','topics','subtopics'));
        $course = CoursesModel::where('slug', $course_slug)
            ->with(['topics.subTopics'])
            ->firstOrFail();

        $topics = $course->topics->map(function ($topic) {
            return [
                'id' => $topic->id,
                'title' => $topic->title,
                'content' => $topic->content,
                'subTopics' => $topic->subTopics->map(function ($sub) {
                    return [
                        'id' => $sub->id,
                        'title' => $sub->title,
                        'content' => $sub->content,
                    ];
                }),
            ];
        });

        return view('user.detailed_topics.index', compact('course', 'topics'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
