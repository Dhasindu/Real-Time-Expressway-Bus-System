@extends('layout.sitelayout')
  @section('css')
    @vite(['resources/css/app.css'])
  @endsection


  @section('class')
  radial-gradient
  @endsection
  
  @section('js')
  @vite(['resources/js/app.js'])
  @endsection

@section('content')
@if (session('success'))
    <div class="alert alert-success succssnote" id="errornote">
        {{ session('success') }}
    </div>
@endif

@if (session()->has('error'))
          <div class="alert alert-danger error-session"  id="errornote">
            {{session('error')}}
          </div>
      @endif
<div class=" overflow-hidden  min-vh-100 d-flex align-items-center justify-content-center " >
      <div class="d-flex align-items-center justify-content-center w-100 ">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-4 " >
            <div class="card mb-0">
              <div class="card-body ">
                <a href="./index.html" class="text-nowrap logo-img text-center d-block py-2 w-100">
                  <img src="{{asset('images/buslogo.png')}}" width="110" alt="">
                </a>
                <p class="text-center fw-bold fs-4 login-name">Login to Your Account</p>
                <form action="{{route('auth.loginPost')}}"  enctype="multipart/form-data"  method="post">
                   @csrf
                  <div class="mb-3 input-box" >
                    <label for="uname" class="form-label">Username</label>
                    <span class="mdi mdi-account"></span>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" name="username"   placeholder="Enter UserName">
                    @error('username')
                      <span class="invalid-feedback errorhadle mt-4 " role="alert">
                          <strong class="fs-6 ">{!! $message !!}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="mb-4 input-box">
                    <label for="paswd" class="form-label">Password</label>
                    <span class="mdi mdi-lock" ></span>
                    <input type="password" class="form-control @error('upassword') is-invalid @enderror" name="upassword" id="pasword"  placeholder="Enter Password">
                    <i id="Passwordicon" class="fas fa-eye"></i>
                    @error('upassword')
                      <span class="invalid-feedback errorhadle mt-4  " role="alert">
                          <strong class="fs-6 ">{!! $message !!}</strong>
                      </span>
                    @enderror
                  </div>
                  <div class="mb-4 input-box d-flex justify-content-between">
                    <div class="form-check">
                      <input type="radio" class="form-check-input" id="Conductor" name="role" value="Driver" checked>
                      <label class="form-check-label" for="radio1">Driver </label>
                    </div>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" id="BusOwner" name="role" value="Owner" checked>
                      <label class="form-check-label" for="radio1">Owner </label>
                    </div>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" id="Passenger" name="role" value="Passenger" checked>
                      <label class="form-check-label" for="radio1">Passenger</label>
                    </div>
                    
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox"  name="checkbox" >
                      <label class="form-check-label text-dark" >
                        Remember this Device 
                      </label>
                    </div>
                    <a class="text-primary fw-bold" href="./index.html ">Forgot Password ?</a>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 fs-4 mb-4 rounded-2">Sign In</button>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-6 mb-0 ">Don't have account?</p>
                    <a class="text-primary fw-bold ms-2" href="{{route('auth.register')}}">Create an account</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
