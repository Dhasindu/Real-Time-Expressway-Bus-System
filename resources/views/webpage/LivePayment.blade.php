@extends('layout.pagelayout')
  @section('css')
    @vite(['resources/css/livepayment.css'])
  @endsection
  
  @section('js')
    @vite(['resources/js/livepayment.js'])
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  @endsection

  @section('content')
  <div class="container-fluid mt-1">
        <div class="row">
            <!-- Bus heading -->
            <div class="col-md-12 col-lg-12 outer-box">
                <div class="inner-box">
                    <p class="text-box">Live Seat <strong>Payment</strong></p>
                </div>
            </div>
           <!-- Bus Booking strucutre -->
            
         <div class="row seatinnerbox">
                <div class="col-sm-11 col-md-11 col-lg-11 m-5">
                    <div class="row ">
                        
                        <div>
                            <hr>
                        </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                         <div class="col-1">
                            <button class="seat buttonseat purple"  name="btn-seat" value="1">1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat purple"  name="btn-seat" value="2">2</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat blue"  name="btn-seat" value="3">3</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat purple" name="btn-seat" value="4">4</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat purple"  name="btn-seat" value="5">5</button>
                        </div>
                        
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="6">6</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="7">7</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="8">8</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="9">9</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="10">10</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat  seathide" >1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide" >1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide">1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide" >1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide">1</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="11">11</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="12">12</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="13">13</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="14">14</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="15">15</button>
                        </div>
                        
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="16">16</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="17">17</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="18">18</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="19">19</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="20">20</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="21">21</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="22">22</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="23">23</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="24">24</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="25">25</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="26">26</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="27">27</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="28">28</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="29">29</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="30">30</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="1">31</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="1">32</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="1">33</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="1">34</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="1">35</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="36">36</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="37">37</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat"  name="btn-seat" value="38">38</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="39">39</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="40">40</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat  seathide"   value="0">0</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide"   value="0">0</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide"   value="0">0</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide"   value="0">0</button>
                        </div>
                        <div class="col-1">
                            <button class="seat  seathide"   value="0">0</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="41">41</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat"  name="btn-seat" value="42">42</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat" name="btn-seat" value="43">43</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="44">44</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="45">45</button>
                        </div>
                      
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="46">46</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="47">47</button>
                        </div>
                        <div class="col-1">
                            <button class="seat blue buttonseat " name="btn-seat" value="48">48</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="49">49</button>
                        </div>
                        <div class="col-1">
                            <button class="seat purple buttonseat" name="btn-seat" value="50">50</button>
                        </div>
                        
                       
                    </div>
                   
                    
                   
                   
                  </div>
                   <!-- horizontal line -->
                 <div>
                    <hr>
                </div>

                <div class="text-seat">
                    <div class="seat-container">
                    
                    <h3 class="fw-bold">Choose a Seat :</h3>
                        <div class="col-1 seat-sub-container ">
                            <button class=" sub-seat bg-success p-2">Resev</button>
                        </div>
                        <div class="col-1 seat-sub-container ">
                            <button class=" sub-seat bg-danger p-2" >Block</button>
                        </div>
                        <div class="col-1 seat-sub-container ">
                            <button class="sub-seat blue p-2">Mid Seat</button>
                        </div>
                        <div class="col-1 seat-sub-container ">
                            <button class="sub-seat purple p-2">Side Seat</button>
                        </div>
                    </div>
                </div>
            </div>

     
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12" style="border: px solid black;">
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
                    <h4 class="fw-bold"> Reserve Your Seat!</h4>
                    <form action="{{route('web.LivePaymentdetails')}}" method="post">
                      @csrf
                        <div class="row box-row">
                            <!-- from -->
                            <div class="col-md-4 ">
                                <label for="fromLocation" class="form-label fw-bold ">From :</label>
                                <select class=" form-control dropoutline @error('fromlocation') is-invalid @enderror"  value="{{ old('fromlocation') }}"  id="fromLocation" name="fromlocation">
                                    <option selected disabled>Select a location</option>
                                    @foreach ($seatReservations as $arrival )
                                           <option value="{{$arrival->Destination}}">{{$arrival->Destination}}</option>
                                    @endforeach
                                   
                                </select>
                                @error('fromlocation')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            <!-- to -->
                            <div class="col-md-4 mb-4">
                                <label for="toLocation" class="form-label fw-bold">To :</label>
                                <select class=" form-control dropoutline @error('tolocation') is-invalid @enderror"  value="{{ old('tolocation') }}" id="toLocation" name="tolocation">
                                    <option selected disabled>Select a location</option>
                                    @foreach ($seatReservations as $arrival )
                                           <option value="{{$arrival->Destination}}">{{$arrival->Destination}}</option>
                                    @endforeach
                                </select>
                                @error('tolocation')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            <!-- Bus Number -->
                            <div class="col-md-4 mb-4">
                              <label for="Busno" class="form-label fw-bold">Bus Number :</label>
                                <input type="text"  class=" form-control dropoutline  @error('busno') is-invalid @enderror"  value="{{ old('busno') }}"  id="Busno" name="busno" placeholder="Bus Identification Number">
                                @error('busno')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>

                        </div>
            
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="paycode" class="form-label fw-bold">Payment Schedule Code :</label>
                                <input type="text"  class=" form-control dropoutline  @error('PayCode') is-invalid @enderror"  value="{{ old('PayCode') }}"  id="paycode" name="PayCode" placeholder="Schedule Code" readonly>
                                @error('PayCode')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-4">
                                <label for="Seatselection" class="form-label fw-bold">Selected Seats No :</label>
                                <div class="d-flex gap-2 ml-1 ">
                                    <input type="text" class="seatfield" name="seat01" placeholder="S01" readonly>
                                    <input type="text" class="seatfield" name="seat02" placeholder="S02" readonly>
                                    <input type="text" class="seatfield" name="seat03" placeholder="S03" readonly>
                                    <input type="text" class="seatfield" name="seat04" placeholder="S04" readonly>
                                    <input type="text" class="seatfield" name="seat05" placeholder="S05" readonly>
                                </div>
                            </div>
                            <div class=" col-md-4 mt-4 " id="userselection">
                                <label class=" fw-bold ">Seat Type: </label>
                                <div class="form-check form-check-inline m-2">
                                    <input type="radio" class="form-check-input" id="Noresevers" name="resever" value="nonreserved" checked>
                                    <label class="form-check-label fw-bold" for="Noresevers">Non-Reserved </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" class="form-check-input" id="Rserved" name="resever" value="reserved">
                                    <label class="form-check-label fw-bold" for="Rserved">Reserved </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-2 pb-2 " id="SeatPrices">
                               <div class="row ">
                                <div class="col-md-4 ">
                                    <label for="TktPrice" class="form-label fw-bold">Ticket Price :</label>
                                        <input type="text" class="form-control dropoutline" id="TktPrice" name="TicktPrice" placeholder="Tkt-Price"  value="0.0" >
                                        
                                </div>
                                <div class="col-md-8">
                                        <label for="SeatPrice" class="form-label fw-bold">Total Price :</label>
                                        <input type="text" class="form-control dropoutline @error('seatprice') is-invalid @enderror"  value="{{ old('seatprice') }}" id="SeatPrice" name="seatprice"  placeholder="Total Price of Seat" readonly>
                                        @error('seatprice')
                                        <span class="invalid-feedback">
                                            <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                        </span>
                                @enderror
                                </div>
                               </div>
                            </div>
                            <div class="col-md-4  " id="Srcode">
                                <div class="form-outline  ">
                                    <label for="srcode" class="form-label fw-bold">Seat Reserve Code:</label>
                                    <input type="text" class="form-control dropoutline" id="srcode" name="seatcoderes" placeholder="-- resevered reference no --">
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                        <form action="{{ route('web.LivePaymentdetails') }}" method="POST">
                                @csrf
                                <input type="hidden" name="amount" value="27000">
                                <script
                                    src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                                    data-key="{{ env('STRIPE_KEY') }}"
                                    data-amount="27000"
                                    data-name="Pay Now"
                                    data-description="Complete your payment"
                                    data-locale="auto"
                                    data-currency="lkr">
                                </script>
                            </form>
                            <a  class="btn btn-primary" onclick="backtopage();" style="float: right;">Back</a>
                        </div>
                    </form>
              </div>
            </div>

            <!--  -->
            <div class="col-sm-12 col-md-12 col-lg-6 form-box-outer" style="border: px solid black;">
                
                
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