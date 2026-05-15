<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Students</title>
</head>
<body class="bg-light">

<?php
include 'navbar.php';
?>

<div class="container mt-5">
  <h2 class="text-center mb-4"> Students Table</h2>

  <?php
  $students = [
    ["name" => "mahmoud", "age" => 24],
    ["name" => "nada",    "age" => 26],
    ["name" => "yara",    "age" => 28],
    ["name" => "mohammed","age" => 22],
  ];

  $columns = array_keys($students[0]);
  ?>

  <table class="table table-bordered table-hover table-striped text-center">

    <thead class="table-dark">
      <tr>
        <th>#</th>
        <?php
        foreach ($columns as $col) {
          echo "<th>" . strtoupper($col) . "</th>";
        }
        ?>
      </tr>
    </thead>

    <tbody>
      <?php
      foreach ($students as $number => $student) {

        $values = array_values($student);

        echo "<tr>";
        echo "<td>" . ($number + 1) . "</td>"; 

        foreach ($values as $value) {
          echo "<td>" . $value . "</td>";
        }

        echo "</tr>";
      }
      ?>
    </tbody>

  </table>

</div>

</body>
</html>
