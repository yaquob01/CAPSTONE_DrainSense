<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $alarm_type = $_POST['alarm_type'];
  $alarm_status = isset($_POST['alarm_status']) ? 'Active' : 'Inactive';
  $triggered_time = $_POST['triggered_time'];

  $sql = "INSERT INTO contacts (name, phone, email, alarm_type, alarm_status, triggered_time)
          VALUES ('$name', '$phone', '$email', '$alarm_type', '$alarm_status', '$triggered_time')";

  if ($conn->query($sql) === TRUE) {
    header("Location: contacts.php");
    exit();
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Contact | DrainSense</title>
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
      background-color: #28a745;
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
    <h2>Add Contact</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" required>

      <label>Phone</label>
      <input type="text" name="phone" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Alarm Type</label>
      <select name="alarm_type" required>
        <option value="" disabled selected>Select Alarm Type</option>
        <option value="Normal">Normal</option>
        <option value="Clog Detected">Clog Detected</option>
        <option value="Flog Alarm">Flog Alarm</option>
      </select>

      <label><input type="checkbox" name="alarm_status"> Active</label>

      <label>Triggered Time</label>
      <input type="datetime-local" name="triggered_time" required>

      <div class="form-buttons">
        <button class="btn add-btn" type="submit">💾 Save</button>
        <a href="contacts.php" class="btn delete-btn">Cancel</a>
      </div>
    </form>
  </div>

</body>
</html>
