<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit();
}

global $connect;

// Function to add sample playgrounds and time slots
function add_sample_playgrounds($activity_id) {
    global $connect;
    
    // Sample playgrounds data
    $playgrounds = [
        [
            'name' => 'Main Court',
            'location' => 'North Wing',
            'type' => 'Standard'
        ],
        [
            'name' => 'Premium Court',
            'location' => 'South Wing',
            'type' => 'Premium'
        ],
        [
            'name' => 'Training Court',
            'location' => 'East Wing',
            'type' => 'Training'
        ]
    ];
    
    // Add playgrounds
    foreach ($playgrounds as $playground) {
        $query = "INSERT INTO playgrounds (activity_id, name, location, type) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "isss", $activity_id, $playground['name'], $playground['location'], $playground['type']);
        
        if (mysqli_stmt_execute($stmt)) {
            $playground_id = mysqli_insert_id($connect);
            
            // Add time slots for each playground
            $start_times = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
            
            foreach ($start_times as $start_time) {
                $end_time = date('H:i', strtotime($start_time . ' +1 hour'));
                $price = rand(20, 50); // Random price between 20 and 50
                
                $slot_query = "INSERT INTO activity_time_slots (playground_id, start_time, end_time, price, status) 
                              VALUES (?, ?, ?, ?, 'available')";
                $slot_stmt = mysqli_prepare($connect, $slot_query);
                mysqli_stmt_bind_param($slot_stmt, "issd", $playground_id, $start_time, $end_time, $price);
                mysqli_stmt_execute($slot_stmt);
            }
        }
    }
}

// Check if activity_id is provided
if (isset($_GET['activity_id'])) {
    $activity_id = (int)$_GET['activity_id'];
    
    // Verify activity exists
    $check_query = "SELECT id FROM activities WHERE id = ?";
    $check_stmt = mysqli_prepare($connect, $check_query);
    mysqli_stmt_bind_param($check_stmt, "i", $activity_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Add sample playgrounds and time slots
        add_sample_playgrounds($activity_id);
        
        // Redirect back to choose playground page
        header("Location: choose-playground.php?activity_id=" . $activity_id);
        exit();
    }
}

// If no activity_id or invalid activity_id, redirect to activities page
header('Location: activities.php');
exit();
?> 