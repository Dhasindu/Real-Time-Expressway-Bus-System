@extends('layout.sitelayout')
@section('css')
    @vite(['resources/css/register.css'])
  @endsection

  
  @section('class')
  radial-gradient
  @endsection

  @section('js')
  @vite(['resources/js/register.js'])

  @endsection



@section('content')
    <section class="backcolor">
        <div class="container py-5  ">
            <div class="row justify-content-center align-items-center mt-4 ">
                <div class="col-12 col-lg-9 col-xl-7 ">
                    <div class="card card-registration mb-3 " style="border-radius: 15px;">
                        <div class="card-body p-4 p-md-4">
                            <h3 class="mb-4 text-center mb-md-3">Registration Form</h3>
                            <form action="{{route('auth.registerPost')}}" method="post">
                              @csrf
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <div class="form-outline">
                                            <label class="form-label fw-bold" for="FullName">Full Name</label>
                                            <input type="text" id="FullName" class="form-control @error('fullname') is-invalid @enderror" name="fullname"  value="{{ old('fullname') }}"  style="border: 2px solid black;" />
                                            @error('fullname')
                                            <span class="invalid-feedback">
                                                <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                            </span>
                                        @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="form-outline">
                                            <label for="username" class="form-label fw-bold">Username</label>
                                            <input type="text" class="form-control @error('Username') is-invalid @enderror" id="username" name="Username" value="{{ old('Username') }}" style="border: 2px solid black;"/>
                                            @error('Username')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4 d-flex align-items-center">
                                        <div class="form-outline w-100">
                                            <label class="form-label fw-bold" for="number">Phone Number</label>
                                            <input type="tel" id="number" name="contact" class="form-control @error('contact') is-invalid @enderror" value="{{ old('contact') }}"  style="border: 2px solid black;" />
                                            @error('contact')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                           @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-6  mb-1 " id="userselection">
                                        <h6 class="mb-2 pb-1 fw-bold">Gender: </h6>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="drive" name="role" value="Driver" >
                                            <label class="form-check-label fw-bold" for="radio1">Driver </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="owner" name="role" value="Owner" >
                                            <label class="form-check-label fw-bold" for="radio1">Owner </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="passenger" name="role" value="Passenger" checked>
                                            <label class="form-check-label fw-bold" for="radio1">Passenger</label>
                                        </div>
                                    </div>
                                </div>
 
                                <div class="row">
                                    <div class="col-md-6 mb-1 pb-2">
                                        <div class="form-outline">
                                            <label class="form-label fw-bold" for="password">Password</label>
                                            <input type="password" id="password" name="passwords" class="form-control @error('passwords') is-invalid @enderror"  value="{{ old('passwords') }}"  style="border: 2px solid black;" />
                                            @error('passwords')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                           @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-1 pb-2">
                                        <div class="form-outline">
                                             <label class="form-label fw-bold" for="Email">Email</label>
                                            <input type="text" id="Email" name="emails" class="form-control @error('emails') is-invalid @enderror " value="{{ old('emails') }}" style="border: 2px solid black;" />
                                            @error('emails')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                               <!-- Owner feilds -->
                                <div class="row" >
                                    <div class="col-md-6 mb-1" id="ownercolume">
                                        <div class="form-outline">
                                            <label for="owneridentify" class="form-label fw-bold">Owner Registered No</label>
                                            <input type="text" class="form-control @error('ownerident') is-invalid @enderror" id="owneridentify" name="ownerident" value="{{ old('ownerident') }}"  style="border: 2px solid black;"/>
                                            @error('ownerident')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-1 " id="ownercolumenic">
                                        <div class="form-outline">
                                             <label class="form-label fw-bold" for="cardno">NIC No</label>
                                            <input type="text" id="cardno" name="nic" class="form-control @error('nic') is-invalid @enderror "  value="{{ old('nic') }}"  style="border: 2px solid black;" />
                                            @error('nic')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row" >
                                    <div class="col-md-12 mb-1" id="ownercompany">
                                        <div class="form-outline">
                                            <label for="compyname" class="form-label fw-bold">Company Name</label>
                                            <input type="text" class="form-control @error('compname') is-invalid @enderror" id="compyname" name="compname" value="{{ old('compname') }}"  style="border: 2px solid black;"/>
                                            @error('compname')
                                                <span class="invalid-feedback">
                                                    <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 <!-- Driver details -->
                                <div class="row" id="drivercolume">
                                    <div class="col-md-6 mb-1 pb-2">
                                        <div class="form-outline">
                                                <label class="form-label fw-bold" for="driveridno">Driver Registered No</label>
                                                <input type="text" id="driveridno" name="driverId" class="form-control @error('driverId') is-invalid @enderror "  value="{{ old('driverId') }}"  style="border: 2px solid black;" />
                                                @error('driverId')
                                                    <span class="invalid-feedback">
                                                        <strong class="fs-6  text-red-500">{!! $message !!}</strong>
                                                    </span>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-1 pb-2">
                                        <label for="bus-select" class="form-label select-label fw-bold">Choose option</label>
                                                <select class="form-select custom-outline" name="deptname" aria-label="Select a subject">
                                                    <option value="1" disabled selected>Choose option</option>
                                                    @foreach ($ComName as $companyName )
                                                    <option value='{{$companyName->CompanyName}}'>{{$companyName->CompanyName}}</option>
                                                    @endforeach
                                                    
                                                </select>
                                        </div>
                                </div>
                                <div class="mt-2">
                                    <input data-mdb-ripple-init class="btn btn-primary btn-lg" type="submit" value="Submit" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection