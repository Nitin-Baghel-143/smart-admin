<?php
$var = mysqli_connect("localhost", "root", "", "smartadmin");
?>
<style>
    /* ===== SIDEBAR ===== */

    .sidebar {
        height: 100vh;
        background: #1e293b;
        color: white;
        position: fixed;

    }

    .sidebar h2 {
        text-align: center;
        padding: 20px 0;
        background: #0f172a;
    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar ul li {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .sidebar ul li a {
        display: block;
        padding: 15px 20px;
        color: white;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar ul li a:hover {
        background: #334155;
    }

    .sidebar ul li a i {
        margin-right: 10px;
    }
</style>

<!-- ===== SIDEBAR ===== -->

<div class="sidebar">
    <h2>MyAdmin</h2>
    <ul>
        <li><a href="dashboard.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <li><a href="users.php"><i class="fa fa-users"></i>Users</a></li>
        <li><a href="#"><i class="fa fa-chart-bar"></i>Reports</a></li>
        <li><a href="#"><i class="fa fa-cog"></i>Settings</a></li>
    </ul>
</div>