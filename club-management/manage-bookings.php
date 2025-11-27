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

// Handle booking status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['status'];
    
    // Update booking status
    $update_query = "UPDATE activity_bookings SET status = ? WHERE id = ? AND user_id = ?";
    $update_stmt = mysqli_prepare($connect, $update_query);
    mysqli_stmt_bind_param($update_stmt, "sii", $new_status, $booking_id, $_SESSION['user_id']);
    mysqli_stmt_execute($update_stmt);
    
    // If status is cancelled, make the time slot available again
    if ($new_status === 'cancelled') {
        $update_slot_query = "UPDATE activity_time_slots t 
                             JOIN activity_bookings b ON t.id = b.time_slot_id 
                             SET t.status = 'available' 
                             WHERE b.id = ?";
        $update_slot_stmt = mysqli_prepare($connect, $update_slot_query);
        mysqli_stmt_bind_param($update_slot_stmt, "i", $booking_id);
        mysqli_stmt_execute($update_slot_stmt);
    }
}

// Fetch user's bookings
$bookings_query = "SELECT b.*, 
                         a.name as activity_name,
                         p.name as playground_name,
                         p.location as playground_location,
                         t.start_time,
                         t.end_time,
                         t.price as slot_price
                  FROM activity_bookings b
                  JOIN activities a ON b.activity_id = a.id
                  JOIN playgrounds p ON b.playground_id = p.id
                  JOIN activity_time_slots t ON b.time_slot_id = t.id
                  WHERE b.user_id = ?
                  ORDER BY b.booking_date DESC";
$bookings_stmt = mysqli_prepare($connect, $bookings_query);
mysqli_stmt_bind_param($bookings_stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($bookings_stmt);
$bookings_result = mysqli_stmt_get_result($bookings_stmt);
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="page-title">My Bookings</h4>
                <p class="text-muted">Track and manage your activity bookings</p>
            </div>

            <div class="col-md-12">
                <div class="card bookings-table-card">
                    <div class="card-body">
                        <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover modern-table">
                                    <thead>
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Activity</th>
                                            <th>Playground</th>
                                            <th>Date & Time</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                                            <tr>
                                                <td>#<?= str_pad($booking['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                <td><?= htmlspecialchars($booking['activity_name']) ?></td>
                                                <td>
                                                    <?= htmlspecialchars($booking['playground_name']) ?>
                                                    <small class="d-block text-muted"><?= htmlspecialchars($booking['playground_location']) ?></small>
                                                </td>
                                                <td>
                                                    <?= date('F j, Y', strtotime($booking['booking_date'])) ?>
                                                    <small class="d-block text-muted">
                                                        <?= date('g:i A', strtotime($booking['start_time'])) ?> - 
                                                        <?= date('g:i A', strtotime($booking['end_time'])) ?>
                                                    </small>
                                                </td>
                                                <td>EGP <?= number_format($booking['slot_price'], 2) ?></td>
                                                <td>
                                                    <span class="status-badge status-<?= $booking['status'] ?>">
                                                        <?= ucfirst($booking['status']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($booking['status'] === 'pending'): ?>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" name="update_status" class="btn btn-cancel-booking" 
                                                                    onclick="return confirm('Are you sure you want to cancel this booking?')">
                                                                 Cancel
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> You haven't made any bookings yet.
                                <a href="activities.php" class="alert-link">Browse activities</a>
                            </div>
                        <?php endif; ?>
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
    font-size: 1.8rem;
}

.bookings-table-card {
    border: none;
    box-shadow: 0 0 24px rgba(44, 62, 80, 0.10);
    border-radius: 18px;
    margin-top: 2rem;
    overflow: hidden;
}

.modern-table {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 0;
    width: 100%;
}

.modern-table thead th {
    background: #f4f7fa;
    color: #2c3e50;
    font-weight: 700;
    border-bottom: 2px solid #e9ecef;
    font-size: 1.05rem;
    letter-spacing: 0.02em;
    padding: 1.2rem 1rem;
}

.modern-table tbody tr {
    transition: background 0.2s;
}

.modern-table tbody tr:hover {
    background: #f0f4ff;
}

.modern-table td, .modern-table th {
    vertical-align: middle;
    padding: 1.2rem 1rem;
    border-top: none;
}

.status-badge {
    display: inline-block;
    padding: 0.6em 1.2em;
    border-radius: 20px;
    font-size: 1em;
    font-weight: 600;
    text-transform: capitalize;
    letter-spacing: 0.01em;
    min-width: 110px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.status-confirmed {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.status-pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}
.status-cancelled {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.btn-cancel-booking {
    background: #ff4b5c;
    color: #fff;
    border: none;
    border-radius: 999px;
    padding: 0.7em 1.8em;
    font-weight: 600;
    font-size: 1em;
    transition: all 0.15s;
    outline: none;
    cursor: pointer;
    letter-spacing: 0.01em;
    box-shadow: 0 2px 8px rgba(255, 75, 92, 0.2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-cancel-booking:hover, .btn-cancel-booking:focus {
    background: #d7263d;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 75, 92, 0.3);
}

.alert-info {
    border-radius: 12px;
    padding: 1.5rem;
    font-size: 1.05rem;
}

@media (max-width: 767.98px) {
    .modern-table thead {
        display: none;
    }
    .modern-table, .modern-table tbody, .modern-table tr, .modern-table td {
        display: block;
        width: 100%;
    }
    .modern-table tr {
        margin-bottom: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(44, 62, 80, 0.07);
        background: #fff;
        padding: 1rem;
    }
    .modern-table td {
        padding: 0.8rem 1rem;
        text-align: right;
        position: relative;
        border-bottom: 1px solid #f0f0f0;
    }
    .modern-table td:before {
        content: attr(data-label);
        position: absolute;
        left: 1rem;
        top: 0.8rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: left;
    }
    
    .status-badge {
        padding: 0.5em 1em;
        min-width: 90px;
    }
    
    .btn-cancel-booking {
        padding: 0.6em 1.5em;
        width: 100%;
        margin-top: 0.5rem;
    }
}
</style>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>