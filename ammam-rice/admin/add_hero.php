<?php
include 'auth.php';
include __DIR__ . '/../includes/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $button_text = trim($_POST['button_text']);
    $button_link = trim($_POST['button_link']);

    $uploadDir = __DIR__ . '/../uploads/hero/';
    $dbDir = 'uploads/hero/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $originalName = basename($_FILES['image']['name']);
        $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);

        $targetPath = $uploadDir . $safeName;
        $dbPath = $dbDir . $safeName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO hero_slides (title, subtitle, button_text, button_link, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $title, $subtitle, $button_text, $button_link, $dbPath);

            if ($stmt->execute()) {
                $message = "Hero slide added successfully.";
            } else {
                $message = "Database error: " . $stmt->error;
            }
        } else {
            $message = "Image upload failed.";
        }
    } else {
        $message = "Please choose a hero image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Hero Slide</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{display:flex;background:#f5f5f5;font-family:Arial,sans-serif;margin:0;}
.sidebar{width:240px;min-height:100vh;background:#5a3e1b;padding:30px 20px;}
.sidebar h2{color:#fff;margin-bottom:25px;}
.sidebar a{display:block;color:#eee;text-decoration:none;padding:12px;margin-bottom:10px;border-radius:8px;}
.sidebar a:hover{background:#6fbf3d;}
.main{flex:1;padding:40px;}
.box{background:#fff;padding:30px;border-radius:16px;max-width:800px;box-shadow:0 10px 25px rgba(0,0,0,.08);}
input, textarea{width:100%;padding:14px;margin:10px 0;border:1px solid #ccc;border-radius:10px;}
button{background:#6fbf3d;color:#fff;border:none;padding:14px 20px;border-radius:10px;cursor:pointer;}
.msg{color:green;margin-bottom:12px;}
.preview img{max-width:220px;border-radius:12px;margin-top:10px;}
.drop-area{
    border:2px dashed #bbb;
    border-radius:16px;
    padding:25px;
    text-align:center;
    margin:12px 0;
    background:#fafafa;
    cursor:pointer;
}
.drop-area.dragover{
    border-color:#6fbf3d;
    background:#f3ffea;
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="box">
        <h1>Add Homepage Hero Slide</h1>
        <?php if($message): ?><p class="msg"><?php echo $message; ?></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Hero Title" required>
            <textarea name="subtitle" rows="4" placeholder="Hero Subtitle" required></textarea>
            <input type="text" name="button_text" placeholder="Button Text" value="Learn More">
            <input type="text" name="button_link" placeholder="Button Link" value="#products">

            <div class="drop-area" id="dropArea">
                <p>Drag & drop hero image here or click to choose</p>
                <input type="file" name="image" id="imageInput" accept="image/*" required hidden>
                <div class="preview" id="preview"></div>
            </div>

            <button type="submit">Save Hero Slide</button>
        </form>
    </div>
</div>

<script>
const dropArea = document.getElementById('dropArea');
const imageInput = document.getElementById('imageInput');
const preview = document.getElementById('preview');

dropArea.addEventListener('click', () => imageInput.click());

imageInput.addEventListener('change', function(){
    showPreview(this.files[0]);
});

dropArea.addEventListener('dragover', function(e){
    e.preventDefault();
    dropArea.classList.add('dragover');
});

dropArea.addEventListener('dragleave', function(){
    dropArea.classList.remove('dragover');
});

dropArea.addEventListener('drop', function(e){
    e.preventDefault();
    dropArea.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if(file){
        imageInput.files = e.dataTransfer.files;
        showPreview(file);
    }
});

function showPreview(file){
    if(!file) return;
    const reader = new FileReader();
    reader.onload = function(e){
        preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
    };
    reader.readAsDataURL(file);
}
</script>

</body>
</html>