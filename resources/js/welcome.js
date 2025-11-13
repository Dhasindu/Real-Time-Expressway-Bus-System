// Function to update a count displayed in elements with the class "num"
const countupdate = (i) => {
    // Get all elements with class name "num"
    var item = document.getElementsByClassName("num");
    
    // Retrieve the numeric value stored in the "data-value" attribute of the current item
    const value = parseInt(item[i].dataset.value);

    // Calculate the increment step based on the value (1/2000th of the value)
    const increment = Math.ceil(value / 2000);

    // Initialize the starting count to 0
    var iniValue = 0;

    // If the current index (i) is 0
    if (i == 0) {
        // Create an interval to gradually increase the count
        const increaseCount = setInterval(() => {
            iniValue += increment;
            
            // If the initial value exceeds the target value, set the final value and stop the interval
            if (iniValue > value) {
                item[i].innerText = `${value}+`; // Display the final value followed by a "+"
                clearInterval(increaseCount); // Stop the interval
                return;
            }

            // Otherwise, update the displayed count incrementally
            item[i].innerText = `${iniValue}+`;
        });
    }
    // If the current index (i) is 1
    else if (i == 1) {
        // Same logic as above, but for percentages
        const increaseCount = setInterval(() => {
            iniValue += increment;

            // Stop the interval when the initial value exceeds the target
            if (iniValue > value) {
                item[i].innerText = `${value}%`; // Display the value with a "%" symbol
                clearInterval(increaseCount);
                return;
            }

            // Otherwise, update the count with percentage format
            item[i].innerText = `${iniValue}%`;
        });
    }
};

// Loop through the elements (limited to 2 in this case)
for (var i = 0; i < 1; i++) {
    // Update the first count
    countupdate(i);
    // Update the second count (i + 1)
    countupdate(i + 1);
}
