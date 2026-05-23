<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutReach extends Model
{
     protected $fillable = [
        'notes',
        'score',
        'lead_id',
        'channel_id',
        'date_time',
     ];

     # / Har outreach kisi 
    // ek lead ka hota hai
     public function Lead(){
      return $this->belongsTo(Lead::class);
     }

     # / Har outreach kisi 
    // ek channel se 
    // jura hota hai
     public function Channel(){
      return $this->belongsTo(Channel::class);
     }

    /** @use HasFactory<\Database\Factories\OutReachFactory> */
    use HasFactory;
}
