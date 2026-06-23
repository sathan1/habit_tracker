<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';

// Connect to MySQL server
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$dbname = 'habit_tracker_db';
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$conn->select_db($dbname);

// Create tables
$table_habits = "CREATE TABLE IF NOT EXISTS habits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type ENUM('boolean', 'number') NOT NULL DEFAULT 'boolean',
    color VARCHAR(7) DEFAULT '#4CAF50',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_habits);

$table_logs = "CREATE TABLE IF NOT EXISTS habit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    habit_id INT NOT NULL,
    log_date DATE NOT NULL,
    value VARCHAR(255) NOT NULL,
    UNIQUE KEY unique_log (habit_id, log_date),
    FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE
)";
$conn->query($table_logs);

// Check if default habits exist, if not create them
$result = $conn->query("SELECT COUNT(*) as count FROM habits");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    $conn->query("INSERT INTO habits (name, type, color) VALUES ('No Porn', 'boolean', '#FF5252')");
    $conn->query("INSERT INTO habits (name, type, color) VALUES ('Sleep (Hours)', 'number', '#448AFF')");
    $conn->query("INSERT INTO habits (name, type, color) VALUES ('Drink Water', 'boolean', '#00BCD4')");
    $conn->query("INSERT INTO habits (name, type, color) VALUES ('Workout', 'boolean', '#FF9800')");
}
?>
