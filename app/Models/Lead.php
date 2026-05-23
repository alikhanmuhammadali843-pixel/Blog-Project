<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{

      protected $fillable = [
        'lead',
        'email',
        'company',
        'slug',
        'company_address',
        'status',
         'image',
        'created_date',
        'Outreach',
      ];

      // Ek lead ke bohat 
    // se outreach ho 
    // sakte hein

      public function outReaches(){
        return $this->hasMany(OutReach::class);
      }

    
    /** @use HasFactory<\Database\Factories\LeadFactory> */
    use HasFactory;
}
