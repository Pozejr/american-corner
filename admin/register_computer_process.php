<?php
include 'db.php'; // Include your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comp_name = $_POST['comp_name'];
    $serial_no = $_POST['serial_no'];

    // Check if the computer name or serial number already exists
    $check_sql = "SELECT * FROM computer WHERE comp_name = ? OR serial_no = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss", $comp_name, $serial_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "This computer name or serial number already exists. Please choose a different one.";
    } else {
        // SQL to insert computer name and serial number into the table
        $sql = "INSERT INTO computer (comp_name, serial_no) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $comp_name, $serial_no);

        if ($stmt->execute() === TRUE) {
            echo "Computer registered successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();

    // Redirect back to the form page after processing
    header("Location: admin.php");
    exit();
}
