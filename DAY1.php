<?php
echo "Welcome to PHP";
echo" <br>";

$x = 5;           
$y = 'Welcome ';  
$z = true;        
echo gettype($x) . "<br>";   
echo gettype($y) . "<br>";   
echo gettype($z) . "<br>";   


define("INSTITUTE", "ITI");
echo INSTITUTE . "<br>";     

echo "is set? ";
var_dump(isset($x));   
echo "<br>";

echo "is empty? ";
var_dump(empty($x));   
echo "<br>";

echo "<hr>";

for ($i = 0; $i <= 15; $i++) {
    echo $i . " <br>";
}

echo "<hr>";

$j = 0;
while ($j <= 15) {
    echo $j ;
    echo " <br>";
    $j++;   
}

echo "<br><hr>";
$m = 40;
$n = 15;
$result = $m + $n; 

echo "Sum of $m + $n = $result ";
if ($result > 50) {
    echo "Accepted ";
} else {
    echo "Not Accepted";
}

echo " <br>";
echo"<hr>";
$employees = [
    ["name" => "Miss.rania", "salary" => 10000],
    ["name" => "Miss. aya", "salary" => 13000],
    ["name" => "Miss. shahd", "salary" => 1400],
];
 

echo "<table border='1'>";
 
foreach ($employees as $emp) {
    echo "<tr>
            <td>Salary of {$emp['name']} is</td>
            <td>{$emp['salary']}$</td>
          </tr>";
}
 
echo "</table>";
echo " <br>";
echo"<hr>";
function numberToString($num) {
    return strval($num);   
}
$result1 = numberToString(123);
$result2 = numberToString(999);
echo "Result: " . $result1 . "  Type: " . gettype($result1) . "<br>";
echo "Result: " . $result2 . "  Type: " . gettype($result2) . "<br>";
echo "<hr>";

function reverseMe($text) {
    return strrev($text);   
}
echo "Reversed word: " . reverseMe("ITI") . "<br>";
echo "Reversed word: " . reverseMe("HELLO") . "<br>";
$str = "track track track iti track";

echo strrev($str) . "<br>";

echo "Count of 'track': " . substr_count($str, "track") . "<br>";


$char = "a";
echo "Count of 'a': " . substr_count($str, $char) . "<br>";

echo "Position of 'a': " . strpos($str, $char) . "<br>";

echo "<hr>";
$arr = [22, 25, 28, 15, 27, 19, 13, 10, 0, 2, 1];

sort($arr);

$reversedArr = array_reverse($arr);

echo "Max " . max($arr) .  "<br>";
echo "Min " . min($arr) .  "<br>";

$sum = array_sum($arr);

$avg = $sum / count($arr);

echo "Sum: $sum | Average: $avg <br>";

$evens = [];   
$odds  = [];   

foreach ($arr as $val) {
    if ($val % 2 == 0) {
        $evens[] = $val;
    } else {
        $odds[] = $val;
    }
}

echo "Max Even: " . (empty($evens) ? "None" : max($evens)) . "<br>";
echo "Max Odd: "  . (empty($odds)  ? "None" : max($odds))  . "<br>";

echo "<hr>";


$names = ["rania", "nada", "dalia", "heba", "salsabeel"];

sort($names);

$names = array_reverse($names);
echo "<table border='1' style='border-collapse:collapse; padding:5px;'>
        <tr>
            <th style='padding:6px;'>ID</th>
            <th style='padding:6px;'>Name</th>
        </tr>";

foreach ($names as $index => $name) {
    echo "<tr>
            <td style='padding:6px; text-align:center;'>$index</td>
            <td style='padding:6px;'>$name</td>
          </tr>";
}
echo "</table>";
echo "<hr>";
$data = [
    ["name" => "rania",   "age" => 23, "address" => "arish"],
    ["name" => "aya",   "age" => 22, "address" => "arish"],
    ["name" => "shahd", "age" => 19, "address" => "Arish"],
];


usort($data, function($a, $b) {
    return $a['name'] <=> $b['name'];   
});

echo "<table border='1' style='border-collapse:collapse;'>
        <tr>
            <th >ID</th>
            <th'>Name</th>
            <th'>Age</th>
            <th'>Address</th>
        </tr>";

foreach ($data as $id => $row) {
    echo "<tr>
            <td style='padding:6px; text-align:center;'>$id</td>
            <td style='padding:6px;'>{$row['name']}</td>
            <td style='padding:6px; text-align:center;'>{$row['age']}</td>
            <td style='padding:6px;'>{$row['address']}</td>
          </tr>";
}

echo "</table>";

echo "<hr>";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $address = $_POST['address'];

    echo "<table border='1'>";

    echo "<tr>
            <th>Name</th>
            <th>Age</th>
            <th>Address</th>
          </tr>";

    echo "<tr>
            <td>$name</td>
            <td>$age</td>
            <td>$address</td>
          </tr>";

    echo "</table>";
}
?>
