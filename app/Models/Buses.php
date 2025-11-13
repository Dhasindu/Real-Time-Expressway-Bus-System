<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buses extends Model
{
    use HasFactory;

    protected $table='Buses';

    protected $primaryKey='VehicalId';

    protected $fillable =[
        'VehicalId',
        'BusRegNo',
        'Companyname',
        'NoOfSeat',
        'BusType',
        'OwnerId',
        'RouteId',
    ];

    public $timestamps = false;


 // Relationship with Route (each bus belongs to a route)
    public function Route(){  
        return $this->belongsTo(Route::class,'RouteId','RouteId');
    }

    //Relationship with Route(each bus belogn to a Owner)
    public function Owner(){
        return $this->belongsTo(BusOwner::class,'OwnerId','OwnerId');
    }
}
