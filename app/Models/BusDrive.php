<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusDrive extends Model
{
    use HasFactory;

    protected $table='BusDrive';

    protected $primaryKey='ConductId';

    protected $fillable=[
        'DriveIdCode',
        'FullName',
        'Email',
        'CompanyName',
        'AccountStatus',
        'AuthId',
        'VehicalId',
    ];

    public $timestamps = false;
    public function UserAuthentication(){
        return $this->belongsTo(UserAuthentication::class, 'AuthId'); 
    }

    public function BusDriveContact(){
        return $this->hasMany(BusDriveContact::class, 'ConductId');
    }
    public function Reservetionschdule(){
        return $this->hasOne(ReservetionSchedule::class, 'ConductId');
    }


}

