<?php
session_start();

require "../classes/User.php";

$user_obj = new User;
$all_users = $user_obj->getAllUsers();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
   <nav class="navbar navbar-expand navbar-dark bg-dark" style="margin-bottom: 80px;">
      <div class="container">
      <a href="dachbord.php" class="navbar-brand">
        <h1 class="h3">Omise dayo!!</h1>
      </a>
      <div class="navbar-nav">
        <span class="navbar-text"><?= $_SESSION['full_name'] ?>?></span>
        <form action=" ../actions/logout.php" method="post" class="d-flex ms-2">
          <button class="text-danger bg-transparent border-0">log out</button>
        </form>
      </div>
    </div>
   </nav>

   <main class="row justify-content-center gx-0">
    <div class="col-6">
      <h2 class="text-center">PRODUCT LIST</h2>

      <table class="table table-hover align-maddle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
          </tr>
        </thead>
        <tbody>
         <?php
         while($user = $all_users->fetch_assoc()) {

          ?>
          <tr>
            <td>
              <?php
                if($user['photo']) {
              ?>
                <img src="../asset/imges/<?= $user['photo']  ?>" alt="<? $user['photo']?>" class="d-block mx-auto dashbord-photo">
              <?php
               } else {
                  ?>
                  <i class="fa-user taxt-secondary d-block text-center dashbord-icon"></i>
                  <?php
               }
              ?>

            </td>
            <td><?= $user['id'] ?>?></td>
            <td><?= $user['product_name'] ?> ?></td>
            <td><?= $user['price'] ?>?></td>
            <td><?= $user['quantity'] ?>?></td>
            <td>
              <?php
              if($_SESSION['id'] == $user['id']) {
              ?>
              <a href="edit-product.php" class="btn btn-outline-warning" title="Edit">
                <i class="fa-regular fa-pen-to-square"></i>
              </a>

              <a href="delete-product.php" class="btn btn-outline-danger" title="Delete">
                <i class="fa-regular fa-trash-can"></i>
              </a>
              <?php
              
              }
              ?>
              
            </td>
          </tr>
          <?php
          
         }
         ?>
         
        </tbody>
      </table>
    </div>
   </main>

</body>
</html>