<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Personnels | DrainSense</title>
  <link rel="stylesheet" href="css/dashboard.css" />
  <link rel="stylesheet" href="css/contacts.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- Header with Logo and Buttons -->
<header class="logo-header">
  <div class="logo-button-container">
    <div class="logo-wrapper">
      <img src="DrainSense_Image/DrainSense_Logo.png" alt="DrainSense Logo" />
    </div>
    <div class="header-button-group">
      <a href="add_contact.php" class="btn add-btn">➕ Add</a>
      <button type="submit" form="contactForm" class="btn delete-btn">🗑️ Delete</button>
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
    <form method="POST" action="delete_contact.php" id="contactForm">
      <table>
        <tr>
          <th>Select</th>
          <th>No.#</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Alarm Type</th>
          <th>Alarm Status</th>
          <th>Triggered Time</th>
        </tr>
        <?php
          $sql = "SELECT * FROM contacts";
          $result = $conn->query($sql);
          if ($result->num_rows > 0):
            while($row = $result->fetch_assoc()):
        ?>
          <tr>
            <td><input type="checkbox" name="selected_ids[]" value="<?= $row['id'] ?>"></td>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['alarm_type'] ?></td>
            <td><input type="checkbox" <?= strtolower($row['alarm_status']) === 'active' ? 'checked' : '' ?> disabled></td>
            <td><?= date('d-m-Y h:i:s A', strtotime($row['triggered_time'])) ?></td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="8">No contacts found.</td></tr>
        <?php endif; ?>
      </table>    
    </form>
  </div>

  <script>
    function editSelected() {
      const checkboxes = document.querySelectorAll('input[name="selected_ids[]"]:checked');
      if (checkboxes.length === 0) {
        alert("Please select one contact to edit.");
      } else if (checkboxes.length > 1) {
        alert("Please select only one contact to edit.");
      } else {
        const selectedId = checkboxes[0].value;
        window.location.href = 'edit_contact.php?id=' + selectedId;
      }
    }
  </script>

</body>
</html>
