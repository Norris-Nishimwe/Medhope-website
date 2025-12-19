<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "medhope", 3307);
    if(!$conn){
        die("Unable to connect to server;(").mysqli_connect_error();
    }

    $First_name = $_POST['First_name'];
    $Last_name = $_POST['Last_name'];
    $email = $_POST['Email'];
    $Password = 'medhope123';
    $hashed_password= password_hash($Password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admins(First_name, Last_name, email, password) VALUES('$First_name', '$Last_name', '$email', '$hashed_password')";
    if (mysqli_query($conn, $sql)){
        echo "New admin record created successfully";
    } else {
        echo "Error: " . mysqli_error($conn);

    }
?>