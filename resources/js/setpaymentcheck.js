let currentCode = null;  // To keep track of the current input value
let intervalId = null;   // To store the interval ID
$('#schedulecod').on('input', function() {
    var code = $(this).val();  // Get the value entered in the text box

    console.log("Entered value:", code);

    // If the input value changes, reset the interval
    if (currentCode !== code) {
        clearInterval(intervalId);  // Stop the previous interval if the value has changed
        currentCode = code;         // Update the current code with the new value

        if (code) {
            // Start sending requests every 3 seconds
            intervalId = setInterval(function() {
                sendRequest(code);
            }, 3000);  // 3-second interval
        }
    }
});

// Function to send the AJAX request
function sendRequest(code) {
    console.log("Sending request for code:", code);  // Debugging: Log the code being sent

    $.ajax({
        url: '/PaymentCheck',  // Route to check seat availability
        method: 'get',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'), // Fetch CSRF token from meta tag
            start: code,  // Send the code as part of the data
        },
        success: function(response) {
            console.log(response);  // Debugging: Log the response

            // Assuming the response contains an object of reserved seats
            var reservedSeats = response.reservedSeats;

            // Convert reservedSeats object values to an array
            var reservedSeatNumbers = Object.values(reservedSeats).map(Number); // Ensure all seat numbers are numbers

            // Iterate over all seat buttons and update their colors
            document.querySelectorAll('.buttonseat').forEach(function(button) {
                let seatNumber = parseInt(button.value);  // Get the seat number from button value

                if (reservedSeatNumbers.includes(seatNumber)) {
                    button.style.backgroundColor = 'green';  // Reserved seats are green
                    button.disabled = true;  // Disable reserved seats
                } else {
                    button.style.backgroundColor = 'red';  // Available seats are red
                    button.disabled = false;  // Enable available seats
                }
            });
        },
        error: function(err) {
            console.log('Error:', err);
        }
    });
}
