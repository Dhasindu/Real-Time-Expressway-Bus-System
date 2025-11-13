<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table='Ticket';

    protected $primaryKey='TicketId';

    protected $fillable=[
        'Price',
    ];

    public $timestamps=false;

    public function Ticket(){
        return $this->hasOne(Route::class, 'TicketId','TicketId');

    }
    

}
