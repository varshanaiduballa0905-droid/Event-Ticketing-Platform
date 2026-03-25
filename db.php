<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "event_ticketing";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (mysqli_query($conn, $sql)) {
    mysqli_select_db($conn, $dbname);

    // Create users table
    $users_table = "CREATE TABLE IF NOT EXISTS users (
        user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'organizer', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // Create events table
    $events_table = "CREATE TABLE IF NOT EXISTS events (
        event_id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        event_date DATETIME NOT NULL,
        location VARCHAR(255) NOT NULL,
        total_seats INT(11) NOT NULL,
        available_seats INT(11) NOT NULL,
        image VARCHAR(255),
        price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        organizer_id INT(11) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (organizer_id) REFERENCES users(user_id)
    )";

    // Create bookings table
    $bookings_table = "CREATE TABLE IF NOT EXISTS bookings (
        booking_id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        event_id INT(11) NOT NULL,
        tickets INT(11) NOT NULL,
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (event_id) REFERENCES events(event_id)
    )";

    mysqli_query($conn, $users_table);
    mysqli_query($conn, $events_table);
    mysqli_query($conn, $bookings_table);
}
?>