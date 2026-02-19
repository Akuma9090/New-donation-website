<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

include("includes/db.php");


/* ---------- FETCH DATA SAFELY ---------- */

// Total Donations
$totalDonations = 0;
$res = $conn->query("SELECT SUM(amount) AS total FROM donations");
if($res && $row = $res->fetch_assoc()){
    $totalDonations = $row['total'] ?? 0;
}

// Total Users
$totalUsers = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM users");
if($res && $row = $res->fetch_assoc()){
    $totalUsers = $row['total'] ?? 0;
}

// Pending Requests
$pendingRequests = 0;
$res = $conn->query("SELECT COUNT(*) AS total FROM users WHERE user_type='requester'");
if($res && $row = $res->fetch_assoc()){
    $pendingRequests = $row['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    display:flex;
    background:#eef2f7;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(180deg,#009688,#00695c);
    position:fixed;
    color:white;
    padding-top:30px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
    letter-spacing:1px;
}

.sidebar ul{
    list-style:none;
}

.sidebar li{
    margin:10px 0;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:14px 25px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    padding-left:35px;
}

/* MAIN AREA */

.main{
    margin-left:260px;
    width:100%;
    padding:30px 40px;
}

/* HEADER */

.header{
    background:white;
    padding:18px 30px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    font-weight:600;
}

.logout{
    background:#ff5722;
    color:white;
    padding:10px 20px;
    border-radius:8px;
    text-decoration:none;
    transition:.3s;
}

.logout:hover{
    background:#e64a19;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-top:35px;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:.3s;
    position:relative;
    overflow:hidden;
}

.card:hover{
    transform:translateY(-6px);
}

.card h3{
    margin-bottom:15px;
    color:#555;
}

.card p{
    font-size:32px;
    font-weight:600;
    color:#009688;
}

.icon{
    position:absolute;
    right:25px;
    top:25px;
    font-size:40px;
    opacity:.15;
}

/* FOOTER */

footer{
    margin-top:50px;
    text-align:center;
    color:#777;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="manage_donations.php">Manage Donations</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
      
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="cards">

    <div class="card">
        <div class="icon">💰</div>
        <h3>Total Donations</h3>
        <p>$<?php echo number_format($totalDonations,2); ?></p>
    </div>

    <div class="card">
        <div class="icon">👤</div>
        <h3>Total Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>

    <div class="card">
        <div class="icon">📩</div>
        <h3>Pending Requests</h3>
        <p><?php echo $pendingRequests; ?></p>
    </div>

</div>

<footer>
© <?php echo date("Y"); ?> DonateNow Admin Panel
</footer>

</div>

</body>
</html>
