<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Include database connection
include("includes/db.php");

// Handle Approve, Reject, Delete actions
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if($action === 'delete'){
        mysqli_query($conn, "DELETE FROM donations WHERE id = $id");
    } elseif($action === 'approve'){
        mysqli_query($conn, "UPDATE donations SET status='approved' WHERE id = $id");
    } elseif($action === 'reject'){
        mysqli_query($conn, "UPDATE donations SET status='rejected' WHERE id = $id");
    }
    header("Location: manage_donations.php");
    exit();
}

// Fetch all donations with user name
$sql = "SELECT donations.*, users.name AS username
        FROM donations
        LEFT JOIN users ON donations.user_id = users.id
        ORDER BY donations.id DESC";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Donations - Admin</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#eef2f7;
            padding:30px;
        }
        h1{
            text-align:center;
            margin-bottom:30px;
            color:#333;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        th,td{
            padding:14px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }
        th{
            background:#009688;
            color:white;
        }
        tr:hover{
            background:#f1f1f1;
        }
        button{
            padding:7px 14px;
            border:none;
            border-radius:6px;
            cursor:pointer;
            margin:2px;
        }
        .delete{
            background:#ef4444;
            color:white;
        }
        .delete:hover{ background:#dc2626; }
        .approve{
            background:#22c55e;
            color:white;
        }
        .approve:hover{ background:#16a34a; }
        .reject{
            background:#f59e0b;
            color:white;
        }
        .reject:hover{ background:#b45309; }
        .status-approved{ color:#22c55e; font-weight:bold; }
        .status-rejected{ color:#f59e0b; font-weight:bold; }
        .status-pending{ color:#64748b; font-weight:bold; }
    </style>
</head>
<body>

<h1>Manage Donations</h1>

<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Amount</th>
    <th>Type</th>
    <th>Message</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $statusClass = $row['status'] === 'approved' ? 'status-approved' : ($row['status'] === 'rejected' ? 'status-rejected' : 'status-pending');
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username'] ?? 'Unknown') ?></td>
            <td>$<?= number_format($row['amount'],2) ?></td>
            <td><?= htmlspecialchars($row['donation_type']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td class="<?= $statusClass ?>"><?= ucfirst($row['status'] ?? 'pending') ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="?action=approve&id=<?= $row['id'] ?>" onclick="return confirm('Approve this donation?')">
                    <button class="approve">Approve</button>
                </a>
                <a href="?action=reject&id=<?= $row['id'] ?>" onclick="return confirm('Reject this donation?')">
                    <button class="reject">Reject</button>
                </a>
                <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Delete this donation?')">
                    <button class="delete">Delete</button>
                </a>
            </td>
        </tr>
        <?php
    }
}else{
    echo "<tr><td colspan='8'>No donations found.</td></tr>";
}
?>

</table>

</body>
</html>
