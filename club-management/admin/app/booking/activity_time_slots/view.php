<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    
    // Fetch the time slot details from the database
    $query = "SELECT ats.id, ats.start_time, ats.end_time, ats.price, ats.status, ats.created_at, 
                     pg.name AS playground_name, pg.location AS playground_location 
              FROM activity_time_slots ats 
              JOIN playgrounds pg ON ats.playground_id = pg.id
              WHERE ats.id = $id";
    $result = mysqli_query($connect, $query);
    $slot = mysqli_fetch_assoc($result);
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Activity Time Slot</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Time Slots</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Time Slot Details</h5>

                        <?php if ($slot): ?>
                            <div class="mb-3">
                                <strong>Playground:</strong> <?= htmlspecialchars($slot['playground_name']) ?> (<?= htmlspecialchars($slot['playground_location']) ?>)
                            </div>
                            <div class="mb-3">
                                <strong>Start Time:</strong> <?= date("h:i A", strtotime($slot['start_time'])) ?>
                            </div>
                            <div class="mb-3">
                                <strong>End Time:</strong> <?= date("h:i A", strtotime($slot['end_time'])) ?>
                            </div>
                            <div class="mb-3">
                                <strong>Price:</strong> <?= htmlspecialchars($slot['price']) ?> EGP
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong> 
                                <?php
                                $status = strtolower($slot['status']);
                                echo $status === 'available'
                                    ? '<span class="badge bg-success">Available</span>'
                                    : '<span class="badge bg-secondary">Booked</span>';
                                ?>
                            </div>
                            <div class="mb-3">
                                <strong>Created At:</strong> <?= htmlspecialchars($slot['created_at']) ?>
                            </div>
                        <?php else: ?>
                            <p>Time slot not found.</p>
                        <?php endif; ?>

                        <a href="index.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>
</body>
</html>
