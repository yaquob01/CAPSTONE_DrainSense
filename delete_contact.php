<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_ids'])) {
  $ids = $_POST['delete_ids'];
  $ids_string = implode(",", array_map('intval', $ids));

  $sql = "DELETE FROM contacts WHERE id IN ($ids_string)";
  if ($conn->query($sql) === TRUE) {
    header("Location: contacts.php");
    exit();
  } else {
    echo "Error deleting records: " . $conn->error;
  }
} else {
  header("Location: contacts.php");
  exit();
}
?>
