    <style>
        .result {
            font-family: Arial, sans-serif;
            background: white;
            max-width: 400px;
            margin: 40px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .result h2 {
            color: #4CAF50;
            margin-bottom: 15px;
        }

        .result p {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        .result span {
            font-weight: bold;
            color: #2196F3;
        }
    </style>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname    = $_POST['fname'];
    $lname    = $_POST['lname'];
    $address  = $_POST['address'];
    $country  = $_POST['country'];
    $gender   = $_POST['gender'];
    $skills   = $_POST['skills'];
    $uname    = $_POST['uname'];
    $password = $_POST['password'];
    $code     = $_POST['code'];

    echo "
    <div class='result'>
        <p>First Name: <span>$fname</span></p>
        <p>Last Name: <span>$lname</span></p>
        <p>Address: <span>$address</span></p>
        <p>Country: <span>$country</span></p>
        <p>Gender: <span>$gender</span></p>
        <p>Skills: <span>" . implode(", ", $skills) . "</span></p>
        <p>Code: <span>$code</span></p>
    </div>
    ";
}
?>
