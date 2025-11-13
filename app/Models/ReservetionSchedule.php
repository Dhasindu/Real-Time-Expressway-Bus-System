<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservetionSchedule extends Model
{
    use HasFactory;

    protected $table='ReservetionSchedule';

    protected $primaryKey='ScheduleId';

    protected $fillable=[
       'StartLocation',
       'EndLocation',
       'Compname',
       'BusCode',
       'ScheduleDate',
       'ScheduleStatus',
       'SchduleIdentfycode',
       'ConductId',
       'RouteId',
    ];

    public $timestamps = false;

    //relationship with route(multiple schedule has one route)
    public function route(){
        return $this->belongsTo(Route::class,'RouteId');
    }

    //relationship with route(each schedule has one conductor)
    public function BusDriver(){
        return $this->belongsTo(BusDrive::class,'ConductId');
    }

}
