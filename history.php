<?php
include 'database.php';
$result = $conn->query("SELECT * FROM history ORDER BY triggered_time DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>History | DrainSense</title>
  <link rel="stylesheet" href="css/dashboard.css" />
  <link rel="stylesheet" href="css/history.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    /* Circle Styles */
    .circle {
      display: inline-block;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 2px solid #ccc;
    }

    .green  { background-color: #28a745; }
    .orange { background-color: #fd7e14; }
    .red    { background-color: #dc3545; }
    .purple { background-color: #6f42c1; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 10px;
      text-align: center;
      border: 1px solid #ddd;
    }
    th {
      background-color: #f2f2f2;
    }
    tr:hover {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="logo-header">
    <div class="logo-button-container">
      <div class="logo-wrapper">
        <img src="DrainSense_Image/DrainSense_Logo.png" alt="DrainSense Logo" />
      </div>
      <div class="header-button-group">
        <a href="add_history.php" class="btn add-btn">➕ Add</a>
        <button type="button" class="btn edit-btn" onclick="editSelected()">✏️ Edit</button>
      </div>
    </div>
  </header>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="nav-links">
      <a href="dashboard.php"><i class="fas fa-th-large"></i>Dashboard</a>
      <a href="insights.php"><i class="fas fa-chart-line"></i>Insight</a>
      <a href="history.php"><i class="fas fa-calendar-alt"></i>History</a>
      <a href="contacts.php"><i class="fas fa-user-friends"></i>Contact Personnels</a>
      <a href="index.php"><i class="fas fa-arrow-left"></i>Back</a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <form method="POST" id="historyForm">
      <table>
        <thead>
          <tr>
            <th>Select</th>
            <th>ID</th>
            <th>Purok</th>
            <th>Water Level</th>
            <th>Water Flow</th>
            <th>Alarm Type</th>
            <th>Triggered Time</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><input type="checkbox" name="selected_ids[]" value="<?= $row['id'] ?>"></td>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['street']) ?></td>
              <td>
                <span class="circle 
                  <?= match($row['water_level']) {
                    'Low' => 'green',
                    'Medium' => 'orange',
                    'High' => 'red',
                    'Critical' => 'purple',
                    default => ''
                  } ?>" 
                  title="<?= $row['water_level'] ?>">
                </span>
              </td>
              <td>
                <span class="circle 
                  <?= match($row['water_flow']) {
                    'Smooth' => 'green',
                    'Moderate' => 'orange',
                    'Blocked' => 'red',
                    'Overflow' => 'purple',
                    default => ''
                  } ?>" 
                  title="<?= $row['water_flow'] ?>">
                </span>
              </td>
              <td><?= htmlspecialchars($row['alarm_type']) ?></td>
              <td><?= date('d-m-Y h:i:s A', strtotime($row['triggered_time'])) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </form>
  </div>

  <!-- Edit Button Logic -->
  <script>
    function editSelected() {
      const checkboxes = document.querySelectorAll('input[name="selected_ids[]"]:checked');
      if (checkboxes.length === 0) {
        alert("Please select one history entry to edit.");
      } else if (checkboxes.length > 1) {
        alert("Please select only one history entry.");
      } else {
        const selectedId = checkboxes[0].value;
        window.location.href = 'edit_history.php?id=' + selectedId;
      }
    }
  </script>

</body>
</html>
