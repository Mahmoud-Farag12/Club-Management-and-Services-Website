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
$activity_id = isset($_GET['activity_id']) ? (int)$_GET['activity_id'] : 0;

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

// Fetch playgrounds for this activity with available time slots
$playground_query = "SELECT DISTINCT p.*, 
                    (SELECT COUNT(*) FROM activity_time_slots 
                     WHERE playground_id = p.id AND status = 'available') as available_slots
                    FROM playgrounds p 
                    WHERE p.activity_id = ? 
                    HAVING available_slots > 0";
$playground_stmt = mysqli_prepare($connect, $playground_query);
mysqli_stmt_bind_param($playground_stmt, "i", $activity_id);
mysqli_stmt_execute($playground_stmt);
$playground_result = mysqli_stmt_get_result($playground_stmt);

// Debug information
$debug_info = '';
if (mysqli_num_rows($playground_result) === 0) {
    // Check if there are any playgrounds at all for this activity
    $check_query = "SELECT COUNT(*) as total FROM playgrounds WHERE activity_id = ?";
    $check_stmt = mysqli_prepare($connect, $check_query);
    mysqli_stmt_bind_param($check_stmt, "i", $activity_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    $check_data = mysqli_fetch_assoc($check_result);
    
    if ($check_data['total'] > 0) {
        $debug_info = '<div class="alert alert-warning">
            There are playgrounds for this activity, but none have available time slots at the moment.
        </div>';
    } else {
        $debug_info = '<div class="alert alert-info">
            No playgrounds have been set up for this activity yet.
        </div>';
    }
}
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Choose a Playground for <?= htmlspecialchars($activity['name']) ?></h4>
                <p class="text-muted">Select a playground to view available time slots</p>
                
                <?php if (!empty($debug_info)): ?>
                    <?= $debug_info ?>
                    <?php if (is_admin()): ?>
                        <div class="mt-3">
                            <a href="add-sample-playgrounds.php?activity_id=<?= $activity_id ?>" class="btn btn-outline-primary">
                                <i class="fas fa-plus-circle"></i> Add Sample Playgrounds (for testing)
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <?php if (mysqli_num_rows($playground_result) > 0): ?>
                <?php while ($playground = mysqli_fetch_assoc($playground_result)): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card playground-card h-100">
                            <?php
                            // Determine image based on activity type
                            $playground_image = "images/soccer/bg-images/sports-bg.jpg";
                            if (stripos($activity['name'], 'tennis') !== false) {
                                $playground_image = "images/soccer/Tennis.jpg";
                            } elseif (stripos($activity['name'], 'football') !== false) {
                                $playground_image = "images/soccer/Football.jpg";
                            } elseif (stripos($activity['name'], 'padel') !== false) {
                                $playground_image = "images/soccer/Padel2.jpg";
                            }
                            ?>
                            <img src="<?= base_url($playground_image) ?>" 
                                 alt="<?= htmlspecialchars($playground['name']) ?>" 
                                 class="card-img-top">
                            
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($playground['name']) ?></h5>
                                <ul class="list-unstyled">
                                    <li><strong>Location:</strong> <?= htmlspecialchars($playground['location']) ?></li>
                                    <li><strong>Type:</strong> <?= htmlspecialchars($playground['type']) ?></li>
                                    <li><strong>Available Slots:</strong> <?= $playground['available_slots'] ?></li>
                                </ul>
                                <a href="select-timeslot.php?activity_id=<?= $activity_id ?>&playground_id=<?= $playground['id'] ?>" 
                                   class="btn btn-primary">
                                    View Available Slots
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="alert alert-info">
                        No playgrounds available for this activity at the moment.
                        <a href="activities.php" class="alert-link">Return to activities</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?> 