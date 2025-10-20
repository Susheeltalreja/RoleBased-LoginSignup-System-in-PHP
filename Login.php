<?php require('database.php');
session_start();
?>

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
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if(!$email || !$password){
                 echo "<div class='alert alert-warning w-50' role='alert'>
                        All fields are required
                        </div>";
            }else{
                $checkUser = "SELECT * FROM register WHERE UserEmail = '$email' AND UserPassword = '$password'";
                $result = mysqli_query($connection, $checkUser);
                $row = mysqli_fetch_assoc($result);
                if ($row != "") {
                    if ($row['UserRole'] === 'admin') {
                        $_SESSION['role'] = 'admin';
                        header("Location: dashboard.php");
                    } else {
                        $_SESSION['role'] = 'user';
                        header("Location: Home.php");
                    }
                    echo "<div class='alert alert-success w-50' role='alert'>
                            Logged in Successfully
                            </div>";
                } else {
                           echo "<div class='alert alert-danger w-50' role='alert'>
                            Invalid Credential
                            </div>";
                }

            }

        }

        ?>
        <form class="bg-dark p-3 rounded text-white w-50" method="POST">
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
               <h6>Create an account? <a href="Register.php" class="text-white">Register</a></h6>
            <button type="submit" class="btn btn-primary">Sign In</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>