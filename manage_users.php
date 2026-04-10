<?php
session_start();
include "db.php";

// Ensure only admin can access
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .back-btn { text-decoration: none; color: white; background: #6c757d; padding: 8px 15px; border-radius: 5px; font-weight: bold; }
        
        /* Search Bar Styling */
        .search-container { margin-bottom: 20px; position: relative; width: 100%; max-width: 400px; }
        #userSearch { width: 100%; padding: 12px 15px; border: 2px solid #ddd; border-radius: 25px; font-size: 16px; outline: none; transition: border-color 0.3s; }
        #userSearch:focus { border-color: #007bff; }

        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #343a40; color: white; }
        tr:hover { background-color: #f1f1f1; }
        
        .action-btn { padding: 6px 12px; border: none; border-radius: 5px; color: white; text-decoration: none; cursor: pointer; font-size: 14px; display: inline-block; }
        .block-btn { background: #dc3545; }
        .unblock-btn { background: #28a745; }
        .no-results { display: none; padding: 20px; text-align: center; color: #777; font-weight: bold; }
    </style>
</head>
<body>

<div class="header">
    <h2>Manage Registered Users</h2>
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="search-container">
    <input type="text" id="userSearch" placeholder="Search by name or mobile number..." onkeyup="filterUsers()">
</div>

<table id="userTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Mobile Number</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($u = $users->fetch_assoc()){ ?>
        <tr class="user-row">
            <td><?php echo $u['id']; ?></td>
            <td class="user-name"><?php echo htmlspecialchars($u['name']); ?></td>
            <td class="user-mobile"><?php echo htmlspecialchars($u['mobile']); ?></td>
            <td><?php echo htmlspecialchars($u['gender']); ?></td>
            <td>
                <?php if($u['status'] == 'blocked'): ?>
                    <span style="color: red; font-weight: bold;">BLOCKED</span>
                <?php else: ?>
                    <span style="color: green; font-weight: bold;">ACTIVE</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if($u['status'] == 'active'): ?>
                    <a href="toggle_user.php?id=<?php echo $u['id']; ?>&action=block" class="action-btn block-btn" onclick="return confirm('Block this user?');">Block</a>
                <?php else: ?>
                    <a href="toggle_user.php?id=<?php echo $u['id']; ?>&action=unblock" class="action-btn unblock-btn">Unblock</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<div id="noResults" class="no-results">No users found matching your search.</div>

<script>
function filterUsers() {
    // Get search input value
    let input = document.getElementById('userSearch').value.toLowerCase();
    let rows = document.getElementsByClassName('user-row');
    let noResults = document.getElementById('noResults');
    let anyVisible = false;

    // Loop through all table rows
    for (let i = 0; i < rows.length; i++) {
        let name = rows[i].querySelector('.user-name').innerText.toLowerCase();
        let mobile = rows[i].querySelector('.user-mobile').innerText.toLowerCase();

        // Check if input matches name OR mobile
        if (name.includes(input) || mobile.includes(input)) {
            rows[i].style.display = "";
            anyVisible = true;
        } else {
            rows[i].style.display = "none";
        }
    }

    // Show "No Results" message if nothing matches
    noResults.style.display = anyVisible ? "none" : "block";
}
</script>

</body>
</html>