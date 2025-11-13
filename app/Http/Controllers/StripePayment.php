<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripePayment extends Controller
{
    function payment(){
        return redirect()->route('');
    }
}
