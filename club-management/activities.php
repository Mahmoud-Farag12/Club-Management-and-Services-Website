<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Add booking CSS
echo '<link rel="stylesheet" href="' . base_url('css/booking.css') . '">';

global $connect;

// Check if we need to add a sample activity for testing
$activity_message = '';
if (isset($_POST['add_sample_activity']) && is_logged_in()) {
    $activity_name = "Sample Activity " . time();
    $activity_description = "This is a sample activity for testing the booking system.";
    $activity_price = 25.00;
    $activity_status = "available";
    $activity_image = "uploads/default-activity.jpg";
    
    $insert_query = "INSERT INTO activities (name, description, price, status, image) 
                     VALUES (?, ?, ?, ?, ?)";
    $insert_stmt = mysqli_prepare($connect, $insert_query);
    mysqli_stmt_bind_param($insert_stmt, "ssdss", $activity_name, $activity_description, $activity_price, $activity_status, $activity_image);
    
    if (mysqli_stmt_execute($insert_stmt)) {
        $activity_message = '<div class="alert alert-success">Sample activity added successfully. You can now click on it to add playgrounds and time slots.</div>';
    } else {
        $activity_message = '<div class="alert alert-danger">Failed to add sample activity. Error: ' . mysqli_error($connect) . '</div>';
    }
}

// Get all activities
$query = "SELECT * FROM activities ORDER BY status ASC, name ASC";
$result = mysqli_query($connect, $query);
?>

<div class="club-staff-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Club Activities</h4>
                <p class="text-muted">Browse and book our various club activities</p>
                
                <?php if (!empty($activity_message)): ?>
                    <?= $activity_message ?>
                <?php endif; ?>
            </div>

            <div class="staff-box">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php 
                    $available_activities = false;
                    while ($activity = mysqli_fetch_assoc($result)): 
                        if ($activity['status'] == 'available') {
                            $available_activities = true;
                    ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <a href="activity-details.php?id=<?= $activity['id'] ?>" class="item">
                                <div class="activity-card">
                                    <div class="activity-image">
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
                                        <img src="<?= base_url($imagePath) ?>" alt="<?= htmlspecialchars($activity['name']) ?>">
                                        <div class="status-badge <?= $activity['status'] == 'available' ? 'available' : 'full' ?>">
                                            <?= ucfirst($activity['status']) ?>
                                        </div>
                                    </div>
                                    <div class="activity-info">
                                        <h3 class="activity-name"><?= htmlspecialchars($activity['name']) ?></h3>
                                        <p class="activity-description"><?= htmlspecialchars(substr($activity['description'], 0, 100)) ?>...</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php 
                        }
                    endwhile; 
                    
                    if (!$available_activities) {
                    ?>
                        <div class="col-md-12">
                            <div class="alert alert-info text-center">
                                No available activities at the moment.
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                <?php else: ?>
                    <div class="col-md-12">
                        <div class="alert alert-info text-center">
                            No activities available at the moment.
                            
                            <?php if (is_logged_in()): ?>
                                <form method="POST" action="" class="mt-3">
                                    <button type="submit" name="add_sample_activity" class="btn btn-outline-primary">
                                        <i class="fas fa-plus-circle"></i> Add Sample Activity (for testing)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php
            // Reset pointer to beginning of result set
            if (mysqli_num_rows($result) > 0) {
                mysqli_data_seek($result, 0);
                
                $full_activities = false;
                while ($activity = mysqli_fetch_assoc($result)) {
                    if ($activity['status'] == 'full') {
                        $full_activities = true;
                        break;
                    }
                }
                
                if ($full_activities):
                    mysqli_data_seek($result, 0);
            ?>
            <div class="col-md-12 mt-5">
                <h4>Fully Booked Activities</h4>
                <p class="text-muted">These activities are currently fully booked</p>
            </div>
            
            <div class="staff-box mt-3">
                <?php 
                while ($activity = mysqli_fetch_assoc($result)): 
                    if ($activity['status'] == 'full'):
                ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <a href="activity-details.php?id=<?= $activity['id'] ?>" class="item">
                            <div class="activity-card">
                                <div class="activity-image">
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
                                    <img src="<?= base_url($imagePath) ?>" alt="<?= htmlspecialchars($activity['name']) ?>">
                                    <div class="status-badge <?= $activity['status'] == 'available' ? 'available' : 'full' ?>">
                                        <?= ucfirst($activity['status']) ?>
                                    </div>
                                </div>
                                <div class="activity-info">
                                    <h3 class="activity-name"><?= htmlspecialchars($activity['name']) ?></h3>
                                    <p class="activity-description"><?= htmlspecialchars(substr($activity['description'], 0, 100)) ?>...</p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php 
                    endif;
                endwhile; 
                ?>
            </div>
            <?php 
                endif;
            }
            ?>
            
            <!-- Check if required tables exist -->
            <?php
            $required_tables = ['playgrounds', 'activity_time_slots', 'activity_bookings'];
            $missing_tables = [];
            
            foreach ($required_tables as $table) {
                $check_query = "SHOW TABLES LIKE '$table'";
                $check_result = mysqli_query($connect, $check_query);
                
                if (mysqli_num_rows($check_result) == 0) {
                    $missing_tables[] = $table;
                }
            }
            
            if (!empty($missing_tables)):
            ?>
            <div class="col-md-12 mt-5">
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle"></i> Missing Database Tables</h5>
                    <p>The following required tables for the booking system are missing: <?= implode(', ', $missing_tables) ?></p>
                    <p>Please create these tables with the following SQL:</p>
                    <pre class="bg-light p-3 mt-2">
CREATE TABLE `playgrounds` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activity_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `activity_time_slots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `playground_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('available','booked') DEFAULT 'available',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `activity_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `time_slot_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','canceled') DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;</pre>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.activity-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    margin-bottom: 30px; /* Maintain space between rows */
    height: 100%; /* Ensure the card takes the full height of its container */
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(0,0,0,0.05);
}

.activity-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.activity-image {
    position: relative;
    height: 220px;
    overflow: hidden;
    flex-shrink: 0; /* Prevent image area from shrinking */
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.activity-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.activity-card:hover .activity-image img {
    transform: scale(1.08);
}

.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 6px 18px;
    border-radius: 25px;
    color: white;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.status-badge.available {
    background-color: #28a745;
}

.status-badge.full {
    background-color: #dc3545;
}

.activity-info {
    padding: 25px;
    flex-grow: 1; /* Allow info area to take remaining space */
    display: flex;
    flex-direction: column;
    background: #fff;
}

.activity-name {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #2c3e50;
    line-height: 1.3;
}

.activity-description {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    flex-grow: 1; /* Allow description to take remaining space */
    margin-bottom: 0; /* Explicitly remove bottom margin */
}

.staff-box {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -15px;
}

.staff-box .col-md-4 {
    padding: 0 15px;
    margin-bottom: 30px;
    display: flex; /* Make column a flex container to stretch its child */
}

.staff-box .item {
    display: block;
    height: 100%; /* Make the link fill the column height */
    text-decoration: none;
    width: 100%; /* Ensure the link takes full width */
}
</style>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>