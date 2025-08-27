<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "trip";

  // Database connection
  $con = new mysqli($servername, $username, $password, $dbname);

  if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
  }

  // Collect form data safely
  $name = trim($_POST['name']);
  $age = intval($_POST['age']);
  $gender = $_POST['gender'];
  $email = trim($_POST['email']);
  $countryCode = $_POST['countryCode'] ?? '';
  $phone = trim($countryCode . ' ' . $_POST['phone']);
  $desc = $_POST['desc'];

  // Prepare SQL statement
  $sql = "INSERT INTO triptable (name, age, gender, email, phone, other, date) 
            VALUES (?, ?, ?, ?, ?, ?, current_timestamp())";

  $stmt = $con->prepare($sql);
  if ($stmt === false) {
    die("Statement preparation failed: " . $con->error);
  }

  // Bind parameters
  $stmt->bind_param("sissss", $name, $age, $gender, $email, $phone, $desc);

  // Execute query
  if ($stmt->execute()) {
    echo "<p style='color:green;text-align:center;'>Thanks for submitting your form. We are happy to see you joining for
        the trip!</p>";
  } else {
    echo "<p style='color:red;text-align:center;'>Error: " . $stmt->error . "</p>";
  }

  $stmt->close();
  $con->close();
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome to Travel Form</title>
    <link rel="stylesheet" href="style.css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600&family=Playwrite+HU:wght@100..400&display=swap"
      rel="stylesheet"
    />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="triplogo (1).png" />
  </head>
  <body>
    <!-- Background Image -->
    <img class="pic1" src="pic1.jpg" alt="Natural background" />

    <div class="container">
      <h1>Trip Registration Form</h1>
      <p>
       Fill the form below to register for the trip.
      </p>

      <form id="tripForm" method="post" action="">
        <label for="name">Full Name</label>
        <input
          type="text"
          name="name"
          id="name"
          placeholder="Enter your name"
          required
        />

        <label for="age">Age</label>
        <input
          type="number"
          name="age"
          id="age"
          placeholder="Enter your age"
          min="1"
          max="100"
          required
        />

        <label for="gender">Gender</label>
        <select name="gender" id="gender" required>
          <option value="" disabled selected>Select your gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>

        <label for="email">Email</label>
        <input
          type="email"
          name="email"
          id="email"
          placeholder="Enter your email"
          required
        />

        <label for="phone">Phone Number</label>
        <div class="phone-wrapper">
          <select name="countryCode" id="countryCode" required>
            <option value="+880" selected>🇧🇩 +880</option>
            <option value="+91">🇮🇳 +91</option>
            <option value="+1">🇺🇸 +1</option>
            <option value="+44">🇬🇧 +44</option>
            <option value="+61">🇦🇺 +61</option>
          </select>
          <input
            type="tel"
            name="phone"
            id="phone"
            placeholder="Enter your phone number"
            pattern="^\+\d{1,3}\s[0-9]{8,12}$"
            required
          />
        </div>

        <label for="desc">Additional Information</label>
        <textarea
          name="desc"
          id="desc"
          placeholder="Write any other details here..."
          rows="4"
        ></textarea>

        <button type="submit" class="btn">Submit</button>
      </form>
    </div>

    <script src="index.js"></script>

  </body>
</html>

