<?php
include_once './shared/head.php';
auth();
check_admin_session();

include_once './vendor/env.php';
include_once './vendor/functions.php';

// Delete message
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($connect, "DELETE FROM contact_messages WHERE id = $id");
    redirect("contact.php");
}

// Fetch all contact messages
$messages = mysqli_query($connect, "SELECT * FROM contact_messages ORDER BY created_at DESC");

$count = 1;
?>

<body>
<?php include_once './shared/header.php'; ?>
<?php include_once './shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Contact Messages</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact Messages</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Messages List</h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($messages)): ?>
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                            <td><?= htmlspecialchars($row['subject']) ?></td>
                                            <td><?= substr(strip_tags($row['message']), 0, 50) ?>...</td>
                                            <td><?= date("Y-m-d H:i", strtotime($row['created_at'])) ?></td>
                                            <td>
                                                <a class="text-danger" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div> <!-- End table-responsive -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once './shared/footer.php'; ?>
<?php include_once './shared/script.php'; ?>
</body>
</html>
