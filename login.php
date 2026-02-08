<?php include("db.php"); session_start(); ?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
 <h2>Login</h2>
 <form method="POST">
 <label>Email:</label>
 <input type="email" name="email" required>
 <label>Password:</label>
 <input type="password" name="password" required>
 <button type="submit" name="login">Login</button>
 </form>
 <p>Don’t have an account? <a href="signup.php">Sign Up</a></p>
</div>

<?php
if (isset($_POST['login'])) {
 $email = $_POST['email'];
 $password = $_POST['password'];

 // Check if the email exists
 $sql = "SELECT * FROM users WHERE email='$email'";
 $result = $conn->query($sql);

 if ($result->num_rows > 0) {
 $row = $result->fetch_assoc();

 // Verify password
 if (password_verify($password, $row['password'])) {
 $_SESSION['role'] = $row['role'];
 $_SESSION['username'] = $row['username'];

 // Redirect based on role
 if ($row['role'] == 'admin') {
   echo "<script>alert('Welcome Admin!');window.location='admin.php';</script>";
 } else {
   echo "<script>alert('Welcome back, {$row['username']}!');window.location='home.php';</script>";
}
 } else {
 echo "<script>alert('Invalid password');</script>";
 }
 } else {
 echo "<script>alert('No account found with this email');</script>";
 }
}
?>
</body>
</html>

