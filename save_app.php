<script>
    function alertavailability() {
        alert("You already have an appointment with this doctor on this date.");
    }
</script>
<?php
session_start();
$conn = new mysqli("localhost", "root", "", "medhope", 3307);

// Make sure user is logged in
if (!isset($_SESSION['patient_ID'])) {
    die("You must log in first.");
}
if ($_POST['appointment_date'] < date('Y-m-d')) {
    echo "THE DATE YOU CHOSE IS IN THE PAST!";
    exit;
}

// Get form data
$patient_id       = $_SESSION['patient_ID'];
$doctor_id        = $_POST['Doctor_ID'];
$appointment_date = $_POST['appointment_date'];
$status           = "active"; // Default status

// Optional: Check if patient already has an appointment with this doctor on the same day
$check = $conn->query("
    SELECT * FROM appointments
    WHERE patient_id = '$patient_id' 
      AND doctor_id = '$doctor_id' 
      AND appointment_date = '$appointment_date'
");


if ($check->num_rows > 0) {
    echo "<script>alertavailability();window.location.href = 'book.php';</script>";
}

// Insert appointment
$sql = "
    INSERT INTO appointments (doctor_ID, patient_ID, appointment_date, status)
    VALUES ('$doctor_id', '$patient_id', '$appointment_date', '$status')
";

if ($conn->query($sql) === TRUE) {
    echo "<div style='font-family: Arial, sans-serif; background: #dbeafe; padding: 20px; border-radius: 8px; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>
            <h2 style='color: #1e3a8a;'>Appointment Booked Successfully!</h2>
            <p style='color: #1e3a8a;'>Your appointment has been scheduled. We look forward to seeing you!</p>
            <button onclick=\"window.location.href='home_user.php'\" style='background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>Go to Home</button>
          </div>";
    echo "<a href='book_appointment.php'>Book another appointment</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
