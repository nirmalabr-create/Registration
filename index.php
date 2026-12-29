
<!DOCTYPE html>
<html>
<head>
    <title>Online Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="container">
    <h1>Student Registration Form</h1>
    <p>Please fill in your details below.</p>

    <form action="result.php" method="POST" id="regForm">

        <label>Full Name</label>
        <input type="text" name="name" id="name"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" id="phone"
               placeholder="Enter 10 digit number"
               pattern="[0-9]{10}" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>BCA</option>
            <option>BBA</option>
            <option>B.Tech</option>
            <option>B.Sc</option>
            <option>MCA</option>
        </select>

        <label>Address</label>
        <textarea name="address" rows="4"
                  placeholder="Enter your address"
                  required></textarea>

        <button type="submit">Submit Registration</button>
        <button type="reset" class="reset">Reset</button>

    </form>
</div>

<script src="script.js"></script>
</body>
</html>
