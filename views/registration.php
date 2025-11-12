<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
<div class="container">
  <h2 class="h1 text-danger text-center fw-bold"><i class="fa-solid fa-user-plus"></i> Registration</h2>
  <form action="../actions/register.php" method="post">
  <div class="row">
    <div class="col-6">
      <label for="ferst_name" class="form-label">First name</label>
      <input type="text" name="first_name" class="form-control" required>
    </div>
    <div class="col-6">
      <label for="last_name" class="form-label">Last name</label>
      <input type="text" name="last_name" class="form-control" required>
    </div>
  </div>
  <div class="row">
    <div class="col">
      <label for="username" class="form-label">Username</label>
      <input type="text" name="username" class="form-control">
   </div>
  </div>
  <div class="row">
    <div class="col">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
   </div>
  </div>
  <div class="row">  
    <div class="col">
      <button class="btn btn-danger w-100 mt-4">Register</button>
    </div>
  </div>

  </form>
</div>
</body>
</html>