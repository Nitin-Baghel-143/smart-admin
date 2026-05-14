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
    <div class="main1">
        <div>

        </div>

        <div>

            <div>
                <table>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>password</th>

                    <?php
                    $sql = "SELECT * FROM `users`";
                    $web = mysqli_query($var, $sql);
                    while ($row = mysqli_fetch_assoc($web)) {
                        $id = $row['id'];
                        $name = $row['name'];
                        $email = $row['email'];
                        $password = $row['password'];
                        echo "<tr>
                        <td>" . $id . "</td><td>" . $name . "</td><td>" . $email . "</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>


</body>

</html>