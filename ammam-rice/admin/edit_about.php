<?php
include '../includes/db.php';
include 'auth.php';

$message = "";
$data = $conn->query("SELECT * FROM about_content LIMIT 1")->fetch_assoc();

if(isset($_POST['save_about'])){
    $section_title = $_POST['section_title'];
    $section_subtitle = $_POST['section_subtitle'];
    $story_title = $_POST['story_title'];
    $story_content = $_POST['story_content'];
    $ceo_name = $_POST['ceo_name'];
    $ceo_position = $_POST['ceo_position'];
    $ceo_message = $_POST['ceo_message'];

    $story_image = $data['story_image'];
    $ceo_image = $data['ceo_image'];

    if(isset($_FILES['story_image']) && $_FILES['story_image']['name'] != ""){
        $dir = "../uploads/about/";
        if(!is_dir($dir)){ mkdir($dir, 0777, true); }
        $name = time()."_".basename($_FILES['story_image']['name']);
        if(move_uploaded_file($_FILES['story_image']['tmp_name'], $dir.$name)){
            $story_image = "uploads/about/".$name;
        }
    }

    if(isset($_FILES['ceo_image']) && $_FILES['ceo_image']['name'] != ""){
        $dir = "../uploads/about/";
        if(!is_dir($dir)){ mkdir($dir, 0777, true); }
        $name = time()."_".basename($_FILES['ceo_image']['name']);
        if(move_uploaded_file($_FILES['ceo_image']['tmp_name'], $dir.$name)){
            $ceo_image = "uploads/about/".$name;
        }
    }

    $stmt = $conn->prepare("UPDATE about_content SET section_title=?, section_subtitle=?, story_title=?, story_content=?, story_image=?, ceo_name=?, ceo_position=?, ceo_message=?, ceo_image=? WHERE id=1");
    $stmt->bind_param("sssssssss", $section_title, $section_subtitle, $story_title, $story_content, $story_image, $ceo_name, $ceo_position, $ceo_message, $ceo_image);

    if($stmt->execute()){
        $message = "About page updated successfully.";
        $data = $conn->query("SELECT * FROM about_content LIMIT 1")->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit About Page</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;}
.container{padding:30px;max-width:900px;margin:30px auto;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);}
h2{margin-bottom:20px;color:#5a3e1b;}
input,textarea{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ddd;border-radius:8px;}
button{background:#6fbf3d;color:#fff;border:none;padding:12px 24px;border-radius:30px;cursor:pointer;}
.msg{margin-bottom:15px;color:green;font-weight:bold;}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h2>Edit About Page</h2>
    <?php if($message != "") echo "<div class='msg'>$message</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="section_title" value="<?php echo htmlspecialchars($data['section_title']); ?>" placeholder="Section Title">
        <textarea name="section_subtitle" rows="3"><?php echo htmlspecialchars($data['section_subtitle']); ?></textarea>
        <input type="text" name="story_title" value="<?php echo htmlspecialchars($data['story_title']); ?>" placeholder="Story Title">
        <textarea name="story_content" rows="6"><?php echo htmlspecialchars($data['story_content']); ?></textarea>

        <label>Story Image</label>
        <input type="file" name="story_image" accept="image/*">

        <input type="text" name="ceo_name" value="<?php echo htmlspecialchars($data['ceo_name']); ?>" placeholder="CEO Name">
        <input type="text" name="ceo_position" value="<?php echo htmlspecialchars($data['ceo_position']); ?>" placeholder="CEO Position">
        <textarea name="ceo_message" rows="6"><?php echo htmlspecialchars($data['ceo_message']); ?></textarea>

        <label>CEO Image</label>
        <input type="file" name="ceo_image" accept="image/*">

        <button type="submit" name="save_about">Save About Page</button>
    </form>
</div>
</body>
</html>