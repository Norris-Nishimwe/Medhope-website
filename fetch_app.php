<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "medhope", 3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch appointment + doctor + patient info
$sql = "
    SELECT 
        appointments.appointment_ID,
        appointments.appointment_date,
        appointments.status,

        CONCAT(doctors.First_name,' ', doctors.Last_name) AS doctor_name,
        doctors.Specialization,

        CONCAT(patients.First_name,' ', patients.Last_name) AS patient_name
    FROM appointments
    JOIN doctors ON appointments.doctor_ID = doctors.Doctor_ID
    JOIN patients ON appointments.patient_ID = patients.patient_ID
    ORDER BY appointments.appointment_date ASC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointment List</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: auto;
            margin-top: 30px;
        }
        table, th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
        .back-box {
            text-align: center;
            margin-top: 30px;
        }
        .back-btn {
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        }
        .back-btn:hover {
            background: #1e40af;
        }
    </style>
</head>

<body>
<script>
    function alertNoAppointments() {
        alert("No appointments found.");
    }
</script>

<h2>All Appointments</h2>

<table>
    <tr>
        <th>Appointment ID</th>
        <th>Doctor</th>
        <th>Specialization</th>
        <th>Patient</th>
        <th>Appointment Date</th>
        <th>Status</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['appointment_ID']; ?></td>
            <td><?= $row['doctor_name']; ?></td>
            <td><?= $row['Specialization']; ?></td>
            <td><?= $row['patient_name']; ?></td>
            <td><?= $row['appointment_date']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <script>
            alertNoAppointments();
        </script>
        <!-- <tr><td colspan="6" style="text-align:center;">No appointments found.</td></tr> -->
    <?php endif; ?>
</table>

<!-- Back to Admin Dashboard Button -->
<div class="back-box">
    <a href="home_admin.html" class="back-btn">← Back to Admin Dashboard</a>
</div>

</body>
</html>
