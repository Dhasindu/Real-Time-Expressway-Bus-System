<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusOwner extends Model
{
    use HasFactory;

    protected $table ='BusOwner'; 

    protected  $primaryKey  ='OwnerId';

    protected $fillable=[
        'BusRegOwnerCode',
        'FullName',
        'Email',
        'Nic',
        'CompanyName',
        'AccountStatus',//new
        'AuthId',
];
public $timestamps = false;

public function UserAuthentication(){
    return $this->belongsTo(UserAuthentication::class, 'AuthId','AuthId'); 
}  

public function BusOwnerContact(){
    return $this->hasMany(BusOwnerContact::class, 'OwnerId');
}

//relationship with Bus(Each Owner Has Many Buses)
public function Buses(){
    return $this->hasMany(Buses::class,'OwnerId');
}
}
