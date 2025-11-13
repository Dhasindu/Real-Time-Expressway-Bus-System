@extends('layout.dashboardlayout')
  @section('css')
    @vite(['resources/css/drivedashboard.css'])
  @endsection
  
  @section('js')
  @vite(['resources/js/dashboard.js'])

  @endsection

@section('content')
    @section('sidebar1')
    <a href="{{Route('driver.ShowSetSchedule')}}" class="nav-link">
        <i class="bx bx-bar-chart-alt-2 icon"></i>
        <span class="link-text">Set Bus Seat Schedule</span>
    </a>
    @endsection

        @section('sidebar2')
        <a href="#" class="nav-link">
            <i class="bx bx-pie-chart-alt-2 icon"></i>
            <span class="link-text">Update Bus schedule</span>
        </a>
        @endsection


        @section('sidebar3')
        <a href="{{route('drive.seatcheckdetials')}}" class="nav-link">
            <i class="bx bx-home-alt icon"></i>
            <span class="link-text">Live Payment Check</span>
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

         @section('usernameside')
         {{$Uname}}
         @endsection

        @section('Usertype')
            Driver 
         @endsection

        @section('bodycontent')
        <div class="row">
    <div class="col-12 col-sm-12 col-md-7">
        <!-- Payment History Section -->
        <div class="mt-4 payment-history">
            <div class="table-heading">Seat Schedules</div>
            <div class="table-scroll">
                <table id="reservationTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Schedule Date</th>
                            <th>Schedule Status</th>
                            <th>StartLocation</th>
                            <th>End Location</th>
                            <th>Company Name</th>
                            <th>BusCode</th>
                            <th>Schdule code</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                    @if($reservetion->isEmpty())
                        <tr>
                            <td colspan="8" style="text-align: center;">No reservations found for this customer.</td>
                        </tr>
                    @else
                        @foreach ($reservetion as $reserve )
                        <tr>
                            <td>{{$reserve->ScheduleDate}}</td>
                            <td>{{$reserve->ScheduleStatus}}</td>
                            <td>{{$reserve->StartLocation}}</td>
                            <td>{{$reserve->EndLocation}}</td>
                            <td>{{$reserve->Compname}}</td>
                            <td>{{$reserve->BusCode}}</td>
                            <td>{{$reserve->SchduleIdentfycode}}</td>
                            <<td class="d-flex"> <a href="/edit/{{$reserve->ScheduleId}}" class="btn btn-primary btn-sm m-2">Edit</a>
                            <a href="/delete/{{$reserve->ScheduleId}}" class="btn btn-danger btn-sm m-2">Delete</a></td>
                        </tr>
                        @endforeach
                    @endif
                    </tbody>
                    <tfoot>
                        <tr>
                        <th>Schedule Date</th>
                            <th>Schedule Status</th>
                            <th>StartLocation</th>
                            <th>End Location</th>
                            <th>Company Name</th>
                            <th>BusCode</th>
                            <th>Schdule code</th>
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
            <div class="table-heading">reservation Payments </div>
            <div class="table-scroll">
                <table id="paymentTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Payment Date</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Reservation Code</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                     @if($reservationpay->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center;">No Payment found for this customer.</td>
                        </tr>
                    @else
                        @foreach ($reservationpay as $Pay)
                        <tr >
                            <td>{{$Pay->PaymentDate}}</td>
                            <td>{{$Pay->Amount}}</td>
                            <td>{{$Pay->Pstatus}}</td>
                            <td>{{$Pay->ReservationCode}}</td>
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
                            <th>Reservation Code</th>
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
         