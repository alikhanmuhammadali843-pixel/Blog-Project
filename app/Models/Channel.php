<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    
    protected $fillable = [
       
        'reach',
      ];

      // Ek channel bohat 
    // se outreach mein 
    // use ho sakta hai

      public function outReaches(){
        return $this->hasMany(OutReach::class);
      }

    /** @use HasFactory<\Database\Factories\ChannelFactory> */
    use HasFactory;
}
