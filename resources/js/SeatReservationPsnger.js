var ticketPrice=document.getElementById('TktPrice');
var TotPrice=document.getElementById('SeatPrice');
var Noseats=document.getElementById('noS');
function ticketReservationPrice(){
    if(Noseats.value=='' || ticketPrice.value==''){
        TotPrice.value=0.0;
    }else{
     var tot=0;
     tot=parseInt(Noseats.value)*parseFloat(ticketPrice.value);
     TotPrice.value=tot.toFixed(2);}

}

Noseats.addEventListener('input',ticketReservationPrice);



$('#fromLocation, #toLocation').on('change', function() {
    var fromLocation = $('#fromLocation').val();
     var toLocation = $('#toLocation').val();
// Debug log to ensure values are being captured



// Ensure both fields have values before sending the request
if (fromLocation && toLocation) {
    console.log("From:", fromLocation, "To:", toLocation);
    $.ajax({
        url: '/SeatResever',  // Define the route for fetching price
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


/* On check model when reservation done */



/* Trigger a messge animation */



  