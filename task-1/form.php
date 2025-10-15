<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Registration Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php

require 'mysql.php';

// Variables
$fnameErr = $lnameErr = $emailErr = $passwordErr = $cpasswordErr = $phoneErr = $genderErr = $donerErr = "";
$fname = $lname = $email = $password = $cpassword = $phone = $gender = $doner = "";

// function input
function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Form validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // First Name
    if (empty($_POST["fname"])) $fnameErr = "First name is required";
    else {
        $fname = test_input($_POST["fname"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$fname)) $fnameErr = "Only letters and spaces allowed";
    }

    // Last Name
    if (empty($_POST["lname"])) $lnameErr = "Last name is required";
    else {
        $lname = test_input($_POST["lname"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$lname)) $lnameErr = "Only letters and spaces allowed";
    }

    // Email 
    if (empty($_POST["email"])) $emailErr = "Email is required";
    else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid email format";
    }

    // Password
    if (empty($_POST["password"])) $passwordErr = "Password is required";
    else {
        $password = test_input($_POST["password"]);
        if (strlen($password)<6) $passwordErr = "Password must be at least 6 characters";
    }

    // Confirm Password
    if (empty($_POST["cpassword"])) $cpasswordErr = "Confirm password is required";
    else {
        $cpassword = test_input($_POST["cpassword"]);
        if ($password !== $cpassword) $cpasswordErr = "Passwords do not match";
    }

    // Phone
    if (empty($_POST["phone"])) $phoneErr = "Phone number is required";
    else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^[0-9]{11}$/",$phone)) $phoneErr = "Enter a valid 11-digit phone number";
    }

    // Gender
    if (empty($_POST["gender"])) $genderErr = "Gender is required";
    else $gender = test_input($_POST["gender"]);

    // Checkbox
    $doner = isset($_POST["doner"]) ? test_input($_POST["doner"]) : "";
    if (!$doner) $donerErr = "You must agree to terms";

    // Success
    if(!$fnameErr && !$lnameErr && !$emailErr && !$passwordErr && !$cpasswordErr && !$phoneErr && !$genderErr && !$donerErr){
        echo "<div class='alert alert-success text-center mt-3'>Form submitted successfully!</div>";
        // Database insert code can go here
    }
}
?>
<?php
require __DIR__ . '/vendor/autoload.php'; // composer autoload include

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
?>


<div class="container mt-5">
  <div class="card shadow-lg p-4 rounded-4">
    <h3 class="text-center mb-4 text-primary">Employee Registration Form</h3>

    <!-- input form -->
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

      <div class="mb-3">
        <label for="fname" class="form-label">First Name</label>
        <input type="text" required class="form-control" name="fname" id="fname" placeholder="Enter first name" value="<?php echo $fname; ?>">
        <span class="text-danger"><?php echo $fnameErr; ?></span>
      </div>

      <div class="mb-3">
        <label for="lname" class="form-label">Last Name</label>
        <input type="text" class="form-control" name="lname" id="lname" placeholder="Enter last name" required value="<?php echo $lname; ?>">
        <span class="text-danger"><?php echo $lnameErr; ?></span>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email"required class="form-control" name="email" id="email" placeholder="example@email.com" value="<?php echo $email; ?>">
        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        <span class="text-danger"><?php echo $emailErr; ?></span>
      </div>

      <div class="mb-3">
        <label for="pass" class="form-label">Password</label>
        <input type="password"required class="form-control" name="password" id="pass" placeholder="Enter password">
        <span class="text-danger"><?php echo $passwordErr; ?></span>
      </div>

      <div class="mb-3">
        <label for="cpass" class="form-label">Confirm Password</label>
        <input type="password"required class="form-control" name="cpassword" id="cpass" placeholder="Confirm password">
        <span class="text-danger"><?php echo $cpasswordErr; ?></span>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="tel" required class="form-control" name="phone" id="phone" placeholder="Enter phone number" value="<?php echo $phone; ?>">
        <span class="text-danger"><?php echo $phoneErr; ?></span>
      </div>

      <div class="mb-3">
        <label class="form-label d-block">Gender</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input"required type="radio" name="gender" id="male" value="Male" <?php if($gender=="Male") echo "checked"; ?>>
          <label class="form-check-label" for="male">Male</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input"required type="radio" name="gender" id="female" value="Female" <?php if($gender=="Female") echo "checked"; ?>>
          <label class="form-check-label" for="female">Female</label>
        </div>
        <span class="text-danger"><?php echo $genderErr; ?></span>
      </div>

      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" name="doner" id="exampleCheck1" value="1" <?php if($doner) echo "checked"; ?>>
        <label class="form-check-label" for="exampleCheck1">Agree to terms and conditions</label>
        <span class="text-danger"><?php echo $donerErr; ?></span>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
