<?php
    $conn = mysqli_connect("localhost", "root", "", "medhope", 3307);

    if(!$conn){
        die("connection failed!"). mysqli_connect_error();
    }

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];
    $specialization = $_POST['specialization'];


    $check_email = $conn->query("SELECT * FROM doctors WHERE email='$email'");
    if($check_email->num_rows > 0){
        die("Email already exists.");
    }

    $sql = "INSERT INTO doctors (First_name, Last_name, Birth_date, email, phone_number, gender, Specialization) VALUES ('$first_name', '$last_name', '$birth_date', '$email', '$phone_number', '$gender', '$specialization')";

    if (mysqli_query($conn, $sql)) {
        echo "<div style='font-family: Arial, sans-serif; background: #dbeafe; padding: 20px; border-radius: 8px; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>
            <h2 style='color: #1e3a8a;'>Appointment Booked Successfully!</h2>
            <p style='color: #1e3a8a;'>Your appointment has been scheduled. We look forward to seeing you!</p>
            <button onclick=\"window.location.href='home_admin.html'\" style='background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>Go to Home</button>
          </div>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);

?>