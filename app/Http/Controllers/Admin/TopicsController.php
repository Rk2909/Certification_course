<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoursesModel;
use App\Models\TopicsModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TopicsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topics = TopicsModel::get();
        return view('admin.topic.index', compact('topics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = CoursesModel::get();
        return view('admin.topic.create', compact('courses'));
    }


    public function store(Request $request)
    {
        $topic = TopicsModel::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'course_id' => $request->course_id,
        ]);

        if ($request->sub_topics) {
            foreach ($request->sub_topics as $sub) {
                $topic->subTopics()->create([
                    'title' => $sub['title'],
                    'content' => $sub['content']
                ]);
            }
        }

        return redirect()->route('topics.index')->with('success', 'Topic Created Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required|string',
    //         'content' => 'nullable',
    //         'course_id'=> 'required|exists:course,id'
    //     ]);
    //     TopicsModel::create([
    //         'title' => $request->title,
    //         'content' => $request->content,
    //         'course_id'=> $request->course_id,
    //         'slug' =>  Str::slug($request->title),
    //     ]);
    //     return redirect()->route('topics.index')->with('success','data inserted successfully');

    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $topic = TopicsModel::findOrFail($id);
        return view('admin.topic.edit',compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topic = TopicsModel::findOrFail($id);
        $topic->title = $request->input('title');
        $topic->content = $request->input('content');
        $topic->slug = Str::slug($request->title);
        $topic->save();
        return redirect()->route('topics.index')->with('success','topic updated successfully ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $topic = TopicsModel::findOrFail($id);
        $topic->delete();
        return redirect()->route('topics.index')->with('success','topic deleted successfully ');
    }
}
