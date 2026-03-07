<?php
session_start();

$dbPath = __DIR__ . '/../includes/db.php';

if (!file_exists($dbPath)) {
    die("Database file not found at: " . $dbPath);
}

include $dbPath;

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Please enter your username and password.";
    } else {
        $sql = "SELECT * FROM admins WHERE username = ? LIMIT 1";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("SQL prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Admin account not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#5a3e1b,#b07a2d);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.login-box{
    background:#fff;
    width:380px;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}
h2{
    text-align:center;
    color:#5a3e1b;
    margin-bottom:25px;
}
input{
    width:100%;
    padding:14px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:10px;
    box-sizing:border-box;
}
button{
    width:100%;
    padding:14px;
    background:#6fbf3d;
    color:#fff;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{
    background:#5cab31;
}
.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
</style>
</head>
<body>
<div class="login-box">
    <h2>Admin Login</h2>

    <?php if(!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>