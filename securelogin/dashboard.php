<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: public/login.html");
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #11998e, #38ef7d);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .dashboard {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 15px rgba(0,0,0,0.2);
      text-align: center;
      width: 400px;
    }
    h1 {
      color: #333;
    }
    p {
      font-size: 18px;
      margin: 15px 0;
    }
    a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #38ef7d;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
    }
    a:hover {
      background: #2ecc71;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?> 🎉</h1>
    <p>You have successfully logged in.</p>
    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
