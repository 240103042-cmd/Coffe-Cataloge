<?php
require_once 'config/database.php';
try {
    $db = new Database();
    $conn = $db->getConnection();
    $conn->exec('ALTER TABLE favorit ADD COLUMN user_id INT DEFAULT 0 AFTER id');
    echo 'Column user_id added successfully.';
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
