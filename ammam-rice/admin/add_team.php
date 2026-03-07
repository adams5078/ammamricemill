<?php
include '../includes/db.php';
include 'auth.php';

$message = "";

if(isset($_POST['save_team'])){
    $name = $_POST['name'];
    $position = $_POST['position'];
    $bio = $_POST['bio'];

    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $targetDir = "../uploads/team/";
        if(!is_dir($targetDir)){
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)){
            $image = "uploads/team/" . $imageName;
        }
    }

    $stmt = $conn->prepare("INSERT INTO team_members (name, position, bio, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $position, $bio, $image);

    if($stmt->execute()){
        $message = "Team member added successfully.";
    } else {
        $message = "Failed to add team member.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Team Member</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;}
.container{padding:30px;max-width:700px;margin:30px auto;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);}
h2{margin-bottom:20px;color:#5a3e1b;}
input,textarea{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ddd;border-radius:8px;}
button{background:#6fbf3d;color:#fff;border:none;padding:12px 24px;border-radius:30px;cursor:pointer;}
.msg{margin-bottom:15px;color:green;font-weight:bold;}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h2>Add Team Member</h2>
    <?php if($message != "") echo "<div class='msg'>$message</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="position" placeholder="Position" required>
        <textarea name="bio" placeholder="Short Biography" rows="5"></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit" name="save_team">Save Team Member</button>
    </form>
</div>
</body>
</html>