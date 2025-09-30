<?php
$host = "localhost";
$user = "root";       // apna DB user
$pass = "";           // apna DB password
$dbname = "salma_db"; // apna DB name

// Connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to create tables if not exists
function createTablesIfNeeded($conn) {
    // ✅ User table (singular, consistent)
    $user_table_sql = "CREATE TABLE IF NOT EXISTS user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB";

    // ✅ Income table
    $income_table_sql = "CREATE TABLE IF NOT EXISTS inco (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        source VARCHAR(255),
        date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_inco_user FOREIGN KEY (user_id) REFERENCES user(id) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
    ) ENGINE=InnoDB";

    // ✅ Expenses table
    $expenses_table_sql = "CREATE TABLE IF NOT EXISTS exps (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        category VARCHAR(255) NOT NULL,
        date DATE NOT NULL,
        is_savings TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_exps_user FOREIGN KEY (user_id) REFERENCES user(id) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
    ) ENGINE=InnoDB";

    // Run queries
    if (!$conn->query($user_table_sql)) {
        die("Error creating user table: " . $conn->error);
    }

    if (!$conn->query($income_table_sql)) {
        die("Error creating inco table: " . $conn->error);
    }

    if (!$conn->query($expenses_table_sql)) {
        die("Error creating exps table: " . $conn->error);
    }
}

// Call the function
createTablesIfNeeded($conn);
?>
