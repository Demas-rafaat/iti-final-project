<?php

namespace App\Http\Controllers;
use App\Models\blog;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{

    public function firstaction(){
$allblog = blog::all();

 return view('blogs.blog' , ['posts' => $allblog]) ;
    }






        public function show($blogid){
//$singleblogfromdb = blog::find($blogid);
$singleblogfromdb = blog::where('id',$blogid)->first();



        return view('blogs.show',['posts'=>$singleblogfromdb]);
    }



    public function create(){
$user = User::all();

        return view('blogs.create',['user'=>$user]);
    }


//     public function store(){
// //validation the input before store

// request()->validate([
//     'name'=>['required'],
//     'description'=>['required'],
//       //'photo' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',

// ]);
//         // $allblog = request()->all();
//           $name = request()->name;
//           $description = request()->description;
//           $photo = request()->photo;
//           $post_creator = request()->post_creator;
//          //  blog::create(
//         //      [
//         //          'name'=>$name,
//         //          'description'=>$description,
//         //      ]
//         //      );
//         $blog = new blog;
//         $blog->name=$name;
//         $blog->user_id=$post_creator;
//         $blog->description = $description;
//         $blog->photo=$photo;
//         $blog->save();//insert into database

//  return redirect()->route('blogs.index');



// }



public function store()
{
    // Validate input
    request()->validate([
        'name'        => ['required'],
        'description' => ['required'],
        'photo'       => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $name          = request()->name;
    $description   = request()->description;
    $post_creator  = request()->post_creator;

    // Handle photo upload
    if (request()->hasFile('photo')) {
        // store in storage/app/public/employee
        $path = request()->file('photo')->store('employee', 'public');
    }

    $blog = new Blog;
    $blog->name        = $name;
    $blog->user_id     = $post_creator;
    $blog->description = $description;
    $blog->photo       = $path ?? null; // save path in DB
    $blog->save();

    return redirect()->route('blogs.index');
}




    public function edit($blogid){
        $user = User::all();

$singleblogfromdb = blog::find($blogid);

        return view ('blogs.edit',['posts'=>$singleblogfromdb,'user'=>$user]);
    }

public function update($blogid){

         $name = request()->name;
         $description = request()->description;
         $photo = request()->photo;
           $post_creator = request()->post_creator;
//select the blog
$singleblogfromdb = blog::find($blogid);


//modify the blog
$singleblogfromdb->update(
    [
        'name'=>$name,
        'description'=>$description,
        'photo'=>$photo,
        'user_id'=>$post_creator,

    ]
    );

     return redirect()->route('blogs.show',[$blogid,'posts'=>$singleblogfromdb]);

}


public function delete($blogid){
    //select the column
$singleblogfromdb = blog::where('id',$blogid)->first();


//destroy

$singleblogfromdb ->delete();

 return redirect()->route('blogs.index');


}

}
