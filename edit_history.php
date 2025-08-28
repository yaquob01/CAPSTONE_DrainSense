<?php
include 'database.php';

if (!isset($_GET['id'])) {
  die("No history ID provided.");
}
$id = intval($_GET['id']);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $street = $_POST['street'];
  $water_level = $_POST['water_level'];
  $water_flow = $_POST['water_flow'];
  $alarm_type = $_POST['alarm_type'];
  $triggered_time = $_POST['triggered_time'];

  $stmt = $conn->prepare("UPDATE history SET street=?, water_level=?, water_flow=?, alarm_type=?, triggered_time=? WHERE id=?");
  $stmt->bind_param("sssssi", $street, $water_level, $water_flow, $alarm_type, $triggered_time, $id);

  if ($stmt->execute()) {
    header("Location: history.php");
    exit();
  } else {
    echo "Error updating record: " . $stmt->error;
  }
}

// Fetch the record to edit
$result = $conn->query("SELECT * FROM history WHERE id = $id");
if ($result->num_rows !== 1) {
  die("History record not found.");
}
$history = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit History | DrainSense</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
    <?php include 'css/history.css'; ?>

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f1f1f1;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .form-container {
      width: 100%;
      max-width: 800px;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    form label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    form input[type="text"],
    form input[type="datetime-local"],
    select {
      width: 100%;
      padding: 12px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    .form-buttons {
      margin-top: 30px;
      display: flex;
      justify-content: flex-end;
      gap: 15px;
    }

    .btn.edit-btn {
      background-color: #007bff;
      color: white;
      padding: 12px 25px;
      font-size: 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn.edit-btn:hover {
      background-color: #0056b3;
    }

    .btn.cancel-btn {
      background-color: #dc3545;
      color: white;
      text-decoration: none;
      padding: 12px 25px;
      font-size: 1rem;
      border-radius: 5px;
      border: none;
      display: inline-block;
      text-align: center;
      transition: 0.3s;
    }

    .btn.cancel-btn:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Edit History #<?= $history['id'] ?></h2>
    <form method="POST">
      <label>Purok</label>
      <input type="text" name="street" value="<?= htmlspecialchars($history['street']) ?>" required>

      <label>Water Level</label>
      <select name="water_level" required>
        <option value="Low" <?= $history['water_level'] === 'Low' ? 'selected' : '' ?>>Low</option>
        <option value="Medium" <?= $history['water_level'] === 'Medium' ? 'selected' : '' ?>>Medium</option>
        <option value="High" <?= $history['water_level'] === 'High' ? 'selected' : '' ?>>High</option>
        <option value="Critical" <?= $history['water_level'] === 'Critical' ? 'selected' : '' ?>>Critical</option>
      </select>

      <label>Water Flow</label>
      <select name="water_flow" required>
        <option value="Smooth" <?= $history['water_flow'] === 'Smooth' ? 'selected' : '' ?>>Smooth</option>
        <option value="Moderate" <?= $history['water_flow'] === 'Moderate' ? 'selected' : '' ?>>Moderate</option>
        <option value="Blocked" <?= $history['water_flow'] === 'Blocked' ? 'selected' : '' ?>>Blocked</option>
        <option value="Overflow" <?= $history['water_flow'] === 'Overflow' ? 'selected' : '' ?>>Overflow</option>
      </select>

      <label>Alarm Type</label>
      <select name="alarm_type" required>
        <option value="Normal" <?= $history['alarm_type'] === 'Normal' ? 'selected' : '' ?>>Normal</option>
        <option value="Clog Detected" <?= $history['alarm_type'] === 'Clog Detected' ? 'selected' : '' ?>>Clog Detected</option>
        <option value="Flood Alarm" <?= $history['alarm_type'] === 'Flood Alarm' ? 'selected' : '' ?>>Flood Alarm</option>
      </select>

      <label>Triggered Time</label>
      <input type="datetime-local" name="triggered_time" value="<?= date('Y-m-d\TH:i', strtotime($history['triggered_time'])) ?>" required>

      <div class="form-buttons">
        <button type="submit" class="btn edit-btn">💾 Update</button>
        <a href="history.php" class="btn cancel-btn">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>
