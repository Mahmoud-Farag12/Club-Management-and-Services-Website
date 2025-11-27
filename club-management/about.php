<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

// Fetch all about content from database
$aboutQuery = mysqli_query($connect, "SELECT * FROM about ORDER BY id DESC");

// For debugging
$debug = [];
$debug['raw_db_count'] = mysqli_num_rows($aboutQuery);
?>

<body>

<!--BREADCRUMBS BEGIN-->
<section class="image-header">
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="info">
                <div class="wrap">
                    <ul class="breadcrumbs">
                        <li><a href="index.php">Main</a>/</li>
                        <li>About Us</li>
                    </ul>
                    <h1>About Us</h1>
                </div>
            </div>
        </div>	
    </div>
</div>
</section>
<!--BREADCRUMBS END-->

<!--ABOUT CONTENT BEGIN-->
<section class="trophey-room">
    <div class="container">
        <?php if(mysqli_num_rows($aboutQuery) > 0): ?>
            <?php while($aboutData = mysqli_fetch_assoc($aboutQuery)): ?>
                <?php
                // Set values from current record
                $title = $aboutData['title'] ?? 'Club History';
                $content = $aboutData['content'] ?? '';
                $image = $aboutData['image'] ?? '';
                $imagePath = !empty($image) ? "admin/app/about/uploads/" . $image : "";
                $paragraphs = explode("\n", $content);
                ?>
                
                <div class="about-entry">
                    <div class="row">
                        <div class="col-md-12">
                            <h4><?php echo htmlspecialchars($title); ?></h4>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="trophey-media">
                                <?php if(!empty($imagePath)): ?>
                                    <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($title); ?>" style="width: 100%; height: 250px; object-fit: cover; margin-bottom: 20px;">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <?php 
                            // Display content paragraphs
                            if (!empty($content)) {
                                foreach ($paragraphs as $paragraph) {
                                    if (!empty(trim($paragraph))) {
                                        echo '<p>' . htmlspecialchars($paragraph) . '</p>';
                                    }
                                }
                            } else {
                                echo '<p>No content available.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <hr class="about-divider">
            <?php endwhile; ?>
        <?php else: ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-info">No about content available.</div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['debug'])): ?>
        <div class="alert alert-info">
            <h5>Debug Information</h5>
            <pre><?php print_r($debug); ?></pre>
        </div>
        <?php endif; ?>
    </div>
</section>
<!--ABOUT CONTENT END-->

<?php include_once 'shared/sponsor-slider.php'; ?>

</body>
    <?php
    include_once 'shared/footer.php';
    include_once 'shared/script.php';
    ?>