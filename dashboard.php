<h1>Dashboard</h1>

<?php 
session_start();
if($_SESSION['role'] !== 'admin'){
    header("Location: login.php");
}
?>

<a href="Logout.php"><Button>Logout</Button></a>