<script>
    function alertNoAccount() {
        alert("No account found with this email!");
    }
    function alertPasswordsDoNotMatch() {
        alert("Passwords do not match.");
    }
</script>
<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "medhope", 3307);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role']; 

        if($role =='patient'){
            $sql = "SELECT * FROM patients WHERE email='$email' LIMIT 1";
            $result = $conn->query($sql);
            if ($result->num_rows == 1) {
                
                $row = $result->fetch_assoc();
                $hashed_password = $row['password'];

                // ------------------
                // VERIFY PASSWORD
                // ------------------
                if (password_verify($password, $hashed_password)) {

                    $_SESSION['patient_ID'] = $row['patient_ID'];
                    $_SESSION['First_name']  = $row['First_name'];
                    $_SESSION['email']      = $row['email'];

                    header("Location: home_user.php");
                    exit();
                } else {
                    echo"<script>alertPasswordsDoNotMatch();window.location.href = 'trylogin.html';</script>";
                }

            }else {
                echo"<script>alertNoAccount();window.location.href = 'trylogin.html';</script>";
            }
        } elseif ($role == 'admin') {
            $sql = "SELECT * FROM admins WHERE email='$email' LIMIT 1";
            $result = $conn->query($sql);
            if ($result->num_rows == 1) {
                
                $row = $result->fetch_assoc();
                $hashed_password = $row['password'];
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['First_name']  = $row['First_name'];
                $_SESSION['email']      = $row['email'];

                header("Location: home_admin.html");
                exit();
                // } else {
                //     die("Invalid password!");
                // }

            }else {
                echo"<script>alertNoAccount();window.location.href = 'trylogin.html';</script>";
            }
        }
    }
    $conn->close();
?>

