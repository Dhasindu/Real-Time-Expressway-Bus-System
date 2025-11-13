<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusDriveContact extends Model
{
    use HasFactory;

    protected $table='BusDriveContact';

    protected $primaryKey='ContactId';

    protected $fillable=[
        'Contact',
        'ConductId',
     ];

     public $timestamps = false;


    public function Drivercontact(){
         return $this->belongsTo('App\Models\BusDrive','ConductId');
    }
}

