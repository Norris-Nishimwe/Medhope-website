<?php
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['patient_ID'])) {
    header("Location: trylogin.html");
    exit();
}

$userName = $_SESSION['First_name'];
?>
<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MedHope | Dashboard</title>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #eaf4ff;
      color: #1e3a5f;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: auto;
    }

    .header {
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo-img {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      margin-right: 10px;
    }

    .logo-group {
      display: flex;
      align-items: center;
    }

    .logo-text a {
      text-decoration: none;
      font-size: 22px;
      font-weight: bold;
      color: #1e40af;
    }

    .nav a {
      margin-left: 25px;
      text-decoration: none;
      color: #1e3a5f;
      font-size: 16px;
      font-weight: 500;
      transition: 0.3s;
    }

    .nav a:hover {
      color: #2563eb;
    }

    .hero {
      background: linear-gradient(to bottom right, #60a5fa, #2563eb);
      padding: 70px 0;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      align-items: center;
      gap: 40px;
    }

    .hero-text h1 {
      font-size: 42px;
      color: #1e3a8a;
      margin-bottom: 15px;
    }

    .hero-text p {
      color: #334155;
      margin-bottom: 25px;
    }

    .btn-primary {
      background: #2563eb;
      padding: 12px 28px;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      box-shadow: 0 6px 16px rgba(37,99,235,0.55);
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #1e40af;
    }

    .hero-img-box {
      background: white;
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .hero-icon {
      font-size: 85px;
      color: #2563eb;
    }

    .footer {
      background-color: white;
      color: #1e3a5f;
      padding: 12px;
      text-align: center;
      font-weight: 500;
      box-shadow: 0 -2px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>

<body>

<header class="header">
  <div class="container header-content">

    <div class="logo-group">
      <img src="logo.png" alt="MedHope Logo" class="logo-img">
      <span class="logo-text">
        <a href="home_user.php">MedHope</a>
      </span>
    </div>

    <nav class="nav">
      <a href="home_user.php">Home</a>
      <a href="book.php">Book Appointment</a>
      <a href="logout.php" style="color:red; font-weight:bold;">Logout</a>
    </nav>

  </div>
</header>

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-text">
      <h1>Welcome, <?php echo htmlspecialchars($userName); ?> 👋</h1>
      <p>Your health is important. Manage your appointments with ease.</p>
      <a href="book.php" class="btn-primary">Book an Appointment</a>
    </div>

    <div class="hero-image">
      <div class="hero-img-box">
        <span class="hero-icon">👨‍⚕️</span>
        <h2>
          “Good to see you today!  
          Your trusted healthcare companion is here.”
        </h2>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  © 2025 MedHope — Connecting You to the Best Doctors
</footer>

</body>
</html>
