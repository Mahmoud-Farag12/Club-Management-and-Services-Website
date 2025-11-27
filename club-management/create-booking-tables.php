<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit();
}

global $connect;

// Create playgrounds table if not exists
$create_playgrounds = "CREATE TABLE IF NOT EXISTS `playgrounds` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `activity_id` int(11) NOT NULL,
    `name` varchar(100) NOT NULL,
    `location` varchar(255) NOT NULL,
    `type` varchar(50) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `activity_id` (`activity_id`),
    CONSTRAINT `playgrounds_ibfk_1` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// Create activity_time_slots table if not exists
$create_time_slots = "CREATE TABLE IF NOT EXISTS `activity_time_slots` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `playground_id` int(11) NOT NULL,
    `start_time` time NOT NULL,
    `end_time` time NOT NULL,
    `price` decimal(10,2) NOT NULL,
    `status` enum('available','booked') DEFAULT 'available',
    PRIMARY KEY (`id`),
    KEY `playground_id` (`playground_id`),
    CONSTRAINT `activity_time_slots_ibfk_1` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// Create activity_bookings table if not exists
$create_bookings = "CREATE TABLE IF NOT EXISTS `activity_bookings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `activity_id` int(11) NOT NULL,
    `playground_id` int(11) NOT NULL,
    `time_slot_id` int(11) NOT NULL,
    `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
    `status` enum('pending','confirmed','canceled') DEFAULT 'confirmed',
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `activity_id` (`activity_id`),
    KEY `playground_id` (`playground_id`),
    KEY `time_slot_id` (`time_slot_id`),
    CONSTRAINT `activity_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `activity_bookings_ibfk_2` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
    CONSTRAINT `activity_bookings_ibfk_3` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE,
    CONSTRAINT `activity_bookings_ibfk_4` FOREIGN KEY (`time_slot_id`) REFERENCES `activity_time_slots` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

// Execute table creation queries
$success = true;
$message = '';

try {
    // Create playgrounds table
    if (!mysqli_query($connect, $create_playgrounds)) {
        throw new Exception("Error creating playgrounds table: " . mysqli_error($connect));
    }
    
    // Create time slots table
    if (!mysqli_query($connect, $create_time_slots)) {
        throw new Exception("Error creating time slots table: " . mysqli_error($connect));
    }
    
    // Create bookings table
    if (!mysqli_query($connect, $create_bookings)) {
        throw new Exception("Error creating bookings table: " . mysqli_error($connect));
    }
    
    $message = '<div class="alert alert-success">All tables created successfully!</div>';
    
} catch (Exception $e) {
    $success = false;
    $message = '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Booking Tables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2>Create Booking Tables</h2>
                <?= $message ?>
                
                <?php if ($success): ?>
                    <div class="mt-3">
                        <a href="activities.php" class="btn btn-primary">Return to Activities</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html> 