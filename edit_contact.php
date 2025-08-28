<?php
include 'database.php';

if (!isset($_GET['id'])) {
  die("No contact ID provided.");
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $alarm_type = $_POST['alarm_type'];
  $alarm_status = $_POST['alarm_status'];
  $triggered_time = $_POST['triggered_time'];

  $stmt = $conn->prepare("UPDATE contacts SET name=?, phone=?, email=?, alarm_type=?, alarm_status=?, triggered_time=? WHERE id=?");
  $stmt->bind_param("ssssssi", $name, $phone, $email, $alarm_type, $alarm_status, $triggered_time, $id);

  if ($stmt->execute()) {
    header("Location: contacts.php");
    exit;
  } else {
    echo "Error updating record: " . $conn->error;
  }
}

$result = $conn->query("SELECT * FROM contacts WHERE id = $id");
if ($result->num_rows !== 1) {
  die("Contact not found.");
}
$contact = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Contact</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f2f5;
      margin: 0;
    }

    .form-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      padding: 40px;
      max-width: 800px;
      width: 90%;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
      color: #333;
    }

    form label {
      font-weight: bold;
      display: block;
      margin-top: 20px;
      font-size: 16px;
    }

    form input[type="text"],
    form input[type="email"],
    form input[type="datetime-local"],
    select {
      width: 100%;
      padding: 12px;
      font-size: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-top: 8px;
    }

    .form-buttons {
      margin-top: 30px;
      display: flex;
      justify-content: flex-end;
      gap: 15px;
    }

    .btn {
      padding: 12px 25px;
      font-size: 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      color: white;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }

    .add-btn {
      background-color: #007bff;
    }

    .delete-btn {
      background-color: #dc3545;
    }

    .btn:hover {
      opacity: 0.95;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Edit Contact #<?= $contact['id'] ?></h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>" required>

      <label>Phone</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone']) ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required>

      <label>Alarm Type</label>
      <select name="alarm_type" required>
        <option value="Normal" <?= $contact['alarm_type'] === 'Normal' ? 'selected' : '' ?>>Normal</option>
        <option value="Clog Detected" <?= $contact['alarm_type'] === 'Clog Detected' ? 'selected' : '' ?>>Clog Detected</option>
        <option value="Flog Detected" <?= $contact['alarm_type'] === 'Flog Detected' ? 'selected' : '' ?>>Flog Detected</option>
      </select>

      <label>Alarm Status</label>
      <select name="alarm_status" required>
        <option value="Active" <?= $contact['alarm_status'] === 'Active' ? 'selected' : '' ?>>Active</option>
        <option value="Inactive" <?= $contact['alarm_status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>

      <label>Triggered Time</label>
      <input type="datetime-local" name="triggered_time" value="<?= date('Y-m-d\TH:i', strtotime($contact['triggered_time'])) ?>" required>

      <div class="form-buttons">
        <button class="btn add-btn" type="submit">💾 Update</button>
        <a href="contacts.php" class="btn delete-btn">Cancel</a>
      </div>
    </form>
  </div>

</body>
</html>
