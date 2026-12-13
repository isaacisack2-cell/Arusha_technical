<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form action="/register-student" method="post">
            @csrf
            <div class="input-group">
                <input type="text" placeholder=" " name="Fname" id="Fname" required>
                <label for="Fname">First Name</label>
            </div>

            <div class="input-group">
                <input type="text" placeholder=" " name="Mname" id="Mname" required>
                <label for="Mname">Middle Name</label>
            </div>

            <div class="input-group">
                <input type="text" placeholder=" " name="Lname" id="Lname" required>
                <label for="Lname">Last Name</label>
            </div>

            <div class="input-group">
                <select name="course" id="course" required>
                    <option disabled selected>-- select course --</option>
                    <option value="information technology">Information Technology</option>
                    <option value="computer science">Computer Science</option>
                    <option value="biomedical">Biomedical</option>
                    <option value="civil engineering">Civil Engineering</option>
                    <option value="mechatronics">Mechactronics</option>
                    <option value="electrical engineering">Electrical Engineering</option>
                    <option value="hotel management">Hotel Management</option>
                    <option value="tour guiding">Tour Guiding</option>
                </select>
            </div>

            <div class="input-group">
                <input type="email" placeholder=" " name="email" id="email" required>
                <label for="email">Email Address</label>
            </div>

            <div class="input-group">
                <input type="number" name="age" id="age" min="12" max="100" value="20" required>
                <label for="age">Age</label>
            </div>

            <div class="input-group">
                <input type="radio" name="gender" value="female" id="male" required>
                <label for="male">Male</label>
                <input type="radio" name="gender" value="female" id="female">
                <label for="female">Female</label>
            </div>

            <button type="submit">REGISTER</button>
        </form>
    </div>
</body>
</html>