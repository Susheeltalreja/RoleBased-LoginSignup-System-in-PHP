<h1>Home</h1>

<?php 

session_start();
if($_SESSION['role'] !== 'user'){
    header("Location: login.php");
}

?>

<a href="Logout.php"><Button>Logout</Button></a>