<?php
include '../includes/db.php';
include 'auth.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM team_members WHERE id=$id");
}

header("Location: view_team.php");
exit;
?>