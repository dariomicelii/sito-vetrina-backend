<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        $tags = Tag::all();
        return view("projects.index", compact("projects", "tags"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tags = Tag::all();
        $categories = Category::all();
        return view("projects.create", compact("tags", "categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $newProject = new Project();
        $newProject->title = $data["title"];
        $newProject->description = $data["description"];
        $newProject->category_id = $data["category_id"];
        
        if(array_key_exists("image", $data)) {
            $img_url = Storage::putFile("projects", $data['image']);
            $newProject->image = $img_url; 
        }

        $newProject->save();

        if($request->has("tags")) {
            $newProject->tags()->attach($data["tags"]);
        }

        return redirect()->route("projects.index", $newProject);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view("projects.show", compact("project"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view("projects.edit", compact("project", "categories", "tags"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->all();
        $project->title = $data["title"];
        $project->description = $data["description"];
        $project->category_id = $data["category_id"];

        if (array_key_exists('image', $data)) {

            if ($project->image !== null) {
                Storage::delete($project->image);
            }

            $img_url = Storage::putFile('projects', $data['image']);
            $project->image = $img_url;
        }


        $project->update();

        if($request->has("tags")) {
            $project->tags()->sync($data["tags"]);
        }else {
            $project->tags()->detach();
        }

        return redirect()->route("projects.show", $project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
{
    if ($project->image) {
        Storage::disk('public')->delete($project->image);
    }

    $project->tags()->detach(); // 👈 QUESTO È FONDAMENTALE
    $project->delete();

    return redirect()->route("projects.index");
}
}
