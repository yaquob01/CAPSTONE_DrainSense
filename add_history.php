<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $street = $_POST['street'];
  $water_level = $_POST['water_level'];
  $water_flow = $_POST['water_flow'];
  $alarm_type = $_POST['alarm_type'];
  $triggered_time = $_POST['triggered_time'];

  $stmt = $conn->prepare("INSERT INTO history (street, water_level, water_flow, alarm_type, triggered_time) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $street, $water_level, $water_flow, $alarm_type, $triggered_time);

  if ($stmt->execute()) {
    header("Location: history.php");
    exit();
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add History | DrainSense</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <style>
    <?php include 'css/history.css'; ?>

    .form-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: #f9f9f9;
      padding: 30px;
      max-width: 600px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }

    form label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    form input[type="text"],
    form input[type="datetime-local"],
    form select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .circle-options {
      display: flex;
      gap: 15px;
      margin: 10px 0 20px;
    }

    .circle input[type="radio"] {
      display: none;
    }

    .circle label {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: inline-block;
      cursor: pointer;
      border: 3px solid transparent;
      transition: transform 0.2s, border 0.2s;
    }

    .circle input[type="radio"]:checked + label {
      border: 3px solid #000;
      transform: scale(1.1);
    }

    .green { background-color: #28a745; }
    .orange { background-color: #fd7e14; }
    .red { background-color: #dc3545; }
    .purple { background-color: #6f42c1; }

    .form-buttons {
      margin-top: 20px;
      display: flex;
      gap: 10px;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Add History</h2>
    <form method="POST">
      <label>Purok</label>
      <select name="Purok" required>
        <option value="Purok 1">Purok 1</option>
        <option value="Purok 2">Purok 2</option>
        <option value="Purok 3">Purok 3</option>
        <option value="Purok 4">Purok 4</option>
        <option value="Purok 5">Purok 5</option>
      </select>

      <label>Water Level</label>
      <div class="circle-options">
        <div class="circle">
          <input type="radio" id="level-green" name="water_level" value="Low" required>
          <label for="level-green" class="green" title="Low"></label>
        </div>
        <div class="circle">
          <input type="radio" id="level-orange" name="water_level" value="Medium">
          <label for="level-orange" class="orange" title="Medium"></label>
        </div>
        <div class="circle">
          <input type="radio" id="level-red" name="water_level" value="High">
          <label for="level-red" class="red" title="High"></label>
        </div>
        <div class="circle">
          <input type="radio" id="level-purple" name="water_level" value="Critical">
          <label for="level-purple" class="purple" title="Critical"></label>
        </div>
      </div>

      <label>Water Flow</label>
      <div class="circle-options">
        <div class="circle">
          <input type="radio" id="flow-green" name="water_flow" value="Smooth" required>
          <label for="flow-green" class="green" title="Smooth"></label>
        </div>
        <div class="circle">
          <input type="radio" id="flow-orange" name="water_flow" value="Moderate">
          <label for="flow-orange" class="orange" title="Moderate"></label>
        </div>
        <div class="circle">
          <input type="radio" id="flow-red" name="water_flow" value="Blocked">
          <label for="flow-red" class="red" title="Blocked"></label>
        </div>
        <div class="circle">
          <input type="radio" id="flow-purple" name="water_flow" value="Overflow">
          <label for="flow-purple" class="purple" title="Overflow"></label>
        </div>
      </div>

      <label>Alarm Type</label>
      <select name="alarm_type" required>
        <option value="Normal">Normal</option>
        <option value="Clog Detected">Clog Detected</option>
        <option value="Flood Alarm">Flood Alarm</option>
      </select>

      <label>Triggered Time</label>
      <input type="datetime-local" name="triggered_time" required>

      <div class="form-buttons">
        <button type="submit" class="btn add-btn">💾 Save</button>
        <a href="history.php" class="btn delete-btn">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>
