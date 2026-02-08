<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
  <h2>Create Account</h2>
  <form method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>
    <label>Email:</label>
    <input type="email" name="email" required>
    <label>Password:</label>
    <input type="password" name="password" required>
    <label>Role:</label>
    <select name="role">
      <option value="admin">Admin</option>
      <option value="customer">Customer</option>
    </select>
    <button type="submit" name="signup">Sign Up</button>
  </form>
  <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<?php
if (isset($_POST['signup'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  // email or username already ase kina
  $check_sql = "SELECT * FROM users WHERE username='$username' OR email='$email'";
  $result = $conn->query($check_sql);

  if ($result->num_rows > 0) {
    echo "<script>alert('Username or email already exists. Please login instead.');window.location='login.php';</script>";
  } else {
    // aki ta age na thakle notun user er info insert kore
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
      if ($role == 'customer') {
        // insert kore customer home page a jabe
        echo "<script>alert('Signup successful! Welcome to our bakery 🎂');window.location='home.php';</script>";
      } else {
        // insert kore admin admin page a jabe
        echo "<script>alert('Admin account created! Please login.');window.location='login.php';</script>";
      }
    } else {
      echo "Error: " . $conn->error;
    }
  }
}
?>

</body>
</html>
