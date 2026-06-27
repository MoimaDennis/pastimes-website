<?php
// createTable.php
// This script:
// 1. Drops tblUser if it exists
// 2. Creates tblUser fresh
// 3. Reads userData.txt and loads every line into tblUser
// Run by visiting: http://localhost/pastimes/createTable.php

include 'includes/DBConn.php';

echo "<h2 style='font-family:sans-serif;padding:20px;'>Pastimes — createTable.php</h2>";
echo "<pre style='font-family:monospace;padding:20px;font-size:14px;'>";

// STEP 1: Drop existing table
if ($conn->query("DROP TABLE IF EXISTS tblUser")) {
    echo "✓ Old tblUser dropped.\n";
} else {
    echo "✗ Could not drop tblUser: " . $conn->error . "\n";
}

// STEP 2: Create tblUser
$sql = "CREATE TABLE IF NOT EXISTS tblUser (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    phone         VARCHAR(20),
    role          ENUM('buyer','seller','admin') DEFAULT 'buyer',
    seller_status ENUM('pending','verified','suspended') DEFAULT 'pending'
)";

if ($conn->query($sql)) {
    echo "✓ tblUser created successfully.\n\n";
} else {
    echo "✗ Error creating tblUser: " . $conn->error . "\n";
}

// STEP 3: Open userData.txt and load into tblUser
$file = fopen("userData.txt", "r");

if ($file) {
    $inserted = 0;
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;

        // Split by TAB character
        $parts = explode("\t", $line);
        if (count($parts) < 6) continue;

        $full_name     = $conn->real_escape_string(trim($parts[0]));
        $email         = $conn->real_escape_string(trim($parts[1]));
        // Hash the plain text password from the file
        $password_hash = password_hash(trim($parts[2]), PASSWORD_DEFAULT);
        $phone         = $conn->real_escape_string(trim($parts[3]));
        $role          = $conn->real_escape_string(trim($parts[4]));
        $seller_status = $conn->real_escape_string(trim($parts[5]));

        $insert = "INSERT INTO tblUser
                   (full_name, email, password_hash, phone, role, seller_status)
                   VALUES
                   ('$full_name','$email','$password_hash','$phone','$role','$seller_status')";

        if ($conn->query($insert)) {
            $inserted++;
            echo "✓ Added: $full_name ($email)\n";
        } else {
            echo "✗ Failed: $full_name — " . $conn->error . "\n";
        }
    }
    fclose($file);
    echo "\n✓ Done! $inserted user(s) loaded from userData.txt.\n";
} else {
    echo "✗ Cannot open userData.txt — make sure it is in the pastimes/ folder.\n";
}

$conn->close();
echo "</pre>";
?>