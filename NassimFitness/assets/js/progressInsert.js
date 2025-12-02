// Function to check time and show the alert at 18:15
function checkTimeAndAlert() {
    const currentTime = new Date();
    const hours = currentTime.getHours();
    const minutes = currentTime.getMinutes();
    console.log(hours, minutes);

    // Check if it's 18:15
    if (hours === 22 && minutes === 0) {
        // Show the alert at 18:15
        showProgressAlert();
    } else {
        // Calculate time until 18:15 (in milliseconds)
        const targetTime = new Date();
        targetTime.setHours(22, 0, 0, 0); // Set target time to 18:15
        const timeRemaining = targetTime - currentTime;

        // Set a timer to alert at 18:15
        setTimeout(showProgressAlert, timeRemaining);
    }
}

// Function to show the alert and redirect to the progress page
function showProgressAlert() {
    console.log('executed');

    // Display a simple alert and let the user click "OK"
    const userConfirmed = window.confirm("Time to Log Your Progress! Click OK to log your daily workout and calories!");

    // If the user clicks OK, redirect to the progress page
    if (userConfirmed) {
        window.location.href = "progress_insert.php"; // Redirect to your progress page
    }
}

// Run the checkTimeAndAlert function every minute
setInterval(checkTimeAndAlert, 60000); // Every minute (60000 milliseconds)
