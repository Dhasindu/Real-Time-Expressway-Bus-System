<?php

namespace App\Http\Controllers;

use App\Models\Buses;
use App\Models\BusOwner;
use App\Models\ReservetionSchedule;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DriverseatSchedule extends Controller
{
    
    public function ShowSetSchedule(){
        $seatReservations = Route::all();
        $compname=BusOwner::all();
        $currentDate = now()->toDateString();  // get current date

        return view('driverpages.driversetSchedule', compact('seatReservations', 'compname', 'currentDate'));
    }

    public function DetailsSchedule(Request $request){
        $getRoutes = Route::all();
        $busCompanme = Buses::all();  
        $scheduleStatus=ReservetionSchedule::all();

        $companyname = $request->input('Compname');
        $BusNo = $request->input('busNumber');
        $startpoints = $request->input('depatureplc');
        $endpoints = $request->input('arravelplc');
        
        $result = false; 

        if($startpoints !== $endpoints){
            foreach($scheduleStatus as $Status){
                if($Status->ScheduleStatus == 'Ongoing' && $Status->BusCode !==$BusNo){//Check whether bus already have a schedule
                        foreach ($busCompanme as $company) {
                            if ($company->Companyname == $companyname && $company->BusRegNo == $BusNo) {//Check companyname and register no matches
                                foreach ($getRoutes as $route) {
                                    //check whther from:kadawatha  to:kaduwela  or from:kaduwela  to:kadawatha
                                    if ((($route->StartPoint == $startpoints) && ($route->EndPoint == $endpoints)) || (($route->StartPoint == $endpoints) && ($route->EndPoint == $startpoints))) {
                                        $routeid = $route->RouteId;
                                        $result = true;
                                        break; 
                                    }
                                }
                                break;  
                            }
                        }
                    }
                    else{
                        return redirect()->back()->with('error', 'Created Schedule is Status Ongoing ');
                    }
              }
            
        }
        else{
            return redirect()->back()->with('error', 'Bus From and To Cannot be Same');
        }
        
        // Error messages for validation
        $Errormessages = [
            'depatureplc.required' => 'Destination From field is required.',
            'arravelplc.required' => 'Destination To field is required.',
            'Compname.required' => 'Company Name field is required.',
            'busNumber.required' => 'Bus Number field is Required',
            'schduledate.required' => 'Schedule date field is required.',
            'schduledate.date' => 'Schedule date must be a date.',
        ];
        
        // Validation rules
        $validatedData = $request->validate([
            'depatureplc' => ['required','max:255'],
            'arravelplc' => ['required','max:255'],
            'Compname' => ['required','string','max:255'],
            'schduledate' => ['required','date'],
            'busNumber' => ['required'],
        ], $Errormessages);
           
        $user = Auth::user();  
        $cusid = DB::table('BusDrive')
            ->where('AuthId', $user->AuthId)
            ->value('ConductId'); 
                      
        if ($result) {
            $randomCodes = 'BRS' . str_pad(mt_rand(0, 99999), 4, '0', STR_PAD_LEFT);
            $schedule = new ReservetionSchedule();
            $schedule->StartLocation = $request->input('depatureplc');
            $schedule->EndLocation = $request->input('arravelplc');
            $schedule->Compname = $request->input('Compname');
            $schedule->BusCode = $request->input('busNumber');
            $schedule->ScheduleDate = $request->input('schduledate');
            $schedule->SchduleIdentfycode = $randomCodes;
            $schedule->ScheduleStatus = 'Ongoing';
            $schedule->ConductId=$cusid;
            $schedule->RouteId = $routeid;
            $schedule->save();
        
            return redirect()->back()->with('Success', 'Bus Schedule is Successfully Set');
        } else {
            return redirect()->back()->with('error', 'Company Name or Bus Number is Wrong');
        }
        

    
    }
}