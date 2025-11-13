<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DriverDashboard extends Controller
{
    public function showDriverDasboard(){
        $user = Auth::user();
        $Uname=$user->Username;
   
  //From Session authenticate Id Take Customer id
   $cusid = DB::table('BusDrive')
       ->where('AuthId', $user->AuthId)
       ->first();

       if (!$cusid || !$cusid->ConductId) {
           return view('driverpages.driverdashboard',compact('reservetion','Payment'))->with('error', 'Customer ID not found.');
   }
       
   //From Cusid ,Get Data of Reservation
   $reservetion =DB::table('ReservetionSchedule')
   ->where('ConductId',$cusid->ConductId)
   ->get();//get all related to customer id
   
   $schedulecode =DB::table('ReservetionSchedule')
   ->where('ConductId',$cusid->ConductId)
   ->value('SchduleIdentfycode');

   //From Cusid ,Get Data of Reservation
   $reservationpay =DB::table('LivePayment')
   ->where('PaymentCode',$schedulecode)
   ->whereNotNull('ReservationCode')
   ->get();//get all related to customer id

  
   if($reservetion){
       info('data:',$reservetion->all());
       return view('driverpages.driverdashboard',compact('reservetion','reservationpay','Uname'));
   }
}
        
    }

