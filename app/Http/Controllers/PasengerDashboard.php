<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PasengerDashboard extends Controller
{
    public function showPassngerDasboard(){

             $user = Auth::user();
             $Uname=$user->Username;
        
       //From Session authenticate Id Take Customer id
        $cusid = DB::table('Passenger')
            ->where('AuthId', $user->AuthId)
            ->first();

            if (!$cusid || !$cusid->CusId) {
                return view('webpage.Passengerdashboard',compact('reservetion','Payment'))->with('error', 'Customer ID not found.');
        }
            
        //From Cusid ,Get Data of Reservation
        $reservetion =DB::table('SeatReservation')
        ->where('CusId',$cusid->CusId)
        ->get();//get all related to customer id
        
        info('data:',$reservetion->all());

        //From Cusid ,Get Data of Reservation
        $Payment =DB::table('LivePayment')
        ->where('CusId',$cusid->CusId)
        ->get();//get all related to customer id

        info('data:',$Payment->all());
        if($reservetion){
            info('data:',$reservetion->all());
            return view('webpage.Passengerdashboard',compact('reservetion','Payment','Uname'));
        }
    }
}
