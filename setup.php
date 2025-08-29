<?php
require_once 'php/database.php';

// SQL to create table
$sql_create_table = "CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(200) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);";

if (mysqli_query($link, $sql_create_table)) {
    echo "Table users created successfully or already exists.<br>";
} else {
    echo "ERROR: Could not able to execute $sql_create_table. " . mysqli_error($link) . "<br>";
}

// Sample data
$users = [
    [
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT)
    ],
    [
        'name' => 'Jane Smith',
        'email' => 'jane.smith@example.com',
        'password' => password_hash('password456', PASSWORD_DEFAULT)
    ]
];

foreach ($users as $user) {
    $sql_insert_data = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql_insert_data)){
        mysqli_stmt_bind_param($stmt, "sss", $user['name'], $user['email'], $user['password']);

        if(mysqli_stmt_execute($stmt)){
            echo "User " . $user['name'] . " inserted successfully.<br>";
        } else{
            echo "ERROR: Could not able to execute for user " . $user['name'] . ". " . mysqli_error($link) . "<br>";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($link);
?>