<?php require('database.php'); ?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container vw-100 vh-100 d-flex justify-content-center align-items-center flex-column">
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if (!$name || !$email || !$password) {
                echo "<div class='alert alert-warning w-50' role='alert'>
  All Fields are required
</div>";
            } else {

                $checkEmail = "SELECT * FROM register WHERE UserEmail = '$email'";
                $result = mysqli_query($connection, $checkEmail);
                $emailAvail = mysqli_fetch_assoc($result);
                if ($emailAvail != "") {
                    echo "<div class='alert alert-danger w-50' role='alert'>
  User Already Exists!
</div>";
                } else {

                    $countData = "SELECT COUNT(*) AS Total FROM register";
                    $result = mysqli_query($connection, $countData);
                    $check = mysqli_fetch_assoc($result);

                    if($check['Total'] > 0){
                        $role = 'user';
                    }else{
                        $role = 'admin';
                    }

                    $insertQuery = "INSERT INTO register(UserName, UserEmail, UserPassword, UserRole)
                    VALUES('$name', '$email', '$password', '$role')";

                    $result = mysqli_query($connection, $insertQuery);

                    if ($result) {
                        echo "<div class='alert alert-success w-50' role='alert'>
  User Register Successfully
</div>";
                        header("Location: login.php");
                    } else {
                        echo "User not register successfully";
                    }

                }
            }


        }

        ?>
        <form class="bg-dark p-3 rounded text-white w-50" method="POST">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                    aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text text-white">We'll never share your email with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            </div>
            <h6>Already have an account? <a href="login.php" class="text-white">Login</a></h6>
            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>