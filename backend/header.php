<?php
$var = mysqli_connect("localhost", "root", "", "smartadmin");
?>
<style>
    /* ===== HEADER ===== */

    .header {
        width: 100vw;
        background: white;
        display: flex;
        justify-content: space-between; 
        padding: 20px 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .header h3 {
        color: #333;
    }

    .profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
    }
</style>


<div class="header">
    <h3>Dashboard</h3>

    <div class="profile">
        <span>Admin</span>
        <img src="https://i.pravatar.cc/40">
    </div>
</div>