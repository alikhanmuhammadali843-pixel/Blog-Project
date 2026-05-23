<?php

namespace App\Http\Controllers;

use App\Models\OutReach;
use App\Http\Requests\StoreOutReachRequest;
use App\Http\Requests\UpdateOutReachRequest;
use App\Models\Channel;
use App\Models\Lead;

class OutReachController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $outReach = OutReach::with(['lead', 'channel'])->get();
        return view('adminFiles.outreachPage',compact('outReach'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lead=Lead::all();
        $channel=Channel::all();
       return view('adminFiles.Outreach_form', compact('lead', 'channel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOutReachRequest $request)
    {
        OutReach::create([

         'notes'=>$request->notes,
         'score'=>$request->score,
         'lead_id'=>$request->lead_id,
         'channel_id'=>$request->channel_id,
         'date_time'=>$request->date_time,
            

        ]);

         return redirect()->route('Outreach_page')->with('successfull', 'data is saved bro');
    }

    /**
     * Display the specified resource.
     */
    public function show(OutReach $outReach)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OutReach $outReach)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOutReachRequest $request, OutReach $outReach)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OutReach $outReach)
    {
        //
    }
}
