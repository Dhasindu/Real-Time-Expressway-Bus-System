<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeatTable extends Model
{
    use HasFactory;


    protected $table='SeatTable';

    protected $primaryKey='SeatId';

    protected $fillable=[
        'Seat01',
        'Seat02',
        'Seat03',
        'Seat04',
        'Seat05',
        'seatStatus',
        'paycode',
        'PaymentId',

    ];

    public $timestamps = false;


    //Relationship of payment(each seat belong to a seat)
    public function Payment(){
        return $this->hasMany(LivePayment::class,'PaymentId','PaymentId');
    }
}
