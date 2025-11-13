<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\SeatReservation;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class UserSeatReservation extends Controller
{
    
    public function ShowSeatReservation(Request $request)
    {
        $seatReservations = Route::all();
        return view('webpage.seatResevationPsnger', compact('seatReservations' ));
    }
    


    public function StoreReservationDetails(Request $request){
        //This is used pass data from page before it is submit to serve       
        $departure =$request->input('start');
        $arrival =$request->input('stop');
        Log::info("Departure: $departure, Arrival: $arrival");//used to ensure that data is correct pass
        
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
            'depatureplc.required' => 'Destination From field is required.',
            'arravelplc.required' => 'Destination To field is required.',
            'NoofSeats.required' => 'No Seats field is required.',
            'NoofSeats.max' => 'Maximum No Seats is 5.',
            'NoofSeats.min' => 'Minimun No Seats is 1.',
            'bookdate.required' => 'Reservation date field is required.',
            'bookdate.date' => 'Reservation date must be a date.',
            'seatprice.required'=> 'Seat Price field is Required',
        ];



        $validatedData = $request->validate([
            'depatureplc' => ['required','max:255'],
            'arravelplc' => ['required','max:255'],
            'NoofSeats' => ['required','min:1','max:5'],
            'bookdate'=>['required','date'],
            'seatprice'=> ['required'],
            
        ],$Errormessages);

        $user = Auth::user();
        $userId=$user->AuthId;
        
                $cusid = DB::table('Passenger')
                ->where('AuthId', $userId)  // Assuming $userId is provided and holds the correct AuthId
                ->value('CusId');
                

                 $date=$request->input('bookdate');
              $reservedDate=DB::table('SeatReservation')
              ->where('resveredToDate',$date)
              ->where('CusId',$cusid)
              ->first();

               

        
         
        if($request->input('depatureplc') !== $request->input('arravelplc')){//check whether user doesnt enter same [from] and [to]
            if( ($request->input('NoofSeats')>=1) && $request->input('NoofSeats')<=5){//check whether number of seat is 1 or 5 not more
                    if(!$reservedDate){//check whether user has enter reservetion for same date.
                            $randomCode = '200' . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
                            $details= new SeatReservation();
                            $details->departure = $request->depatureplc;
                            $details->arrival = $request->arravelplc;
                            $details->SeatNo = $validatedData['NoofSeats'];
                            $details->resveredToDate = $request->bookdate;
                            $details->AmountPayable = $request->seatprice;
                            $details->ReservationReferCode =$randomCode;
                            $details->ReservationStatus ='Upcoming';
                            $details->CusId=$cusid; // Get the user ID
                            $details->save();
                            return redirect()->back()->with('Success',$randomCode);
                    }
                    else{
                             return redirect()->back()->with('error',' Already have  Reservation for that date ');
                        
                        }
                }
                else{
                      return redirect()->back()->with('error','Invalid Number of Seats max:1 and max:5');
                }
        }
        else{
            return redirect()->back()->with('error', 'Destination From and Destination To must not be the same.');

        }

    }

   
   
   
}

