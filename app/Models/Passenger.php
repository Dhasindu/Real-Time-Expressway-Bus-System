<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    use HasFactory;
    protected $table ='Passenger';

    protected $primaryKey ='CusId';

    protected $fillable = [
        'FullName',
        'Email',
        'AuthId',
    ];
    public $timestamps = false;

    //Relationship of Authentication(each passenger belogn to a auth)
    public function UserAuthentication(){
        return $this->belongsTo(UserAuthentication::class, 'AuthId'); 
    }

    //Relationship of PassengerContact(each passenger has  many contact)
    public function PassengerContact(){
        return $this->hasMany(PassengerContact::class, 'CusId');
    }

    //Relationship of Payment(each passenger has  many Payment)
    public function Payment(){
        return $this->hasMany(LivePayment::class, 'CusId');
    }
}
