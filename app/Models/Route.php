<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;


    protected $table='Route';
    protected $primaryKey='RouteId';

    protected $fillable=[
        'Destination',
        'StartPoint',
        'EndPoint',
        'Depature_time',
        'Arrivel_time',
        'TicketId',
    ];

    public $timestamps = false;

    //Relationship of Ticket(each route belong to a ticket Price)
    public function Ticket(){
        return $this->belongsTo(Ticket::class, 'TicketId');

    }

    
    // Relationship with Buses (each route can have multiple buses)
    public function Buses(){
        return $this->hasMany(Buses::class, 'RouteId');
    }

    //Relationship with Schedule(each route has many schedule)
    public function Schdule(){
        $this->hasMany(ReservetionSchedule::class,'RouteId','RouteId');
    }


    //Relationship of Payment(each Route has  many Payment)
    public function Payment(){
        return $this->hasMany(LivePayment::class,'RouteId');
    }
}
