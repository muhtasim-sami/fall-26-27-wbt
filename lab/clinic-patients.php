
<?php

// ===== Task 1: Connect to MySQL, create and select database =====

try {
    $conn = mysqli_connect("localhost", "root", "");
    mysqli_set_charset($conn, "utf8mb4");

    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS clinic");
    mysqli_select_db($conn, "clinic");

} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}


// ===== Task 2: Create patients table =====

$sql = "CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    department VARCHAR(50) NOT NULL
)";

mysqli_query($conn, $sql);


// ===== Task 3 (Create): Insert four patients =====

$patients = [
    ["Sami", 25, "Medicine"],
    ["Imr", 33, "Neurology"],
    ["Tonu", 40, "Orthopedics"],
    ["Ahnaf", 15, "Surgery"]
];

$stmt = mysqli_prepare($conn,
    "INSERT INTO patients (name, age, department)
     VALUES (?, ?, ?)"
);

foreach ($patients as $patient) {

    $name = $patient[0];
    $age = $patient[1];
    $department = $patient[2];

    mysqli_stmt_bind_param($stmt, "sis",
        $name, $age, $department);

    mysqli_stmt_execute($stmt);

    echo "New patient added. ID: " .
         mysqli_insert_id($conn) . "<br>";
}

mysqli_stmt_close($stmt);


// ===== Task 4 (Read): Show patients aged 40 or older =====

$minAge = 10;

$stmt = mysqli_prepare($conn,
    "SELECT * FROM patients WHERE age >= ?"
);

mysqli_stmt_bind_param($stmt, "i", $minAge);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

echo "<h3>Patients aged 10 or older</h3>";

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Department</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr><td>" . $row["id"] . "</td><td>"
        . htmlspecialchars($row["name"]) . "</td><td>"
        . $row["age"] . "</td><td>"
        . htmlspecialchars($row["department"]) . "</td></tr>";
}

echo "</table>";

mysqli_stmt_close($stmt);


// ===== Task 5 (Update): Change department of ID 1 =====

$id = 1;
$newDepartment = "Cardiology";

$stmt = mysqli_prepare($conn,
    "UPDATE patients SET department = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "si", $newDepartment, $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt)
    . " row updated</p>";

mysqli_stmt_close($stmt);


// ===== Task 6 (Delete): Remove patient with ID 4 =====

$id = 4;

$stmt = mysqli_prepare($conn,
    "DELETE FROM patients WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt)
    . " row deleted</p>";

mysqli_stmt_close($stmt);


// ===== Task 7: Show all patients and close connection =====

$result = mysqli_query($conn,
    "SELECT * FROM patients ORDER BY id"
);

echo "<h3>All Patients After Update and Delete</h3>";

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Department</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr><td>" . $row["id"] . "</td><td>"
        . htmlspecialchars($row["name"]) . "</td><td>"
        . $row["age"] . "</td><td>"
        . htmlspecialchars($row["department"]) . "</td></tr>";
}

echo "</table>";

mysqli_close($conn);

?>
