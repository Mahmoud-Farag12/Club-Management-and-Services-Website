<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Get parameters from URL
$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;
$playground_id = isset($_GET['playground_id']) ? (int)$_GET['playground_id'] : 0;
$slot_id = isset($_GET['slot_id']) ? (int)$_GET['slot_id'] : 0;

// Validate parameters
if (!$activity_id || !$playground_id || !$slot_id) {
    header('Location: activities.php');
    exit();
}

// Fetch activity details
$activity_query = "SELECT * FROM activities WHERE id = ? AND status = 'available'";
$activity_stmt = mysqli_prepare($connect, $activity_query);
mysqli_stmt_bind_param($activity_stmt, "i", $activity_id);
mysqli_stmt_execute($activity_stmt);
$activity_result = mysqli_stmt_get_result($activity_stmt);
$activity = mysqli_fetch_assoc($activity_result);

if (!$activity) {
    header('Location: activities.php');
    exit();
}

// Fetch playground details
$playground_query = "SELECT * FROM playgrounds WHERE id = ? AND activity_id = ?";
$playground_stmt = mysqli_prepare($connect, $playground_query);
mysqli_stmt_bind_param($playground_stmt, "ii", $playground_id, $activity_id);
mysqli_stmt_execute($playground_stmt);
$playground_result = mysqli_stmt_get_result($playground_stmt);
$playground = mysqli_fetch_assoc($playground_result);

if (!$playground) {
    header('Location: activity-details.php?id=' . $activity_id);
    exit();
}

// Fetch time slot details
$slot_query = "SELECT * FROM activity_time_slots WHERE id = ? AND playground_id = ? AND status = 'available'";
$slot_stmt = mysqli_prepare($connect, $slot_query);
mysqli_stmt_bind_param($slot_stmt, "ii", $slot_id, $playground_id);
mysqli_stmt_execute($slot_stmt);
$slot_result = mysqli_stmt_get_result($slot_stmt);
$slot = mysqli_fetch_assoc($slot_result);

if (!$slot) {
    header('Location: activity-details.php?id=' . $activity_id . '&playground_id=' . $playground_id);
    exit();
}

// Handle booking submission
$booking_message = '';
$booking_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    // Start transaction
    mysqli_begin_transaction($connect);
    
    try {
        // Update time slot status
        $update_slot_query = "UPDATE activity_time_slots SET status = 'booked' WHERE id = ? AND status = 'available'";
        $update_slot_stmt = mysqli_prepare($connect, $update_slot_query);
        mysqli_stmt_bind_param($update_slot_stmt, "i", $slot_id);
        mysqli_stmt_execute($update_slot_stmt);
        
        if (mysqli_affected_rows($connect) === 0) {
            throw new Exception("Time slot is no longer available");
        }
        
        // Create booking record
        $user_id = $_SESSION['user_id'];
        $booking_query = "INSERT INTO activity_bookings (user_id, activity_id, playground_id, time_slot_id, booking_date, status) 
                         VALUES (?, ?, ?, ?, NOW(), 'pending')";
        $booking_stmt = mysqli_prepare($connect, $booking_query);
        mysqli_stmt_bind_param($booking_stmt, "iiii", $user_id, $activity_id, $playground_id, $slot_id);
        mysqli_stmt_execute($booking_stmt);
        
        if (!$booking_stmt) {
            throw new Exception("Failed to create booking record");
        }
        
        $booking_id = mysqli_insert_id($connect);
        
        // Commit transaction
        mysqli_commit($connect);
        
        // Set success message
        $booking_success = true;
        $booking_message = '<div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Your booking has been successfully submitted and is pending approval!
            <br>Booking ID: #' . str_pad($booking_id, 6, '0', STR_PAD_LEFT) . '
            <br><a href="track-booking.php?booking_id=' . $booking_id . '" class="alert-link">Track your booking</a> or 
            <a href="activities.php" class="alert-link">book another activity</a>.
        </div>';
        
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($connect);
        $booking_message = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ' . $e->getMessage() . '</div>';
    }
}
?>

