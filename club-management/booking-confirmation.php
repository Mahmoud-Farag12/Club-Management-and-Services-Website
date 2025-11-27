<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Add booking CSS
echo '<link rel="stylesheet" href="' . base_url('css/booking.css') . '">';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

global $connect;

// Get booking ID from URL
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;

if (!$booking_id) {
    header('Location: activities.php');
    exit();
}

// Fetch booking details with related information
$booking_query = "SELECT b.*, 
                        a.name as activity_name, 
                        a.price as activity_price,
                        p.name as playground_name,
                        p.location as playground_location,
                        p.type as playground_type,
                        t.start_time,
                        t.end_time,
                        t.price as slot_price
                 FROM activity_bookings b
                 JOIN activities a ON b.activity_id = a.id
                 JOIN playgrounds p ON b.playground_id = p.id
                 JOIN activity_time_slots t ON b.time_slot_id = t.id
                 WHERE b.id = ? AND b.user_id = ?";
$booking_stmt = mysqli_prepare($connect, $booking_query);
mysqli_stmt_bind_param($booking_stmt, "ii", $booking_id, $_SESSION['user_id']);
mysqli_stmt_execute($booking_stmt);
$booking_result = mysqli_stmt_get_result($booking_stmt);
$booking = mysqli_fetch_assoc($booking_result);

if (!$booking) {
    header('Location: activities.php');
    exit();
}
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Booking Confirmed!</h4>
                <p class="text-muted">Your booking has been successfully confirmed</p>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="booking-confirmation">
                            <div class="success-message mb-4">
                                <i class="fas fa-check-circle text-success"></i>
                                <h5>Thank you for your booking!</h5>
                                <p>Your booking has been confirmed. Here are your booking details:</p>
                            </div>
                            
                            <div class="booking-details">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6>Activity Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Activity:</strong> <?= htmlspecialchars($booking['activity_name']) ?></li>
                                            <li><strong>Base Price:</strong> $<?= number_format($booking['activity_price'], 2) ?></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Playground Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Playground:</strong> <?= htmlspecialchars($booking['playground_name']) ?></li>
                                            <li><strong>Location:</strong> <?= htmlspecialchars($booking['playground_location']) ?></li>
                                            <li><strong>Type:</strong> <?= htmlspecialchars($booking['playground_type']) ?></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="time-slot-details mb-4">
                                    <h6>Time Slot Details</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Date:</strong> <?= date('F j, Y', strtotime($booking['booking_date'])) ?></li>
                                        <li><strong>Time:</strong> <?= date('g:i A', strtotime($booking['start_time'])) ?> - <?= date('g:i A', strtotime($booking['end_time'])) ?></li>
                                        <li><strong>Slot Price:</strong> $<?= number_format($booking['slot_price'], 2) ?></li>
                                    </ul>
                                </div>
                                
                                <div class="total-price mb-4">
                                    <h5>Total Price: $<?= number_format($booking['slot_price'], 2) ?></h5>
                                </div>
                                
                                <div class="booking-info mb-4">
                                    <h6>Booking Information</h6>
                                    <ul class="list-unstyled">
                                        <li><strong>Booking ID:</strong> #<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></li>
                                        <li><strong>Status:</strong> 
                                            <span class="badge bg-<?= $booking['status'] === 'confirmed' ? 'success' : 
                                                ($booking['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                                <?= ucfirst($booking['status']) ?>
                                            </span>
                                        </li>
                                        <li><strong>Booking Date:</strong> <?= date('F j, Y g:i A', strtotime($booking['booking_date'])) ?></li>
                                    </ul>
                                </div>
                                
                                <div class="action-buttons">
                                    <a href="activities.php" class="btn btn-primary btn-lg">
                                        Book Another Activity
                                    </a>
                                    <a href="manage-bookings.php" class="btn btn-outline-secondary btn-lg ml-2">
                                        View My Bookings
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Important Information</h5>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Please note:
                            <ul class="mb-0 mt-2">
                                <li>Please arrive 15 minutes before your time slot</li>
                                <li>Bring appropriate equipment and attire</li>
                                <li>Keep your booking ID for reference</li>
                                <li>Contact us if you need to make any changes</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?> 