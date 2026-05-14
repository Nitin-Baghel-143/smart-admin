<?php
$var = mysqli_connect("localhost", "root", "", "smartadmin");

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
}
$sql = "INSERT INTO `users` (`name`, `email`, `password`) VALUES ('$name', '$email', '$password')";
$web = mysqli_query($var, $sql);
header('Location: userform.php');
