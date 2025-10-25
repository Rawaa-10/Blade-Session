<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
public function index(){
    $user = Auth::user();
    if (!$user->can("index", Project::class)) {
    abort(401);
    }
    // if(Gate::allows("view-project"))
    // {
    //to get the project that i want to show them 
    //$projects = Project::get();
    $user = Auth::user();
    // editor see his posts
    if  ($user->role == 'editor'){
    //with the user relation  
    $projects = Project::where('user_id',$user->id)->with('user')->get();
    }else{
    $projects = Project::with('user')->get();
    }
    ///send them to the view by compact
    return view("project.index",compact("projects"));
}

public function create(){
    if(Gate::allows("create-project"))
    {
    return view("project.create");
    }else{
        return view("auth.login");
    }
}


public function store(Request $request){
    Project::create([
        "name" => $request->name,  
        "user_id" => auth()->id()
    ]);
    return redirect()->route("projects");
}

public function show($id){
    $project = Project::with('user')->findOrFail( $id );
    if (Gate::allows('edit-project',[$project])) {
    return view('projects.show',compact('project'));
    }
    return abort(401);
}
}
