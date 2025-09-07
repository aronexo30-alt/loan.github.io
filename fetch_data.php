<?php
include 'connect.php'; // Include your database connection

$sql = "SELECT name, phone, balance FROM balance WHERE id = 1"; // Example query
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "Name: " . $row["name"]. " - Phone: " . $row["phone"]. " - Balance: " . $row["balance"]. "<br>";
    }
} else {
    echo "0 results";
}
$conn->close();
?>