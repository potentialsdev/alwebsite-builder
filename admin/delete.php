<?php
require '../db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM ai_generated_content WHERE id=$id");
header("Location: adimindex.php?section=content");
exit;
?>
