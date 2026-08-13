<!DOCTYPE html>
<html>
<head>
    <title>Online Job Application</title>
</head>
<body>

<h2>Online Job Application Form</h2>

<form action="process.php" method="POST" enctype="multipart/form-data">

    Applicant ID:
    <input type="text" name="applicant_id"><br><br>

    Full Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="text" name="email"><br><br>

    Phone Number:
    <input type="text" name="phone"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Job Position:
    <select name="position">
        <option value="">Select Position</option>
        <option value="Software Developer">Software Developer</option>
        <option value="Web Developer">Web Developer</option>
        <option value="Database Administrator">Database Administrator</option>
        <option value="Network Engineer">Network Engineer</option>
    </select>
    <br><br>

    Educational Qualification:
    <input type="text" name="qualification"><br><br>

    Address:
    <textarea name="address"></textarea><br><br>

    Upload CV:
    <input type="file" name="cv"><br><br>

    <input type="submit" value="Apply">

</form>

</body>
</html>