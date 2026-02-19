<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();

// Admin session check
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Current logged-in admin ID
$current_admin_id = $_SESSION['admin_id'] ?? 0;

// Include database connection
include("includes/db.php");

// DELETE user
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    if($id != $current_admin_id){ // prevent deleting self
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }
    header("Location: manage_users.php");
    exit();
}

// UPDATE user role
if(isset($_POST['update_role'])){
    $user_id = $_POST['user_id'];
    $new_role = $_POST['user_type'];

    // prevent downgrading self
    if($user_id != $current_admin_id){
        $stmt = $conn->prepare("UPDATE users SET user_type=? WHERE id=?");
        $stmt->bind_param("si", $new_role, $user_id);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit();
}

// Search functionality
$search = $_GET['search'] ?? '';
$search_sql = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%'" : "";

// Fetch all users
$sql = "SELECT * FROM users $search_sql ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Admin</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#eef2f7;
            padding:30px;
        }
        h1{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }
        .search-box {
            text-align:center;
            margin-bottom:20px;
        }
        .search-box input[type="text"] {
            padding:8px 12px;
            width:300px;
            border-radius:6px;
            border:1px solid #ccc;
        }
        .search-box button {
            padding:8px 15px;
            border:none;
            border-radius:6px;
            background:#009688;
            color:white;
            cursor:pointer;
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
        }
        .delete{
            background:#ef4444;
            color:white;
        }
        .delete:hover{ background:#dc2626; }
        .role-select {
            padding:6px 10px;
            border-radius:5px;
            border:1px solid #ccc;
        }
        .update-btn {
            background:#009688;
            color:white;
        }
        .update-btn:hover {
            background:#00796b;
        }
        form { margin:0; }
    </style>
</head>
<body>

<h1>Manage Users</h1>

<div class="search-box">
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
            <td>
                <form method="POST" style="display:inline-block;">
                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                    <select name="user_type" class="role-select" <?= $row['id'] == $current_admin_id ? 'disabled' : '' ?>>
                        <option value="donor" <?= $row['user_type']=='donor'?'selected':'' ?>>Donor</option>
                        <option value="requester" <?= $row['user_type']=='requester'?'selected':'' ?>>Requester</option>
                        <option value="admin" <?= $row['user_type']=='admin'?'selected':'' ?>>Admin</option>
                    </select>
                    <button type="submit" name="update_role" class="update-btn" <?= $row['id'] == $current_admin_id ? 'disabled' : '' ?>>Update</button>
                </form>
            </td>
            <td><?= $row['created_at'] ?? '-' ?></td>
            <td>
                <?php if($row['id'] != $current_admin_id){ ?>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">
                    <button class="delete">Delete</button>
                </a>
                <?php } else { echo '<em>Current Admin</em>'; } ?>
            </td>
        </tr>
        <?php
    }
}else{
    echo "<tr><td colspan='6'>No users found.</td></tr>";
}
?>

</table>

</body>
</html>
