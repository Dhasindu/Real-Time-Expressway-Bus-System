<?php

namespace App\Http\Controllers;

use App\Models\LivePayment;
use App\Models\Route;
use App\Models\SeatTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserLiveSeatPayment extends Controller
{
    public function showLivePayment()
    {
        $seatReservations = Route::all();
        return view('webpage.LivePayment', compact('seatReservations'));
    }

    public function getLivePayment(Request $request) {

              
        //This is used pass data from page before it is submit to serve       
         $departure =$request->input('start');
         $arrival =$request->input('stop');
         $buscode=$request->input('code');

        
         
         $schduleCode=DB::table('ReservetionSchedule')
         ->where('BusCode',$buscode)
         ->where('ScheduleStatus','Ongoing')
         ->first();


         $resultcode=null;

         if($schduleCode){
            $resultcode= $schduleCode->SchduleIdentfycode;
            return response()->json(['ScheduleCode' => $resultcode]);
           
         }
        

         if($departure=='Kadawatha'){
            $route = DB::table('Route')
               ->where('StartPoint', $departure)
               ->where('EndPoint', $arrival)
               ->first();//Data that match and caputred first
           }
           else{
   
                $route = DB::table('Route')
               ->where('StartPoint', $arrival)
               ->where('EndPoint', $departure)
               ->first();//Data that match and caputred first
   
           }
           
           $resultprice = null;


            // If the route is found, get the price from the Ticket table
        if ($route) {
            $ticket = DB::table('Ticket')
                ->where('TicketId', $route->TicketId)//Foriegn key of Ticket table access from Route table 
                ->first();

            if ($ticket) {
                $resultprice = $ticket->Price;
                return response()->json(['ticket_price' => $resultprice]);
            }
        }



       

           
          

        $Errormessages = [
            'fromlocation.required' => 'Destination From field is required.',
            'tolocation.required' => 'Destination To field is required.',
            'busno.required' => 'Bus Number field is required.',
            'seatprice.required' => 'Seat Price field is required.',
            'PayCode.required' => 'Payment code field is required.',
        ];

        $validatedData = $request->validate([
            'fromlocation' => ['required'],
            'tolocation' => ['required'],
            'busno' => ['required'],
            'seatprice' => ['required'],  // Ensure it's numeric
            'PayCode' => ['required'],
        ], $Errormessages);
        

        $user = Auth::user();
        $cusid = DB::table('Passenger')
            ->where('AuthId', $user->AuthId)
            ->first();
         
            $route = Route::where('StartPoint', $request->input('fromlocation'))
            ->where('EndPoint', $request->input('tolocation') )
            ->first();
            
                
               

        if ($request->input('fromlocation') !== $request->input('tolocation')) {
            $pay = new LivePayment();
            $pay->PaymentType = 'debit';
            $pay->Amount = $request->input('seatprice');
            $pay->Pstatus = 'paid';
            $pay->PaymentCode = $request->input('PayCode');
            $pay->ReservationCode = $request->input('seatcoderes');
            $pay->CusId = $cusid->CusId;
            $pay->RouteId=$route->RouteId;
            $pay->save();


            $seat= new SeatTable();
            $seat->Seat01=$request->input('seat01');
            $seat->Seat02=$request->input('seat02');
            $seat->Seat03=$request->input('seat03');
            $seat->Seat04=$request->input('seat04');
            $seat->Seat05=$request->input('seat05');
            $seat->seatStatus='Paid';
            $seat->paycode=$request->input('PayCode');
            $seat->PaymentId=$pay->PaymentId;
            $seat->save();


            return redirect()->route('passenger.dashboard')->with('Success', 'Payment processed successfully!');
        } else {
            return redirect()->back()->with('error', 'Destination From and Destination To must not be the same.');
        }
    }
}
