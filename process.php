<?php
// Getting values from POST
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$phone   = $_POST['phone'] ?? '';
$gender  = $_POST['gender'] ?? '';
$course  = $_POST['course'] ?? '';
$address = $_POST['address'] ?? '';
$dob     = $_POST['dob'] ?? '';
$langArr = $_POST['lang'] ?? [];

$languages = implode(", ", $langArr);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="center">Registration Successful</h1>
    <main class="container">
        <section class="card">
            <h2>Submitted Details</h2>
            <table class="biodata-table">
                <tr><th>Full Name</th><td><?php echo htmlspecialchars($name); ?></td></tr>
                <tr><th>Email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
                <tr><th>Mobile</th><td><?php echo htmlspecialchars($phone); ?></td></tr>
                <tr><th>Gender</th><td><?php echo htmlspecialchars($gender); ?></td></tr>
                <tr><th>Course</th><td><?php echo htmlspecialchars($course); ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo htmlspecialchars($dob); ?></td></tr>
                <tr><th>Languages Known</th><td><?php echo htmlspecialchars($languages); ?></td></tr>
                <tr><th>Address</th><td><?php echo nl2br(htmlspecialchars($address)); ?></td></tr>
            </table>
        </section>
    </main>
</body>
</html>
