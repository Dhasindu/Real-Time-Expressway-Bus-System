@extends('layout.pagelayout')
    @section('css')
        @vite(['resources/css/setSchdule.css'])
    @endsection
    
  @section('js')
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
                <p class="text-box">Set Live Seat <strong>Reservertion</strong></p>
            </div class="col-sm-10 col-md-10 col-lg-6 main-img-box mt-5">
               <div>
                   
               </div>
           </div>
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
                @if (session('Success'))
                    <div class="alert alert-success "  id="errornote">
                        {{ session('Success') }}
                    </div>
                @endif
                <div class="form-box">
                    <h4 class="fw-bold form-title"> Set Seat Reservation Schedule !</h4>
                    <form action="{{route('driver.DetailsSchedule')}}" method="post">
                        @csrf
                        <div class="row box-row">
                            <div class="col-md-6">
                                <label for="fromLocation" class="form-label fw-bold">Start Location:</label>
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
                            <div class="col-md-6 mb-4">
                                <label for="toLocation" class="form-label fw-bold">End Location :</label>
                                <select class="form-select form-control @error('arravelplc') is-invalid @enderror" id="toLocation" name="arravelplc" value="{{ old('arravelplc') }}"  style="border: 2px solid black;">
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
                                <label for="compname" class="form-label fw-bold">Company Name :</label>
                                <select class="form-select @error('Compname') is-invalid @enderror" id="compname" name="Compname" value="{{ old('Compname') }}"  style="border: 2px solid black;">
                                    <option selected disabled>Select a location</option>
                                    @foreach ($compname as $CompanyName )
                                            <option value="{{$CompanyName->CompanyName}}">{{$CompanyName->CompanyName}}</option>
                                    @endforeach
                                </select>
                                @error('Compname')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                           </div>
                            <div class="col-md-6 mb-3 pb-2">
                                <label for="date " class="fw-bold">Scheduling Date :</label>
                                <input type="text" id="date" class="form-control  mt-2   @error('schduledate') is-invalid @enderror" name="schduledate"  value="{{$currentDate}}" style="border: 2px solid black;" readonly >
                                @error('schduledate')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                           
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-2 pb-2 " id="">
                                 <div class="col-md-12 ">
                                         <label for="busnumber" class="form-label fw-bold">Bus Number :</label>
                                         <input type="text" class="form-control  @error('busNumber') is-invalid @enderror"  name="busNumber"  value="{{ old('busNumber') }}" placeholder="Bus Registered number" style="border: 2px solid black;">
                                         @error('busNumber')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                 @enderror
                                 </div>
                                
                             </div>
                        </div>
            
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Add Seat Schedule</button>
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
        <h4 class="modal-title">Schedule Set Successfully </h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <img src="{{asset('images/booking-sucCopy.png')}}" alt="">
        <div class="modal-text"> Reservation Schedule Successful</div>
        
        <p id="warm-text">
            *Schedule is for one Trip Only<br>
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
            window.location.href = "{{ route('driver.dashboard') }}";}
    </Script>
@endsection