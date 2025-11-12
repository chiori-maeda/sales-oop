<?php
session_start();

require "../classes/User.php";

$user_obj = new User;
$user = $user_obj->getUser($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cange!!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
   <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom: 80px;">
    <div class="container">
      <a href="dashboard.php" class="navbar-brand">
        <h1 class="h3">Welcome!!</h1>
      </a>
      <div class="navbar-nav">
        <span class="navbar-text"><?= $_SESSION['full_name'] ?>?></span>
        <form action="../actions/login.php" method="post" class="d-flex ms-2">
          <button class="text-danger bg-transparent botder-0">Log out</button>
        </form>
      </div>
    </div>
   </nav>

   <main class="row-justify-content-center gx-0">
    <div class="col-4">
      <h2 class="text-center mb-4">EDIT PRODUCTION</h2>

      <form action="../actions/edit-product.php" method="post" enctype="multipart/form-data">

        <div class="row justify-content center mb-3">
          <div class="col-12 mb-3">
           <label for="product_name" class="form-label">Product Name</label>
           <input type="text" name="product_name" class="form-control">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-6">
            <label for="prise" class="form-label">Price</label>
            <input type="number" name="price" class="form-control">
          </div>
          <div class="col-6">
            <label for="quantity" class="form-label">Quamtity</label>
            <input type="number" name="quantity" class="form-control">
          </div>
        </div>

        <div class="mb-3">
          <button type="submit" class="btn-info">Add</button>
        </div>
      </form>
    </div>
   </main>
</body>
</html>