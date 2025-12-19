<?php 
    $conn = mysqli_connect("localhost", "root" ,"", "medhope", 3307);

    if (!$conn){
        die("Connection failed: " . mysqli_connect_error());
    }

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password ) {
        die("Passwords do not match.");
    }

    $check_email = $conn->query("SELECT * FROM patients WHERE email='$email'");
    if($check_email->num_rows > 0){
        die("Email already exists.");
        
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO patients (First_name, Last_name, Birth_date, email, Phone_number, gender, password) VALUES ('$first_name', '$last_name', '$date_of_birth', '$email', '$phone_number', '$gender', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
        header("Location: trylogin.html");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>