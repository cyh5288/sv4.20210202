<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sdm18 extends Model
{
    use HasFactory;

    protected $connection = "sdmcon18";
    protected $table = 'members';
    protected $guarded = [];
    
}
