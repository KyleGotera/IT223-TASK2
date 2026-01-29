<?php
    require "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOTERA - TASK 2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>



    <div class="container mt-5">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>EMAIL</th>
                    <th>PASSWORD</th>
                    <th>CONTACT</th>
                    <th>GENDER</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, name, email, password, contact, gender  FROM usertbl"; 
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th>" . ($row['id']) . "</th>";
                        echo "<td>" . ($row['name']) . "</td>";
                        echo "<td>" . ($row['email']) . "</td>";
                        echo "<td>" . ($row['password']) . "</td>";
                        echo "<td>" . ($row['contact']) . "</td>";
                        echo "<td>" . ($row['gender']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No Data</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

<?php

$conn->close();
?>
    
</body>
</html>