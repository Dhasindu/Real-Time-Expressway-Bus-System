
/* This check whether Passenger have already resever seats or not */

document.getElementById('userselection').addEventListener('change', function(event) {
    console.log(document.getElementById('userselection'));
// Check if a radio button was clicked
if (event.target.type === 'radio') {
    const uservalue = event.target.value;
    var reseverd= document.getElementById('Srcode');
    console.log(reseverd);
    if (uservalue === 'nonreserved') {
        reseverd.style.display="none";

    
    } else if (uservalue === 'reserved') {
        reseverd.style.display="block"; 
    } 
}
});



/* Use for Seats and Assigning them for text feild boxes */

var buttons = document.querySelectorAll('.seatbox .buttonseat'); // Select all button elements
var inputfield = document.querySelectorAll('div .seatfield');    // Select all input fields




// Function to check whether value exists in the each input fields
function searchForValue(value){
    for(var i=0; i < inputfield.length; i++){
       if(inputfield[i].value == value){
           return true;      
        } 
    }
    return false;
 }

//if value exsits this function remove it
function removeValue(value){
    for(var i=0; i<inputfield.length;i++){
        if(inputfield[i].value == value){
            inputfield[i].value = '';
            break;
        }
    }
}

// Adding event listeners to each button
buttons.forEach(function(button){
    button.addEventListener('click',function(){
      const buttonvalue=button.value;
      var count=0;
      /* condition check number exsit and remove */
      if(searchForValue(buttonvalue)){
          removeValue(buttonvalue);
              
      }
      else{
        /* Add values of button to feild */
          for(var i=0; i<inputfield.length; i++){
            if(inputfield[i].value === ''){
                inputfield[i].value = buttonvalue;
                
                break;
             }
        }
      }
             
    });
});


/* This is used to calculate price of no_of_seat According to user selection  */
document.addEventListener('DOMContentLoaded', function () {
    var selectedSeats = [];

    const ticketPrice = document.getElementById('TktPrice');
    const totPrice = document.getElementById('SeatPrice');

    // Event listener for seat button click
    document.querySelectorAll('.seat').forEach(function(seatBtn) {
        seatBtn.addEventListener('click', function() {
            const seatNo = seatBtn.getAttribute('value');//this get the value of buttons
            
            if (seatBtn.classList.contains('selected')) {//this check whether use has the [.selected] class
                
                seatBtn.classList.remove('selected');//this use to remove [.selected ] class after its selected
                selectedSeats = selectedSeats.filter(s => s !== seatNo);//this used remove value enter to the array
            } else {
                // Select the seat
                seatBtn.classList.add('selected');//use to add selected class to click button
                selectedSeats.push(seatNo);//this use to add value of each button to an a array 
            }

            // Recalculate total price
            calculateTotalPrice();
        });
    });

    // Event listener for ticket price change
    ticketPrice.addEventListener('input', calculateTotalPrice);//this event listner to 

    // Function to calculate the total price
    function calculateTotalPrice() {
        const seatCount = selectedSeats.length;
        const NewticketPrice = parseFloat(ticketPrice.value) || 0;
        const totalPrice = seatCount * NewticketPrice;

        totPrice.value = totalPrice.toFixed(2); // Set the total price
    }
});


/* This use input action */
$('#Busno').on('input', function() {
    var Busnumber = $('#Busno').val();

// Debug log to ensure values are being captured



// Ensure both fields have values before sending the request
if (Busnumber) {
    console.log("Bus Num:", Busnumber);
    $.ajax({
        url: '/livePayment',  // Define the route for fetching price
        method: 'post',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'), // Fetch CSRF token from meta tag
            code: Busnumber,
            
            
        },
        success: function(response) {
            // Update the ticket price field with the retrieved value
            console.log("Success! BusNumber:", response.ScheduleCode);
            $('#paycode').val(response.ScheduleCode);
        },
        error: function(err) {
            var scheduleCode=' ';
            $('#paycode').val(scheduleCode);
            
        }
    });
}
});


/* on change action */

$('#fromLocation, #toLocation').on('change', function() {
    var fromLocation = $('#fromLocation').val();
    var  toLocation = $('#toLocation').val();
// Debug log to ensure values are being captured



// Ensure both fields have values before sending the request
if (fromLocation && toLocation) {
    console.log("From:", fromLocation, "To:", toLocation);
    $.ajax({
        url: '/livePayment',  // Define the route for fetching price
        method: 'post',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'), // Fetch CSRF token from meta tag
            start: fromLocation,
            stop: toLocation
            
        },
        success: function(response) {
            // Update the ticket price field with the retrieved value
            console.log("Success! Ticket Price:", response.ticket_price);
            $('#TktPrice').val(response.ticket_price);
        },
        error: function(err) {
            console.log('Error:', err);
        }
    });
}
});
