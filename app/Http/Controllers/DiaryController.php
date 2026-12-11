<?php

namespace App\Http\Controllers;
use App\Models\Diary;
use Illuminate\Http\Request;

class DiaryController extends Controller
{
    public function index()
    {
        $diaries = Diary::all();
        return view('diary.index', compact('diaries'));
    }
    public function show(Diary $diary) {
        return view("diary.show", compact("diary"));
    }
    public function create() {
        return view("diary.create");
    }

    
    public function store(Request $request) {
        $validated = $request->validate([
            "title" => "required|max:255",
            "body" => "required|max:255",
            "date" => "required|date"
        ]);
    
        Diary::create($validated);
        return redirect("/diary");
    } 

    public function edit(Request $request, Diary $diary) {
        return view("diary.edit", compact("diary"));
    }

    public function update(Request $request, Diary $diary) {
        $validated = $request->validate([
            "title" => "string",
            "body" => "string",
            "date" => "date"
        ]);

        $diary->update($validated);
        return redirect("/diary");
    }
    public function destroy(Diary $diary) {
        $diary->delete();
        return redirect("/diary");
    }
}
