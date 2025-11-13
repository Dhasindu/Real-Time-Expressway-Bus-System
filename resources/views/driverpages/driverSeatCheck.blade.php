@extends('layout.pagelayout')
    @section('css')
        @vite(['resources/css/SeatCheck.css'])
    @endsection

    @section('js')
         @vite(['resources/js/setpaymentcheck.js']) 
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
                <div class="col-11 col-sm-11 col-md-11 col-lg-11 m-4">
                    <div class="row ">
                        <form>
                            <div class="row">
                              <div class="col col-md-5 d-flex">
                                <label for="busno" class="fw-bold">Schedule Code:</label>
                                <input type="text" class="form-control" placeholder="Enter Seat Schedule Code" id="schedulecod" value="" name="schedulecode" style="border:2px solid black;">
                              </div>
                              <div class="col col-md-3">
                                
                              </div>
                            </div>
                          </form>
                        <div>
                            <hr>
                        </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                         <div class="col-1">
                            <button class="seat buttonseat seatcolor"  name="btn-seat" value="1">1</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat seatcolor"  name="btn-seat" value="2">2</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat seatcolor"  name="btn-seat" value="3">3</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat seatcolor" name="btn-seat" value="4">4</button>
                        </div>
                        <div class="col-1">
                            <button class="seat buttonseat seatcolor"  name="btn-seat" value="5">5</button>
                        </div>
                        
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="6">6</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="7">7</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="8">8</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="9">9</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="10">10</button>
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
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="11">11</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="12">12</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="13">13</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="14">14</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="15">15</button>
                        </div>
                        
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="16">16</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="17">17</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="18">18</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="19">19</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="20">20</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="21">21</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="22">22</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="23">23</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="24">24</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="25">25</button>
                        </div>
                        
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="26">26</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="27">27</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="28">28</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="29">29</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="30">30</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="1">31</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="1">32</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="1">33</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="1">34</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="1">35</button>
                        </div>
                       
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="36">36</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="37">37</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="38">38</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="39">39</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="40">40</button>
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
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="41">41</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat"  name="btn-seat" value="42">42</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="43">43</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="44">44</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="45">45</button>
                        </div>
                      
                       
                    </div>
                    <div class="col-md-1 seatbox" style="border: px solid black;">
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="46">46</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="47">47</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat " name="btn-seat" value="48">48</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="49">49</button>
                        </div>
                        <div class="col-1">
                            <button class="seat seatcolor buttonseat" name="btn-seat" value="50">50</button>
                        </div>
                        
                       
                    </div>
                   
                    
                   
                   
                  </div>
                   <!-- horizontal line -->
                 <div>
                    <hr>
                </div>
                <div class="text-seat">
                    <div class="seat-container">
                    
                    <h3 class="fw-bold">Available Seat :</h3>
                        <div class="col-1  ">
                            <button class=" sub-seat bg-success p-2">Paid</button>
                        </div>
                        <div class="col-1  ">
                            <button class=" sub-seat bg-danger p-2" >Non paid</button>
                        </div>
                        
                        
                    </div>
                </div>
                 <br>
                <button id="refreshSeats" class="btn btn-primary btnrefresh">Refresh Seats</button>
                <a  class="btn btn-primary" onclick="backtopage();" style="float: right;">Back</a>
                
            </div>

     
        </div>
        
    </div>
    </div>
     
   <script>
    
    function backtopage(){
    window.location.href = "{{ route('driver.dashboard') }}";
}
   </script>

@endsection