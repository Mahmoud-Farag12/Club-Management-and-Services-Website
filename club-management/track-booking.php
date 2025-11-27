<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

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
            <div class="col-md-12 mb-4">
                <h4 class="page-title">Track Your Booking</h4>
                <p class="text-muted">You can track the status of your booking below. The admin will review and confirm your booking soon.</p>
            </div>

            <div class="col-md-8">
                <div class="card booking-card">
                    <div class="card-body">
                        <div class="booking-status mb-4">
                            <div class="status-badge <?= $booking['status'] ?>">
                                <i class="fas fa-info-circle"></i>
                                <span>Booking <?= ucfirst($booking['status']) ?></span>
                            </div>
                        </div>

                        <div class="booking-details">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-section">
                                        <h6 class="section-title">Activity Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Activity:</strong> <?= htmlspecialchars($booking['activity_name']) ?></li>
                                            <li><strong>Base Price:</strong> EGP <?= number_format($booking['activity_price'], 2) ?></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-section">
                                        <h6 class="section-title">Playground Details</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Playground:</strong> <?= htmlspecialchars($booking['playground_name']) ?></li>
                                            <li><strong>Location:</strong> <?= htmlspecialchars($booking['playground_location']) ?></li>
                                            <li><strong>Type:</strong> <?= htmlspecialchars($booking['playground_type']) ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="detail-section mt-4">
                                <h6 class="section-title">Time Slot Details</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Date:</strong> <?= date('F j, Y') ?></li>
                                    <li><strong>Time:</strong> <?= date('g:i A', strtotime($booking['start_time'])) ?> - <?= date('g:i A', strtotime($booking['end_time'])) ?></li>
                                    <li><strong>Slot Price:</strong> EGP <?= number_format($booking['slot_price'], 2) ?></li>
                                </ul>
                            </div>

                            <div class="total-price-section mt-4">
                                <h5>Total Price: EGP <?= number_format($booking['slot_price'], 2) ?></h5>
                            </div>

                            <div class="booking-info mt-4">
                                <h6 class="section-title">Booking Information</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Booking ID:</strong> #<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></li>
                                    <li><strong>Status:</strong> 
                                        <span class="status-badge <?= $booking['status'] ?>">
                                            <?= ucfirst($booking['status']) ?>
                                        </span>
                                    </li>
                                    <li><strong>Booking Date:</strong> <?= date('F j, Y g:i A', strtotime($booking['booking_date'])) ?></li>
                                </ul>
                            </div>

                            <div class="action-buttons mt-4">
                                <a href="activities.php" class="btn btn-primary btn-lg">
                                    Book Another Activity
                                </a>
                                <a href="manage-bookings.php" class="btn btn-outline-secondary btn-lg">
                                    View All My Bookings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">What Happens Next?</h5>
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i>
                            <p>Your booking is pending admin approval. You will be notified once your booking is confirmed or if any changes are needed.</p>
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

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-weight: 500;
    margin-bottom: 1rem;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge.confirmed {
    background: #d4edda;
    color: #155724;
}

.status-badge.cancelled {
    background: #f8d7da;
    color: #721c24;
}

.status-badge i {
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

.booking-info {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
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
    margin: 0;
    line-height: 1.6;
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