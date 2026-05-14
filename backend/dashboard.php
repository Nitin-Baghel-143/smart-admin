<?php
$var = mysqli_connect("localhost", "root", "", "smartadmin");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include "links.php"; ?>
</head>
<style>
    .main {
        display: grid;
        grid-template-columns: 30% 70%;

    }
</style>

<body>
    <div class="main">
        <div>
            <?php include "sidebar.php"; ?>
        </div>
        <div>
            <?php include "header.php"; ?>

        </div>


</body>

</html>