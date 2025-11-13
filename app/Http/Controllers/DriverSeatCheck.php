<?php

namespace App\Http\Controllers;
use App\Models\SeatTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DriverSeatCheck extends Controller
{

   

    public function ShowDriverSeatDetails(Request $request)
    {
        $reservedSeats = [];
        $schdulecode=$request->input('start');

        // Loop through Seat01 to Seat05 and check for paid seats
        for ($i = 1; $i <= 5; $i++) {
            $column = 'Seat0' . $i;  // Dynamically generate column names like Seat01, Seat02, etc.

            // Query all seats where status is 'Paid' for each seat column
            $seats = SeatTable::whereNotNull($column)  // Ensure that the seat column is not NULL
                        ->where('seatStatus', 'Paid')
                        ->where('paycode', $schdulecode)   // Check that the seatStatus is 'Paid'
                        ->pluck($column)  // Get the seat numbers from the column
                        ->toArray();

            // Merge the results into the reservedSeats array
            $reservedSeats = array_merge($reservedSeats, $seats);
        }
        $reservedSeats = array_unique($reservedSeats);

        // Check if this is an AJAX request
        if ($request->ajax()) {
            if (!empty($reservedSeats)) {
                // Return JSON response for AJAX calls
                return response()->json(['reservedSeats' => $reservedSeats]);
            } else {
                // Log info if no reserved seats are found (optional)
                Log::info('No reserved seats found.');
                return response()->json(['reservedSeats' => []]);  // Return empty array if no seats
            }
        }

        // Return the view for normal non-AJAX requests
        return view('driverpages.driverSeatCheck');
    }


  

}
