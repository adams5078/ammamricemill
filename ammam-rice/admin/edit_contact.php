<?php
include '../includes/db.php';
include 'auth.php';

$message = "";
$data = $conn->query("SELECT * FROM contact_info LIMIT 1")->fetch_assoc();

if(isset($_POST['save_contact'])){
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $whatsapp = $_POST['whatsapp'];
    $map_link = $_POST['map_link'];

    $stmt = $conn->prepare("UPDATE contact_info SET address=?, phone=?, email=?, whatsapp=?, map_link=? WHERE id=1");
    $stmt->bind_param("sssss", $address, $phone, $email, $whatsapp, $map_link);

    if($stmt->execute()){
        $message = "Contact page updated successfully.";
        $data = $conn->query("SELECT * FROM contact_info LIMIT 1")->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Contact Page</title>
<style>
body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;}
.container{padding:30px;max-width:800px;margin:30px auto;background:#fff;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);}
input,textarea{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ddd;border-radius:8px;}
button{background:#6fbf3d;color:#fff;border:none;padding:12px 24px;border-radius:30px;cursor:pointer;}
.msg{margin-bottom:15px;color:green;font-weight:bold;}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="container">
    <h2>Edit Contact Page</h2>
    <?php if($message != "") echo "<div class='msg'>$message</div>"; ?>

    <form method="POST">
        <textarea name="address" rows="3"><?php echo htmlspecialchars($data['address']); ?></textarea>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>" placeholder="Phone">
        <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" placeholder="Email">
        <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($data['whatsapp']); ?>" placeholder="WhatsApp Number">
        <textarea name="map_link" rows="4"><?php echo htmlspecialchars($data['map_link']); ?></textarea>
        <button type="submit" name="save_contact">Save Contact Page</button>
    </form>
</div>
</body>
</html>
