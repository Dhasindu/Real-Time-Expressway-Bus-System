<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class UserAuthentication extends Authenticatable
{
    use HasFactory,Notifiable;

    // Specify the table name in database in laravel 
    protected $table ='UserAuthentication';

    // Specify the primary key 
    protected $primaryKey='AuthId';

        // Specify the fillable fields similar to created table
    protected $fillable = [ 
        'Username',
        'Upassword',
        'UserType'
    ];
    // If your table doesn't have created_at and updated_at timestamps, disable them
    public $timestamps = false;

    // Hiding sensitive attributes
    protected $hidden = [
        'Upassword', 
        'remember_token',
    ];
    //specify that passenger table has 1 id from authentication table
    public function passenger()
    {
        return $this->hasOne(Passenger::class, 'AuthId');
    }

    public function BusOwner()
    {
        return $this->hasOne(BusOwner::class, 'AuthId');
    }

    public function BusDriver(){
        return $this->hasOne(BusDrive::class, 'AuthId');
    }
}
