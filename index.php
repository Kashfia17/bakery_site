<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome | Bakery</title>
<style>
body {
  background-color: #fff4e3;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100vh;
  font-family: 'Poppins', sans-serif;
}
img {
  width: 150px;
  animation: float 3s ease-in-out infinite;
}
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-15px); }
}
h2 {
  color: #3c1a0a;
  margin: 20px 0;
}
button {
  background-color: #4b210a;
  color: white;
  border: none;
  padding: 10px 25px;
  margin: 10px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  font-size: 16px;
}
button:hover {
  background-color: #6b3a1b;
}
</style>
</head>
<body>
  <img src="img/cake.png.png" alt="cake">
  <h2>Sign up / Login as</h2>
  <div>
    <button onclick="window.location.href='login.php?role=admin'">Admin</button>
    <button onclick="window.location.href='login.php?role=customer'">Customer</button>
  </div>
</body>
</html>
