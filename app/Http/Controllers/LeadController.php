<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use Illuminate\Support\Str; // Ye line add karein


class LeadController extends Controller
{

    public function showlead($slug)
    {
        $show = lead::where('slug', $slug)->first();
        return view('adminFiles.lead_details', compact('show'));
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leadData = Lead::all();
        // dd($leadData);
        return view('adminFiles.leads', compact('leadData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminFiles.lead_form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeadRequest $request)
    {

        $imagePath = $request->file('image')->store('leads', 'public');

        Lead::create([
            'lead' => $request->lead,
            'email' => $request->email,
            'company' => $request->company,
            'slug' => Str::slug($request->lead),
            'company_address' => $request->company_address,
            'status' => $request->status,
            'Outreach' => $request->Outreach,
            'image' => $imagePath,
            'created_date' => $request->created_date,

        ]);

        return redirect()->route('leads')->with('successfull', 'data is saved bro');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lead $lead)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $slug)
    {
        $lead = Lead::where('slug', '=', $slug)->first();

        return view('adminFiles.edit_lead',compact('lead'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(UpdateLeadRequest $request, $slug)
{
    $lead = Lead::where('slug', $slug)->first();

    $lead->update([
        'lead' => $request->lead,
        'email' => $request->email,
        'company' => $request->company,
        'company_address' => $request->company_address,
        'status' => $request->status,
        'created_date' => $request->created_date,
        'Outreach' => $request->Outreach,
    ]);

    return redirect()->route('leads')->with('successfull', 'data updated bro');
}    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        //
    }
}
