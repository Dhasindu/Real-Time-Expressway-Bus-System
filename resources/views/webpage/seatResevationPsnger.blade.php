    @extends('layout.pagelayout')
    @section('css')
        @vite(['resources/css/SeatReservationpsnger.css'])
    @endsection
    
    @section('js')
        @vite(['resources/js/SeatReservationPsnger.js'])
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            
                $(document).ready(function() {
                    // Use Blade to output session data into JavaScript
                    var hasSuccess = "{{ session('Success') }}"; 

                    if (hasSuccess) {
                        // If the session flash message exists, show the modal
                        $('#myModal').modal('show');
                    }
                });
        </script>
    @endsection
  
 


@section('content')
<div class="container-fluid mt-1">
        <div class="row">
            <div class="col-md-12 col-lg-12 outer-box">
                <div class="inner-box">
                <p class="text-box">Bus Seat <strong>Reservertion</strong></p>

               

            </div></div>
            <div class="col-sm-10 col-md-10 col-lg-6 main-img-box mt-5 carousel-slider" style="border: px solid black;">
                           
                        <div id="demo" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item  active">
                                    <img src="{{asset('images/dasindu.jpg')}}" alt="Los Angeles" class="d-block w-100">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{asset('images/bus1.png')}}" alt="Chicago" class="d-block w-100">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{asset('images/bus6.png')}}" alt="New York" class="d-block w-100">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{asset('images/bus.png')}}" alt="New York" class="d-block w-100">
                                </div>
                            </div>
                        </div>
            </div>
                    
                
            
            <div class="col-sm-12 col-md-12 col-lg-6 form-box-outer" style="border: px solid black;">
            @if (session('error'))
                    <div class="alert alert-danger error-session"  id="errornote">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('Successs'))
                    <div class="alert alert-success "  id="errornote">
                        {{ session('Successs') }}
                    </div>
                @endif
                <div class="form-box">
                    <h4 class="fw-bold"> Reserve Your Seat!</h4>
                    <form action="{{route('web.seatReservationstore')}}" method="POST"  >
                        @csrf
                        <div class="row box-row">
                            <div class="col-md-6 mb-3">
                                <label for="fromLocation" class="form-label fw-bold">From :</label>
                                <select class="form-select   @error('depatureplc') is-invalid @enderror" id="fromLocation" name="depatureplc"  value="{{ old('depatureplc') }}"  style="border: 2px solid black;" >
                                    <option selected disabled>Select a location</option>
                                    @foreach ($seatReservations as $arrival )
                                           <option value="{{$arrival->Destination}}">{{$arrival->Destination}}</option>
                                    @endforeach
                                </select>
                                @error('depatureplc')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="toLocation" class="form-label fw-bold">To :</label>
                                <select class="form-select @error('arravelplc') is-invalid @enderror" id="toLocation" name="arravelplc" value="{{ old('arravelplc') }}"  style="border: 2px solid black;">
                                    <option selected disabled>Select a location</option>
                                    @foreach ($seatReservations as $arrival )
                                           <option value="{{$arrival->Destination}}">{{$arrival->Destination}}</option>
                                    @endforeach
                                </select>
                                @error('arravelplc')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                        </div>
            
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="noS " class="fw-bold">No. of Seats</label>
                                <input type="text" id="noS" class="form-control @error('NoofSeats') is-invalid @enderror" name="NoofSeats"  placeholder="maximun seat 5" style="border: 2px solid black;">
                                @error('NoofSeats')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date " class="fw-bold">Booking Date</label>
                                <input type="date" id="date" class="form-control @error('bookdate') is-invalid @enderror" name="bookdate" style="border: 2px solid black;">
                                @error('bookdate')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-2 pb-2 " id="SeatPrices">
                                <div class="row ">
                                 <div class="col-md-4 ">
                                     <label for="TktPrice" class="form-label fw-bold">Ticket Price :</label>
                                         <input type="text" class="form-control dropoutline" id="TktPrice" name="TicktPrice" placeholder="Tkt-Price"  value="" style="border: 2px solid black;" readonly>
                                         
                                 </div>
                                 <div class="col-md-7">
                                         <label for="SeatPrice" class="form-label fw-bold">Total Price :</label>
                                         <input type="text" class="form-control dropoutline" id="SeatPrice" name="seatprice" value="0.0" style="border: 2px solid black;" readonly>
                                         
                                 </div>
                                </div>
                             </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>

    </div>
    <div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Reservation Successful </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <img src="{{asset('images/booking-sucCopy.png')}}" alt="">
        <div class="modal-text">Seat Reservation Successful</div>
        <div class="seat-details mt-3"><span id="maintext">Seat Reserved Code</span>
            <span>{{session('Success')}}</span>
        </div>
        <p id="warm-text">
            *code Use When you make on Ticket Payment<br>
            *code will be valid for given Date
        </p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" onclick="backtopage()" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<Script>
        function showdiv(){
            document.getElementById('errornote').style.display="block";
        } 
        setTimeout("showdiv()",-1);

        function hidediv(){
            document.getElementById('errornote').style.display="none";
        }
        setTimeout("hidediv()",10000);
  

        function backtopage(){
    window.location.href = "{{ route('passenger.dashboard') }}";
}
    </Script>
   
      
@endsection