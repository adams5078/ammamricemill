<?php
include '../includes/db.php';
include 'auth.php';

$result = $conn->query("SELECT * FROM team_members ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Team Members</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;}
.container{padding:30px;}
table{width:100%;background:#fff;border-collapse:collapse;box-shadow:0 10px 30px rgba(0,0,0,.08);}
th,td{padding:14px;border-bottom:1px solid #eee;text-align:left;}
img{width:70px;height:70px;object-fit:cover;border-radius:8px;}
a.btn{padding:8px 14px;border-radius:20px;text-decoration:none;color:white;}
.edit{background:#b07a2d;}
.delete{background:#c0392b;}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h2>Team Members</h2>
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Position</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><img src="../<?php echo $row['image']; ?>" alt=""></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['position']); ?></td>
            <td>
                <a class="btn edit" href="edit_team.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn delete" href="delete_team.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this team member?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>