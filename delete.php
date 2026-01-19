<?php
$conn = new mysqli("localhost", "root", "", "ai_website_builder");
$id = intval($_GET['id']);
$conn->query("DELETE FROM projects WHERE id=$id");
header("Location: admin.php");
