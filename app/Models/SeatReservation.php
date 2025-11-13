<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeatReservation extends Model
{
    use HasFactory;

    protected $table='SeatReservation';

    protected $primaryKey='ReservedId';

    protected $fillable=[
        'departure',
        'arrival',
        'SeatNo',
        'resveredToDate',
        'AmountPayable',
        'ReserveDate',
        'ReservationReferCode',
        'ReservationStatus',
        'CusId',
    ];


    public $timestamps=false;

    
}
