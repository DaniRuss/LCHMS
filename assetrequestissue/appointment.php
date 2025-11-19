<?php
// Include database connection
include '../db/dbcon.php';

// Function to fetch available appointment slots
function getAvailableAppointments($date) {
    // Perform database query to get available appointment slots for a given date
    // Example: SELECT * FROM appointments WHERE appointment_date = '$date'
    // Execute the query and fetch available appointment slots
    $available_appointments = array(); // Placeholder for fetched appointment slots
    return $available_appointments;
}

// Function to book an appointment
function bookAppointment($patient_name, $date, $time) {
    // Perform validation (e.g., check if the appointment slot is available)
    // Insert appointment details into the database
    // Example: INSERT INTO appointments (patient_name, appointment_date, appointment_time) VALUES ('$patient_name', '$date', '$time')
    // Return true/false based on the success of the operation
    return true; // Placeholder for successful booking
}

// Example usage:

// Fetch available appointment slots for a specific date (e.g., today)
$date = date("Y-m-d"); // Current date
$available_appointments = getAvailableAppointments($date);

// Display available appointment slots

echo "<ul>";
foreach ($available_appointments as $appointment) {
    echo "<li>Date: " . $appointment['appointment_date'] . ", Time: " . $appointment['appointment_time'] . "</li>";
}
echo "</ul>";

// Example of booking an appointment
if (isset($_POST['book_appointment'])) {
    $patient_name = $_POST['patient_name'];
    $selected_date = $_POST['selected_date'];
    $selected_time = $_POST['selected_time'];

    // Attempt to book the appointment
    $booking_result = bookAppointment($patient_name, $selected_date, $selected_time);
    if ($booking_result) {
        echo "<p>Appointment booked successfully!</p>";
    } else {
        echo "<p>Failed to book appointment. Please try again.</p>";
    }
}
?>

<!-- HTML form for booking appointment -->
<form method="post">
    <label for="patient_name">Patient Name:</label>
    <input type="text" id="patient_name" name="patient_name" required><br><br>

    <label for="selected_date">Select Date:</label>
    <input type="date" id="selected_date" name="selected_date" required><br><br>

    <label for="selected_time">Select Time:</label>
    <input type="time" id="selected_time" name="selected_time" required><br><br>

    <input type="submit" name="book_appointment" value="Book Appointment">
</form>
