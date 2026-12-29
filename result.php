
<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

function safe($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name = safe($_POST["name"] ?? "");
$email = safe($_POST["email"] ?? "");
$phone = safe($_POST["phone"] ?? "");
$dob = safe($_POST["dob"] ?? "");
$gender = safe($_POST["gender"] ?? "");
$course = safe($_POST["course"] ?? "");
$address = safe($_POST["address"] ?? "");

if (!$name || !$email || !$phone || !$dob ||
    !$gender || !$course || !$address ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone)) {
    exit("Invalid registration details. Please go back and try again.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Registration Successful!</h1>

    <h3>Student Details</h3>

    <p><b>Full Name:</b> <?= $name ?></p>
    <p><b>Email:</b> <?= $email ?></p>
    <p><b>Phone:</b> <?= $phone ?></p>
    <p><b>Date of Birth:</b> <?= $dob ?></p>
    <p><b>Gender:</b> <?= $gender ?></p>
    <p><b>Course:</b> <?= $course ?></p>
    <p><b>Address:</b> <?= nl2br($address) ?></p>

    <a href="index.php">
        <button type="button">Back to Registration</button>
    </a>
</div>

</body>
</html>
