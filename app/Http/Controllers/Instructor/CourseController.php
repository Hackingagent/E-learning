<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Auth;
use Illuminate\Support\Str;
use Storage;
use App\Models\Material;
use App\Notifications\NewCourseAddedNotification;
use App\Models\Admin;
use App\Notifications\NewCourseMaterialNotification;

class CourseController extends Controller
{
    public function showCourses(){

        $id = Auth::guard('instructor')->id();

        $courses = Course::where('instructor_id', $id)->get();

        return view('instructor.courses', compact('courses'));
    }

    public function createCourse(Request $request){
        // dd($request);

        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'file' => 'required|mimes:png,jpg,jpeg'
        ]);

        $name = Str::random(20);
        $file = $request->file;

        $folder = 'thumbnails';

        if(!Storage::disk('public')->exists($folder)){
            Storage::disk('public')->makeDirectory($folder);
        }

        $ext = $file->getClientOriginalExtension();

        $path = $name.'.'.$ext;

        $file->storeAs($folder, $path, 'public');

        $course = Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'file' => 'thumbnails/'.$path,
            'instructor_id' => Auth::guard('instructor')->id(),
        ]);

        $admins = Admin::all();

        foreach($admins as $admin) {
            $admin->notify(new NewCourseAddedNotification($course, $course->instructor));
        }

        return redirect()->route('instructor.courses')->with('success', 'Course Created Successfully');
    }

    public function editCourse(Request $request, $id){

        // dd($request);
        $course = Course::find($id);

        if($request->hasFile('file')){

            // dd($request->file);

            $name = Str::random(20);
            $file = $request->file;

            $folder = 'thumbnails';

            if(!Storage::disk('public')->exists($folder)){
                Storage::disk('public')->makeDirectory($folder);
            }

            $ext = $file->getClientOriginalExtension();

            $path = $name.'.'.$ext;

            $file->storeAs($folder, $path, 'public');

            $courseFile = 'thumbnails/'.$path;
        }else{
            $courseFile = $course->file;
        }

        $course->update([
            'title' => $request->title,
            'file' => $courseFile,
            'description'=> $request->description,
        ]);

        return redirect()->route('instructor.courses')->with('success', 'Course Updated Successfully');
    }

    public function deleteCourse($id){
        $course = Course::find($id);

        $course->delete();
        return redirect()->route('instructor.courses')->with('success', 'Course Delete Successfully');

    }

    public function showCourseMaterial($id){

        $course = Course::find($id);

        return view('instructor.course_material', compact('course'));
    }

    public function uploadMaterial(Request $request, $id){
        // dd($request);

        $request->validate([
            'title' => 'required',
            'file' => 'required|file|mimes:png,jpg,mp4,pdf,docx',
        ]);

        // $name = date('d-m-y-H-m-i');
        $name = Str::random(20);
        $file = $request->file;

        $folder = 'materials';

        if(!Storage::disk('public')->exists($folder)){
            Storage::disk('public')->makeDirectory($folder);
        }

        $ext = $file->getClientOriginalExtension();

        $path = $name.'.'.$ext;

        $file->storeAs($folder, $path, 'public');

        $material = Material::create([
            'title' => $request->title,
            'description' => $request->description,
            'file' => 'materials/'. $path,
            'ext' => $ext,
            'course_id' => $id,
        ]);

        foreach($material->course->students as $student){
            $student->notify(new NewCourseMaterialNotification($material->course, $material));
        }


        return redirect()->back()->with('success', 'Course Material Uploaded Successfully');
    }

    public function deleteMaterial($id){
        $material = Material::find($id);


        $material->delete();

        return redirect()->back()->with('success', 'Material Deleted Successfully');
    }
}
