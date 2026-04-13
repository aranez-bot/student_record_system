<?php
// ==================== FILE: delete.php ====================
// Process the delete operation
require_once "conn.php";

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // Prepare and execute delete statement
    $stmt = $conn->prepare("DELETE FROM results WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        header("Location: index.php?msg=Student record deleted successfully");
    } else {
        header("Location: index.php?error=Failed to delete record: " . $conn->error);
    }
    
    $stmt->close();
} else {
    header("Location: index.php?error=Invalid request");
}
$conn->close();
exit();
?>