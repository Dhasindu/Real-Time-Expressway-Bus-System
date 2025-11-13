<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusOwnerContact extends Model
{
    use HasFactory;

    protected $table='BusOwnerContact';

    protected $primaryKey='ContactId';

    protected $fillable=[
        'Contact',
        'OwnerId',
    ];
    public $timestamps = false;


    public function sender(){
        return $this->belongsTo('App\Models\BusOwner','OwnerId');
    }
}
