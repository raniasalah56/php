
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding: 20px; }
        form { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        label { font-weight: bold; color: #333; display: inline-block; margin-bottom: 5px; }
        input[type="text"], input[type="password"], select, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        input[type="submit"], input[type="reset"] { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        input[type="submit"] { background-color: #4CAF50; color: white; }
        input[type="reset"] { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>

<form action="done.php" method="POST" enctype="multipart/form-data">

    <div>
        <label>First Name:</label><br>
        <input type="text" name="fname" placeholder="Enter your first name">
    </div>
    <br>

    <div>
        <label>Last Name:</label><br>
        <input type="text" name="lname" placeholder="Enter your last name">
    </div>
    <br>

    <div>
        <label>Address:</label><br>
        <textarea name="address" rows="4" placeholder="Enter your address"></textarea>
    </div>
    <br>

    <div>
        <label>Country:</label><br>
        <select name="country">
            <option value="">Select Country</option>
            <option value="Egypt">Egypt</option>
            <option value="USA">USA</option>
        </select>
    </div>
    <br>

    <div>
        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
    </div>
    <br>

    <div>
        <label>Skills:</label><br>
        <input type="checkbox" name="skills[]" value="PHP"> PHP
        <input type="checkbox" name="skills[]" value="MySQL"> MySQL
        <input type="checkbox" name="skills[]" value="HTML"> HTML
        <input type="checkbox" name="skills[]" value="CSS"> CSS
    </div>
    <br>

    <div>
        <label>User Name:</label><br>
        <input type="text" name="uname" placeholder="Enter username">
    </div>
    <br>

    <div>
        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Enter password">
    </div>
    <br>

    <div>
        <label>Code: Sh68So</label><br>
        <input type="text" name="code" placeholder="Enter your Code">
    </div>
    <br>

    <input type="submit" value="Submit">
    <input type="reset" value="Reset">

</form>

</body>
</html>
