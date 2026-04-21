<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand">Dashboard</span>
    <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <h2>Welcome User 👋</h2>
  <p>This is your dashboard.</p>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card text-center p-3">
        <h4>Users</h4>
        <p>120</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center p-3">
        <h4>Sales</h4>
        <p>$1,200</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-center p-3">
        <h4>Orders</h4>
        <p>75</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>