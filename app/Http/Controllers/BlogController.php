<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Lead;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\Contact;



class BlogController extends Controller
{

  

public function dash()
{
    $blogCount = Blog::count();
    $contactCount = Contact::count();
    $leadCount = Lead::count();

    return view('adminFiles.dashboard', compact('blogCount', 'contactCount', 'leadCount'));
}


    public function home()
    {
        $blog = Blog::all();
        return view('userFiles.home', compact('blog'));
     }

     public  function services (){
       
        return view('userFiles.services');
     }

     public function about(){
        return view ('userFiles.about');
     }


    

     

     public function detail($slug){
         $read = Blog::where('slug', $slug)->firstOrFail();
        return view('userFiles.article_view', compact('read'));
     }

     public function privacyPolicy(){
        return view('userFiles.privacy_policy');
     }

     public function termsAndConditions(){
        return view('userFiles.terms_and_conditions');
     }

     public function outreach (){
        $lead=Lead::all();
        // dd($lead);
        return view('adminFiles.outreach',compact('lead'));
     }

     public function settings (){
        return view('adminFiles.settings');
     }

    



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blog = Blog::all();
        return view('adminFiles.blog', compact('blog'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminFiles.form');
    }

    /**
     * Store a newly created resource in storage.
     */
   
    public function store(StoreBlogRequest $request)
{

    $imageName = null;

    if ($request->hasFile('blog_image')) {

    $image = $request->file('blog_image');

    $imageName = time() . '.' . $image->getClientOriginalExtension();

    $image->storeAs('blogImages', $imageName, 'public');
}

    Blog::create([

        'blog_title' => $request->blog_title,
        'author_name' => $request->author_name,
        'category' => $request->category,
        'status' => $request->status,
        'slug' => Str::slug($request->blog_title),
        'publish_date' => $request->publish_date,
        'blog_content' => $request->blog_content,
        'blog_image' => $imageName,

    ]);

   
return redirect()->route('blog')->with('success', 'Data saved successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('adminFiles.blog_edit', compact('blog'));
    }

    public function update(UpdateBlogRequest $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $data = $request->except(['blog_image']);

        // Handle Image Update
        if ($request->hasFile('blog_image')) {
            // Delete old image
            if ($blog->blog_image) {
                File::delete(public_path('storage/blogImages/' . $blog->blog_image));
            }
            // Upload new
            $image = $request->file('blog_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('blogImages', $imageName, 'public');
            $data['blog_image'] = $imageName;
        }

        $data['slug'] = Str::slug($request->blog_title);
        $blog->update($data);

        return redirect()->route('blog')->with('success', 'Article updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        
        // Delete image file
        if ($blog->blog_image) {
            File::delete(public_path('storage/blogImages/' . $blog->blog_image));
        }
        
        $blog->delete();
        return redirect()->route('blog')->with('success', 'Article deleted permanently!');
    }
}