<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid or missing member ID.";
    exit;
}

$id = $_GET['id'];

// Fetch member with user name
$query = "SELECT members.id, users.name, members.status, members.start_date, members.end_date 
          FROM members 
          JOIN users ON members.user_id = users.id 
          WHERE members.id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$member = mysqli_fetch_assoc($result);

if (!$member) {
    echo "Member not found.";
    exit;
}

// Handle renewal form submission
if (isset($_POST['renew'])) {
    $months = $_POST['months'];
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime("+$months months"));

    // Update start_date to current date, and end_date based on the number of months selected
    $renew_query = "UPDATE members 
                    SET start_date = ?, 
                        end_date = ?,
                        status = 'active' 
                    WHERE id = ?";
    $renew_stmt = mysqli_prepare($connect, $renew_query);
    mysqli_stmt_bind_param($renew_stmt, 'ssi', $start_date, $end_date, $id);
    if (mysqli_stmt_execute($renew_stmt)) {
        redirect('/app/members');
    } else {
        echo "Error renewing membership.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Renew Membership</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
                <li class="breadcrumb-item">Membership</li>
                <li class="breadcrumb-item active">Renew</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Renew Membership for <?= htmlspecialchars($member['name']) ?></h5>

                        <form method="POST" id="renewalForm">
                            <div class="mb-3">
                                <label class="form-label">Current Status</label>
                                <input type="text" class="form-control" value="<?= ucfirst($member['status']) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Current Start Date</label>
                                <input type="text" class="form-control" value="<?= $member['start_date'] ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Current End Date</label>
                                <input type="text" class="form-control" value="<?= $member['end_date'] ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Months to Extend</label>
                                <select class="form-select" name="months" id="months" required onchange="updateDates()">
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> Month<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">New Start Date</label>
                                <input type="text" class="form-control" id="newStartDate" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">New End Date</label>
                                <input type="text" class="form-control" id="newEndDate" readonly>
                            </div>

                            <button type="submit" name="renew" class="btn btn-success">Renew Membership</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function updateDates() {
    const months = document.getElementById('months').value;
    const today = new Date();
    
    // Calculate new start date (today)
    const startDate = today.toISOString().split('T')[0];
    
    // Calculate new end date
    const endDate = new Date(today);
    endDate.setMonth(endDate.getMonth() + parseInt(months));
    const formattedEndDate = endDate.toISOString().split('T')[0];
    
    // Update the display
    document.getElementById('newStartDate').value = startDate;
    document.getElementById('newEndDate').value = formattedEndDate;
}

// Initialize dates when page loads
document.addEventListener('DOMContentLoaded', updateDates);
</script>

<?php include_once '../../shared/footer.php'; ?>
<?php include_once '../../shared/script.php'; ?>
</body>

</html>
