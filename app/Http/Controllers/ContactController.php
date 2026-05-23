<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Blog;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::all();
        return view('adminFiles.contact_submission', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('userFiles.contact');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        // 1. Data save ho gaya
        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'source' => $request->source,
        ]);

        $blogId = request()->input('blog_id');

        // 2. Agar blog_id maujood hai
        if ($blogId) {
            
            $blog = Blog::findOrFail($blogId);

            // POORA LAYOUT FIXED (Minimal Text Only)
            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='utf-8'>
                <style>
                    @page { margin: 60px 50px; }
                    body { 
                        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
                        color: #1a1a1a; 
                        line-height: 1.6; 
                        font-size: 15px;
                    }
                    h1 { 
                        font-family: Georgia, serif; 
                        font-size: 30px; 
                        font-weight: bold; 
                        line-height: 1.2; 
                        margin-bottom: 5px; 
                        color: #1a1a1a;
                    }
                    .meta { 
                        font-size: 13px; 
                        color: #757575; 
                        border-bottom: 1px solid #f2f2f2; 
                        padding-bottom: 15px; 
                        margin-bottom: 30px;
                    }
                    .content { 
                        text-align: left; 
                        word-wrap: break-word;
                    }
                    p { 
                        margin-bottom: 20px; 
                        font-size: 16px; 
                        color: #292929;
                        line-height: 1.75;
                    }
                </style>
            </head>
            <body>

                <div>
                    <h1>" . e($blog->blog_title) . "</h1>
                    <div class='meta'>
                        By " . e($blog->author_name) . " &middot; Tech Exposure Hub
                    </div>
                    
                    <div class='content'>
                        <p>" . nl2br(e($blog->blog_content)) . "</p>
                    </div>
                </div>

            </body>
            </html>
            ";

            // Simple Text-Only PDF Load
            $pdf = Pdf::loadHTML($html);
            
            return $pdf->download($blog->id . '-guide.pdf');
        }

        return redirect()
            ->back()
            ->with('success', 'Message submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $contact = Contact::findOrFail($id); // ID se manually find karo
    $contact->delete();

    return back()->with('success', 'Message deleted successfully.');
}
}