<?php if ($booking_success): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        title: 'Booking Submitted!',
        text: 'Your booking has been successfully submitted and is pending approval.',
        icon: 'success',
        confirmButtonText: 'Track My Booking',
        showCancelButton: true,
        cancelButtonText: 'Book Another'
    }).then((result) => {
        if (result.isConfirmed) {
            // Go to tracking page
            window.location.href = 'track-booking.php?booking_id=<?php echo $booking_id; ?>';
        } else {
            // Go to activities page
            window.location.href = 'activities.php';
        }
    });
});
</script>
<?php endif; ?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-4">
                <h4 class="page-title">Confirm Your Booking</h4>
                <p class="text-muted">Please review your booking details before confirming</p>
                
                <?php if (!empty($booking_message)): ?>
                    <?= $booking_message ?>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <div class="card booking-card">
                    <div class="card-body">
                        <div class="booking-details">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-section">
                                        <h6 class="section-title">Activity Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Activity:</strong> <?= htmlspecialchars($activity['name']) ?></li>
                                            <li><strong>Base Price:</strong> EGP <?= number_format($activity['price'], 2) ?></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-section">
                                        <h6 class="section-title">Playground Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Playground:</strong> <?= htmlspecialchars($playground['name']) ?></li>
                                            <li><strong>Location:</strong> <?= htmlspecialchars($playground['location']) ?></li>
                                            <li><strong>Type:</strong> <?= htmlspecialchars($playground['type']) ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="detail-section mt-4">
                                <h6 class="section-title">Time Slot Details</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Date:</strong> <?= date('F j, Y') ?></li>
                                    <li><strong>Time:</strong> <?= date('g:i A', strtotime($slot['start_time'])) ?> - <?= date('g:i A', strtotime($slot['end_time'])) ?></li>
                                    <li><strong>Slot Price:</strong> EGP <?= number_format($slot['price'], 2) ?></li>
                                </ul>
                            </div>
                            
                            <div class="total-price-section mt-4">
                                <h5>Total Price: EGP <?= number_format($slot['price'], 2) ?></h5>
                            </div>
                            
                            <form method="POST" action="" class="mt-4">
                                <div class="action-buttons">
                                    <button type="submit" name="confirm_booking" class="btn btn-primary btn-lg">
                                        Confirm Booking
                                    </button>
                                    <a href="activity-details.php?id=<?= $activity_id ?>&playground_id=<?= $playground_id ?>" 
                                       class="btn btn-outline-secondary btn-lg">
                                        Back
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Booking Information</h5>
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i>
                            <p>Please note:</p>
                            <ul class="booking-notes">
                                <li>Bookings are non-refundable</li>
                                <li>Please arrive 15 minutes before your time slot</li>
                                <li>Bring appropriate equipment and attire</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.booking-card {
    border: none;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 15px;
}

.info-card {
    border: none;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 15px;
    background: #f8f9fa;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

.detail-section {
    background: #fff;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.detail-section ul li {
    margin-bottom: 0.75rem;
    color: #495057;
}

.detail-section ul li strong {
    color: #2c3e50;
    margin-right: 0.5rem;
}

.total-price-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    text-align: center;
}

.total-price-section h5 {
    color: #28a745;
    font-weight: 700;
    margin: 0;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.action-buttons .btn {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    border-radius: 8px;
}

.info-box {
    background: #e3f2fd;
    padding: 1.5rem;
    border-radius: 10px;
    color: #0d47a1;
}

.info-box i {
    margin-right: 0.5rem;
}

.info-box p {
    margin: 0 0 1rem 0;
    line-height: 1.6;
}

.booking-notes {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.booking-notes li {
    position: relative;
    padding-left: 1.5rem;
    margin-bottom: 0.5rem;
}

.booking-notes li:before {
    content: "•";
    position: absolute;
    left: 0;
    color: #0d47a1;
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
    }
}
</style>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?> 