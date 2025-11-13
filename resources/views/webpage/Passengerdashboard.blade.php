@extends('layout.dashboardlayout')

@section('css')
    @vite(['resources/css/dashboard.css'])
@endsection
  
@section('js')
    @vite(['resources/js/dashboard.js'])
@endsection

@section('errorhandling')
@if (session('error'))
            <div class="alert alert-danger error-session"  id="errornote">
                {{ session('error') }}
            </div>
        @endif
        @if (session('Success'))
            <div class="alert alert-success "  id="errornote">
              {{ session('Success') }}
                </div>
    @endif
@endsection
@section('content')
      
    @section('sidebar1')
        <a href="{{ route('web.seatReservationshow') }}" class="nav-link">
            <i class="bx bx-bar-chart-alt-2 icon"></i>
            <span class="link-text">Seat Reservation</span>
        </a>
    @endsection

    @section('sidebar2')
        <a href="#" class="nav-link">
            <i class="bx bx-pie-chart-alt-2 icon"></i>
            <span class="link-text">Bus Schedule</span>
        </a>
    @endsection

    @section('sidebar3')
        <a href="{{ route('web.LivePaymentShow') }}" class="nav-link">
            <i class="bx bx-home-alt icon"></i>
            <span class="link-text">Live Payment</span>
        </a>
    @endsection

    @section('sidebar4')
        <a href="#" class="nav-link">
            <i class="bx bx-cog icon"></i>
            <span class="link-text">Settings</span>
        </a>
    @endsection

    @section('username')
    {{$Uname}}   
    @endsection

    @section('Usertype')
        Passenger 
    @endsection

    @section('bodycontent')
        <!-- Section Start -->
<div class="row">
    <div class="col-12 col-sm-12 col-md-7">
        <!-- Payment History Section -->
        <div class="mt-4 payment-history">
            <div class="table-heading">Seat Reservation</div>
            <div class="table-scroll">
                <table id="reservationTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Reservation Date</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Seats</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if($reservetion->isEmpty())
                        <tr>
                            <td colspan="7" style="text-align: center;">No reservations found for this customer.</td>
                        </tr>
                    @else
                        @foreach ($reservetion as $reserve )
                        <tr>
                            <td>{{$reserve->resveredToDate}}</td>
                            <td>{{$reserve->departure}}</td>
                            <td>{{$reserve->arrival}}</td>
                            <td>{{$reserve->SeatNo}}</td>
                            <td>{{$reserve->AmountPayable}}</td>
                            <td>{{$reserve->ReservationStatus}}</td>
                            <<td class="d-flex"> <a href="/edit/{{$reserve->reservedId}}" class="btn btn-primary btn-sm m-2">Edit</a>
                            <a href="/delete/{{$reserve->reservedId}}" class="btn btn-danger btn-sm m-2">Delete</a></td>
                        </tr>
                        @endforeach
                    @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Reservation Date</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Seats</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-12 col-md-5">
        <!-- Seat History Section -->
        <div class="mt-4 inner-box2 payment-history">
            <div class="table-heading">Payment History</div>
            <div class="table-scroll">
                <table id="paymentTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Payment Date</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                     @if($Payment->isEmpty())
                        <tr>
                            <td colspan="4" style="text-align: center;">No Payment found for this customer.</td>
                        </tr>
                    @else
                        @foreach ($Payment as $Pay)
                        <tr >
                            <td>{{$Pay->PaymentDate}}</td>
                            <td>{{$Pay->Amount}}</td>
                            <td>{{$Pay->Pstatus}}</td>
                            <td class="d-flex"> <a href="/edit/{{$Pay->PaymentId}}" class="btn btn-primary btn-sm m-2">Edit</a>
                        <a href="/delete/{{$Pay->PaymentId}}" class="btn btn-danger btn-sm m-2">Delete</a></td>
                        </tr>
                        @endforeach
                    @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Payment Date</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Section End -->

    @endsection
    <script>
       function showdiv(){
        document.getElementById('errornote').style.display="block";
      } 
      setTimeout("showdiv()",-1);

      function hidediv(){
        document.getElementById('errornote').style.display="none";
      }
      setTimeout("hidediv()",10000);
      
    </script>
@endsection
