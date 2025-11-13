<?php

namespace App\Http\Controllers;

use App\Models\BusDrive;
use App\Models\BusDriveContact;
use App\Models\BusOwner;
use App\Models\BusOwnerContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Passenger;
use App\Models\UserAuthentication;
use App\Models\PassengerContact;
class RegistrationController extends Controller
{
    public function registershow(){
        $ComName=BusOwner::all();
    return view('auth.registration',compact('ComName'));
    }

    public function registervalidation(Request $request){
        $Errormessages = [
            'fullname.required' => 'full name field is required.',
            'fullname.regex' => 'full name should only contain letters and spaces.',
            'fullname.unique' => 'All ready Exsits.',
            'Username.required' => 'username field is required.',
            'Username.unique' => 'username Already Exsit.',
            'emails.required' => 'Email field is required.',
            'emails.unique' => 'Email Already Exsit.',
            'emails.regex' => 'email format is invalid.',
            'contact.digits' => 'contact number must be exactly 10 digits.',
            'passwords.min' => 'password must be at least 8 characters.',
            'compname.required' => 'Company Name field is required.',
            'compname.unique' => 'Company Name Already Exsit.',
            'deptname.required' => 'Company Name field is required.',
            'deptname.unique' => 'Company Name Already Exsit.',
            'nic.size' => 'NIC must have excalty 12 digits.',
            'ownerident.size' => ' Owner register no must have excalty 12 digits.',
            'ownerident.required' => 'Owner register no field is required.',
            'ownerident.unique' => 'All ready Exsit.',

            

        ];

        if($request->input('role') ==='Passenger'){

            $validatedData = $request->validate([
                'fullname' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/','unique:Passenger,FullName'],
                'Username' => ['required', 'string', 'max:25','unique:UserAuthentication,Username'],
                'emails' => ['required', 'string', 'regex:/^[\w\.\-]+@[a-zA-Z\d\-]+\.[a-zA-Z]{2,}$/', 'max:255','unique:Passenger,Email'],
                'contact'=>['required', 'numeric', 'digits:10'],
                'passwords' => ['required', 'string', 'min:8','unique:UserAuthentication,Upassword'],
                
            ],$Errormessages);

               // Create and save the UserAuthentication instance
                $userauth = new UserAuthentication();
                $userauth->Username = $validatedData['Username'];
                $userauth->UserType = $request->input('role');
                $userauth->Upassword = bcrypt($validatedData['passwords']);
                $userauth->save();  // Save the UserAuthentication instance to the database
            
                                // Create and save the Passenger instance
                $passenger = new Passenger();
                $passenger->FullName = $validatedData['fullname'];
                $passenger->Email = $validatedData['emails'];
                $passenger->AuthId = $userauth->AuthId;  // Set the foreign key (AuthId) after saving $userauth
                $passenger->save();  // Save the Passenger instance to the database

                // Create and save the PassengerContact instance
                $PassengerContact = new PassengerContact();
                $PassengerContact->Contact = $validatedData['contact'];
                $PassengerContact->CusId = $passenger->CusId;  // Set the foreign key (CusId) after saving $passenger
                $PassengerContact->save();  // Save the PassengerContact instance to the database
              
                  if($userauth && $passenger && $PassengerContact){
                    return redirect()->route('auth.login')->with('success','Registration Successfull');
                              
                  }
                  else{
                    return redirect()->back()->with('error','Registration Failed');
                  }











        }else if($request->input('role') ==='Owner'){

            $validatedData = $request->validate([
                'fullname' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/' ,'unique:BusOwner,FullName'],
                'Username' => ['required', 'string', 'max:25','unique:UserAuthentication,Username'],
                'emails' => ['required', 'string', 'regex:/^[\w\.\-]+@[a-zA-Z\d\-]+\.[a-zA-Z]{2,}$/', 'max:255' ,'unique:BusOwner,Email'],
                'contact'=>['required', 'numeric', 'digits:10'],
                'passwords' => ['required', 'string', 'min:8' ,'unique:UserAuthentication,Upassword'],
                'compname' => ['required', 'string', 'max:255','unique:BusOwner,CompanyName'],
                'nic' => ['required', 'string', 'size:12','unique:BusOwner,Nic'],
                'ownerident' => ['required', 'max:10','unique:BusOwner,BusRegOwnerCode'],
                
            ],$Errormessages);

                 // Create and save the UserAuthentication instance
                 $userauth = new UserAuthentication();
                 $userauth->Username = $validatedData['Username'];
                 $userauth->UserType = $request->input('role');
                 $userauth->Upassword = bcrypt($validatedData['passwords']);
                 $userauth->save();  // Save the UserAuthentication instance to the database

                $busowner =new BusOwner();
                $busowner->FullName = $request->input('fullname');
                $busowner->Email = $request->input('emails');
                $busowner->Nic=$request->input('nic');
                $busowner->CompanyName=$request->input('compname');
                $busowner->BusRegOwnerCode=$request->input('ownerident');
                $busowner->AuthId=$userauth->AuthId;
                $busowner->save();


               $busownercontact=new BusOwnerContact();
               $busownercontact->Contact=$request->input('contact');
               $busownercontact->OwnerId=$busowner->OwnerId;
               $busownercontact->save();
                



           

                if($userauth && $busowner && $busownercontact){
                    return redirect()->route('auth.login')->with('success','Registration Successfull');
                              
                  }
                  else{
                    return redirect()->back()->with('error','Registration Failed');
                  }











        }
        else if($request->input('role') ==='Driver'){

            $validatedData = $request->validate([
                'fullname' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/','unique:BusDrive,FullName'],
                'Username' => ['required', 'string', 'max:25','unique:UserAuthentication,Username'],
                'emails' => ['required', 'string', 'regex:/^[\w\.\-]+@[a-zA-Z\d\-]+\.[a-zA-Z]{2,}$/', 'max:255','unique:BusDrive,Email'],
                'contact'=>['required', 'numeric', 'digits:10'],
                'passwords' => ['required', 'string', 'min:8','unique:UserAuthentication,Upassword'],
                'deptname'=> ['required', 'string'],
                'driverId'=>['required', 'max:10','unique:BusDrive,DriveIdCode'],

            ],$Errormessages);
           
            // Create and save the UserAuthentication instance
            $userauth = new UserAuthentication();
            $userauth->Username = $validatedData['Username'];
            $userauth->UserType = $request->input('role');
            $userauth->Upassword = bcrypt($validatedData['passwords']);
            $userauth->save();  // Save the UserAuthentication instance to the database

            
             $busdrive =new BusDrive();
             $busdrive->FullName=$request->input('fullname');
             $busdrive->Email=$request->input('emails');
             $busdrive->CompanyName=$request->input('deptname');
             $busdrive->DriveIdCode=$request->input('driverId');
             $busdrive->AuthId=$userauth->AuthId;
             $busdrive->save();
             /* Vehicale id should come  */
             


             $drivecontact=new BusDriveContact();
             $drivecontact->Contact=$request->input('contact');
             $drivecontact->ConductId=$busdrive->ConductId;
             $drivecontact->save();

           
             if($userauth && $busdrive && $drivecontact){
                return redirect()->route('auth.login')->with('success','Registration Successful');
                          
              }
              else{
                return redirect()->back()->with('error','Registration Failed');
              }




        }
        

}

  public function getCompanyName(){
    $ComName=BusOwner::all();
    return view('auth.registration',compact('ComName'));

  }



}
