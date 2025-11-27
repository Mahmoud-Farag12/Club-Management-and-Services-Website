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

// Get activity ID from URL
$activity_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch activity details
$query = "SELECT * FROM activities WHERE id = ? AND status = 'available'";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $activity_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$activity = mysqli_fetch_assoc($result);

if (!$activity) {
    header('Location: activities.php');
    exit();
}

// Fetch playgrounds for this activity
$playground_query = "SELECT * FROM playgrounds WHERE activity_id = ?";
$playground_stmt = mysqli_prepare($connect, $playground_query);
mysqli_stmt_bind_param($playground_stmt, "i", $activity_id);
mysqli_stmt_execute($playground_stmt);
$playground_result = mysqli_stmt_get_result($playground_stmt);

// Get selected playground ID
$selected_playground_id = isset($_GET['playground_id']) ? (int)$_GET['playground_id'] : 0;

// Fetch time slots if playground is selected
$time_slots = [];
if ($selected_playground_id > 0) {
    $slots_query = "SELECT * FROM activity_time_slots 
                   WHERE playground_id = ? AND status = 'available' 
                   ORDER BY start_time ASC";
    $slots_stmt = mysqli_prepare($connect, $slots_query);
    mysqli_stmt_bind_param($slots_stmt, "i", $selected_playground_id);
    mysqli_stmt_execute($slots_stmt);
    $time_slots_result = mysqli_stmt_get_result($slots_stmt);
    
    while ($slot = mysqli_fetch_assoc($time_slots_result)) {
        $time_slots[] = $slot;
    }
}
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4><?= htmlspecialchars($activity['name']) ?></h4>
                <p class="text-muted">Activity Details</p>
            </div>

            <div class="col-md-8">
                <?php
                // Determine image to use based on activity name
                if (stripos($activity['name'], 'tennis') !== false) {
                    $imagePath = "images/soccer/Tennis.jpg";
                } elseif (stripos($activity['name'], 'football') !== false) {
                    $imagePath = "images/soccer/Football.jpg";
                } elseif (stripos($activity['name'], 'padel') !== false) {
                    $imagePath = "images/soccer/Padel2.jpg";
                } else {
                    $imagePath = "images/soccer/bg-images/sports-bg.jpg";
                }
                ?>
                <img src="<?= base_url($imagePath) ?>" alt="<?= htmlspecialchars($activity['name']) ?>" class="activity-details-image">
                
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Description</h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($activity['description'])) ?></p>
                        
                        <h5 class="card-title mt-4">Price</h5>
                        <p class="card-text">EGP <?= number_format($activity['price'], 2) ?></p>
                        
                        <!-- Playground Selection -->
                        <div class="mt-4">
                            <h5 class="card-title">Select Playground</h5>
                            <form method="GET" action="" class="mb-4">
                                <input type="hidden" name="id" value="<?= $activity_id ?>">
                                <div class="form-group">
                                    <select name="playground_id" class="form-control" onchange="this.form.submit()">
                                        <option value="">Choose a playground...</option>
                                        <?php while ($playground = mysqli_fetch_assoc($playground_result)): ?>
                                            <option value="<?= $playground['id'] ?>" 
                                                    <?= $selected_playground_id == $playground['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($playground['name']) ?> 
                                                (<?= htmlspecialchars($playground['location']) ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </form>
                            
                            <!-- Time Slots Display -->
                            <?php if ($selected_playground_id > 0 && !empty($time_slots)): ?>
                                <div class="time-slots-container">
                                    <h5 class="card-title">Available Time Slots</h5>
                                    <div class="row">
                                        <?php foreach ($time_slots as $slot): ?>
                                            <div class="col-md-4 col-sm-6 mb-3">
                                                <div class="time-slot-card">
                                                    <div class="time-slot-time">
                                                        <?= date('g:i A', strtotime($slot['start_time'])) ?> - 
                                                        <?= date('g:i A', strtotime($slot['end_time'])) ?>
                                                    </div>
                                                    <div class="time-slot-price">
                                                        EGP <?= number_format($slot['price'], 2) ?>
                                                    </div>
                                                    <a href="confirm-booking.php?activity_id=<?= $activity_id ?>&playground_id=<?= $selected_playground_id ?>&slot_id=<?= $slot['id'] ?>" 
                                                       class="btn btn-primary btn-sm btn-block">
                                                        Book Now
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php elseif ($selected_playground_id > 0): ?>
                                <div class="alert alert-info">
                                    No available time slots for this playground at the moment.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Info</h5>
                        <ul class="list-unstyled">
                            <li><strong>Status:</strong> <span class="text-success">Available</span></li>
                            <li><strong>Base Price:</strong> EGP <?= number_format($activity['price'], 2) ?></li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Select a playground to view available time slots.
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