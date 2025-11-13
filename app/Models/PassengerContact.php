<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassengerContact extends Model
{
    use HasFactory;

    protected $table ='PassengerContact';

    protected $primaryKey='ContactId';

    protected $fillable=[
    "Contact",
    "CusId",
    
    ];
    public $timestamps = false;
    public function Passenger(){
        return $this->belongsTo('App\Models\Passenger','CusId','CusId');
    }
}
