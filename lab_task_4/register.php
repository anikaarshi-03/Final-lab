<?php
    $errors = [];
    $cookie_message = "";

    if (isset($_POST['submit'])) {

        if (empty($_POST['student_name'])) {
            $errors[] = "Student Name is required.";
        }elseif (!preg_match("/^[A-Za-z ]+$/", $_POST['student_name'])) {
            $errors[] = "Student Name should contain only letters and spaces.";
        }

        if (empty($_POST['student_id'])) {
            $errors[] = "Student ID is required.";
        } elseif (strlen($_POST['student_id']) < 6) {
            $errors[] = "Student ID must be at least 6 characters.";
        }

        if (empty($_POST['email'])) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if (empty($_POST['department'])) {
            $errors[] = "Please select a department.";
        }

        if (empty($_POST['password'])) {
            $errors[] = "Password is required.";
        } elseif (strlen($_POST['password']) < 8) {
            $errors[] = "Password must be at least 8 characters.";
        }

        if ($_POST['password'] !== $_POST['confirm_password']) {
            $errors[] = "Passwords do not match.";
        }

        if (empty($errors)) {
            setcookie("student_name", $_POST['student_name'], time() + 3600, "/");
            setcookie("student_id", $_POST['student_id'], time() + 3600, "/");
            setcookie("email", $_POST['email'], time() + 3600, "/");
            setcookie("department", $_POST['department'], time() + 3600, "/");

            $_COOKIE['student_name'] = $_POST['student_name'];   // ADD
            $_COOKIE['student_id']   = $_POST['student_id'];     // ADD
        }
    }

        if (isset($_POST['clear_cookie'])) {
            setcookie("student_name", "", time() - 3600, "/");
            setcookie("student_id", "", time() - 3600, "/");
            setcookie("email", "", time() - 3600, "/");
            setcookie("department", "", time() - 3600, "/");

            unset($_COOKIE['student_name']);
            unset($_COOKIE['student_id']);

            $cookie_message = "Cookie deleted successfully.";
        }
?>
<!DOCTYPE html>
<html>

<head>
  <title>Student Registration</title>
</head>

<body>
  <h2>Student Registration Form</h2>
  <?php if (!empty($errors)): ?>
  <ul style="color:red;">
    <?php foreach ($errors as $error): ?>
    <li><?php echo $error; ?></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>

  <?php if (!empty($cookie_message)): ?>
  <p><?php echo $cookie_message; ?></p>
  <?php endif; ?>

  <?php if (isset($_COOKIE['student_name']) && isset($_COOKIE['student_id'])): ?>
  <h3>Welcome Back!</h3>
  <p>Student Name: <?php echo htmlspecialchars($_COOKIE['student_name']); ?></p>
  <p>Student ID: <?php echo htmlspecialchars($_COOKIE['student_id']); ?></p>
  <?php else: ?>
  <p>No saved student information found.</p>
  <?php endif; ?>


  <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

    <label>Student Name:</label> <input type="text" name="student_name"><br><br>
    <small id="name-error"></small><br><br>
    <label>Student ID:</label> <input type="text" name="student_id"><br><br>
    <small id="id-error"></small><br><br>
    <label>Email:</label> <input type="email" name="email"><br><br>
    <small id="email-error"></small><br><br>
    <label>Department:</label>
    <Select name="department">
      <option value="">Select</option>
      <option value="CSE">CSE</option>
      <option value="EEE">EEE</option>
      <option value="BBA">BBA</option>
    </select><br><br>
    <label>Password:</label> <input type="password" name="password"><br><br>
    <small id="password-error"></small><br><br>
    <label>Confirm Password:</label> <input type="password" name="confirm_password"><br><br>
    <small id="confirm-password-error"></small><br><br>
    <input type="submit" name="submit" value="Submit"><br><br>
  </form>

  <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
    <input type="submit" name="clear_cookie" value="Clear Cookie">
  </form>

</body>

</html>