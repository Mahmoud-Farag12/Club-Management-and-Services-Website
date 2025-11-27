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

// Get activity and playground IDs from URL
$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;
$playground_id = isset($_GET['playground_id']) ? (int)$_GET['playground_id'] : 0;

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
    header('Location: choose-playground.php?activity_id=' . $activity_id);
    exit();
}

// Fetch available time slots
$slots_query = "SELECT * FROM activity_time_slots 
                WHERE playground_id = ? AND status = 'available' 
                ORDER BY start_time ASC";
$slots_stmt = mysqli_prepare($connect, $slots_query);
mysqli_stmt_bind_param($slots_stmt, "i", $playground_id);
mysqli_stmt_execute($slots_stmt);
$slots_result = mysqli_stmt_get_result($slots_stmt);
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Select a Time Slot</h4>
                <p class="text-muted">
                    <?= htmlspecialchars($activity['name']) ?> - 
                    <?= htmlspecialchars($playground['name']) ?>
                </p>
            </div>

            <div class="col-md-8">
                <form action="confirm-booking.php" method="POST" class="card">
                    <div class="card-body">
                        <input type="hidden" name="activity_id" value="<?= $activity_id ?>">
                        <input type="hidden" name="playground_id" value="<?= $playground_id ?>">
                        
                        <?php if (mysqli_num_rows($slots_result) > 0): ?>
                            <div class="list-group">
                                <?php while ($slot = mysqli_fetch_assoc($slots_result)): ?>
                                    <label class="list-group-item">
                                        <input type="radio" name="time_slot_id" value="<?= $slot['id'] ?>" required>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>
                                                    <?= date('g:i A', strtotime($slot['start_time'])) ?> - 
                                                    <?= date('g:i A', strtotime($slot['end_time'])) ?>
                                                </strong>
                                            </div>
                                            <div>
                                                EGP <?= number_format($slot['price'], 2) ?>
                                            </div>
                                        </div>
                                    </label>
                                <?php endwhile; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg mt-4">
                                Confirm Booking
                            </button>
                        <?php else: ?>
                            <div class="alert alert-info">
                                No available time slots for this playground at the moment.
                                <a href="choose-playground.php?activity_id=<?= $activity_id ?>" class="alert-link">
                                    Choose another playground
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Booking Summary</h5>
                        <ul class="list-unstyled">
                            <li><strong>Activity:</strong> <?= htmlspecialchars($activity['name']) ?></li>
                            <li><strong>Playground:</strong> <?= htmlspecialchars($playground['name']) ?></li>
                            <li><strong>Location:</strong> <?= htmlspecialchars($playground['location']) ?></li>
                            <li><strong>Type:</strong> <?= htmlspecialchars($playground['type']) ?></li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Select a time slot to proceed with your booking.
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