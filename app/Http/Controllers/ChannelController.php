<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Http\Requests\StoreChannelRequest;
use App\Http\Requests\UpdateChannelRequest;

class ChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $channel=Channel::all();
       
        // dd($lead);
        return view('adminFiles.outreach',compact('channel'));
     }
    

    
    
        

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminFiles.channel_form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChannelRequest $request)
    {
        
           
        Channel::create([
            
             'reach' => $request->reach,

            

        ]);

        return redirect()->route('outreach')->with('successfull', 'data is saved bro');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Channel $channel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Channel $channel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChannelRequest $request, Channel $channel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Channel $channel)
    {
        //
    }
}
