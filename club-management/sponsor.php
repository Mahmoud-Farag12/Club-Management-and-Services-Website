<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

// Fetch all active sponsorships from the database
$query = "SELECT * FROM sponsorships WHERE status = 'active' ORDER BY type";
$result = mysqli_query($connect, $query);
$sponsorships = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sponsorships[] = $row;
    }
}

// Group sponsorships by type
$sponsorshipsByType = [];
foreach ($sponsorships as $sponsor) {
    $sponsorshipsByType[$sponsor['type']][] = $sponsor;
}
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
                                <li>Sponsors</li>
                            </ul>
                            <h1>Our Sponsors</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--BREADCRUMBS END-->

    <!--SPONSORS SECTION BEGIN-->
    <section class="sponsors-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h4>Our Valued Sponsors</h4>
                    <p class="text-center">We are proud to partner with these organizations who support our club and help us achieve our goals.</p>
                </div>
            </div>

            <?php if (!empty($sponsorshipsByType['gold'])): ?>
            <!-- Gold Sponsors -->
            <div class="row">
                <div class="col-md-12">
                    <div class="sponsor-category gold-sponsors">
                        <h3 class="text-center"><i class="fa fa-trophy" aria-hidden="true"></i> Gold Sponsors <i class="fa fa-trophy" aria-hidden="true"></i></h3>
                        <div class="row">
                            <?php foreach ($sponsorshipsByType['gold'] as $sponsor): ?>
                            <div class="col-md-4">
                                <div class="sponsor-box">
                                    <div class="logo-container">
                                        <img src="admin/app/sponsorship/uploads/<?php echo $sponsor['logo']; ?>" alt="<?php echo $sponsor['name']; ?>" class="img-responsive">
                                    </div>
                                    <h4><?php echo $sponsor['name']; ?></h4>
                                    <p>Partnership started: <?php echo date('F j, Y', strtotime($sponsor['start_date'])); ?></p>
                                    <?php if (isset($sponsor['end_date'])): ?>
                                    <p>Partnership until: <?php echo date('F j, Y', strtotime($sponsor['end_date'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($sponsorshipsByType['silver'])): ?>
            <!-- Silver Sponsors -->
            <div class="row">
                <div class="col-md-12">
                    <div class="sponsor-category silver-sponsors">
                        <h3 class="text-center"><i class="fa fa-star" aria-hidden="true"></i> Silver Sponsors <i class="fa fa-star" aria-hidden="true"></i></h3>
                        <div class="row">
                            <?php foreach ($sponsorshipsByType['silver'] as $sponsor): ?>
                            <div class="col-md-4">
                                <div class="sponsor-box">
                                    <div class="logo-container">
                                        <img src="admin/app/sponsorship/uploads/<?php echo $sponsor['logo']; ?>" alt="<?php echo $sponsor['name']; ?>" class="img-responsive">
                                    </div>
                                    <h4><?php echo $sponsor['name']; ?></h4>
                                    <p>Partnership started: <?php echo date('F j, Y', strtotime($sponsor['start_date'])); ?></p>
                                    <?php if (isset($sponsor['end_date'])): ?>
                                    <p>Partnership until: <?php echo date('F j, Y', strtotime($sponsor['end_date'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($sponsorshipsByType['bronze'])): ?>
            <!-- Bronze Sponsors -->
            <div class="row">
                <div class="col-md-12">
                    <div class="sponsor-category bronze-sponsors">
                        <h3 class="text-center"><i class="fa fa-certificate" aria-hidden="true"></i> Bronze Sponsors <i class="fa fa-certificate" aria-hidden="true"></i></h3>
                        <div class="row">
                            <?php foreach ($sponsorshipsByType['bronze'] as $sponsor): ?>
                            <div class="col-md-4">
                                <div class="sponsor-box">
                                    <div class="logo-container">
                                        <img src="admin/app/sponsorship/uploads/<?php echo $sponsor['logo']; ?>" alt="<?php echo $sponsor['name']; ?>" class="img-responsive">
                                    </div>
                                    <h4><?php echo $sponsor['name']; ?></h4>
                                    <p>Partnership started: <?php echo date('F j, Y', strtotime($sponsor['start_date'])); ?></p>
                                    <?php if (isset($sponsor['end_date'])): ?>
                                    <p>Partnership until: <?php echo date('F j, Y', strtotime($sponsor['end_date'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (empty($sponsorships)): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <p class="text-center">No sponsors are currently listed. Check back soon!</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Sponsorship Benefits -->
            <div class="row">
                <div class="col-md-12">
                    <div class="benefits-section">
                        <h3 class="text-center">Sponsorship Benefits</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="benefit-box">
                                    <i class="fa fa-bullhorn fa-3x" aria-hidden="true"></i>
                                    <h4>Gold Sponsor</h4>
                                    <ul>
                                        <li>Logo on all team jerseys</li>
                                        <li>Premium placement on website</li>
                                        <li>Featured in all club publications</li>
                                        <li>VIP access to all club events</li>
                                        <li>Exclusive sponsorship events</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="benefit-box">
                                    <i class="fa fa-star fa-3x" aria-hidden="true"></i>
                                    <h4>Silver Sponsor</h4>
                                    <ul>
                                        <li>Logo on training gear</li>
                                        <li>Featured on website</li>
                                        <li>Regular mentions in club publications</li>
                                        <li>Access to special club events</li>
                                        <li>Sponsorship recognition</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="benefit-box">
                                    <i class="fa fa-certificate fa-3x" aria-hidden="true"></i>
                                    <h4>Bronze Sponsor</h4>
                                    <ul>
                                        <li>Logo on club promotional materials</li>
                                        <li>Listed on website</li>
                                        <li>Mentioned in club newsletter</li>
                                        <li>Invitations to club events</li>
                                        <li>Digital recognition</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Become a Sponsor -->
            <div class="row">
                <div class="col-md-12">
                    <div class="become-sponsor">
                        <h3 class="text-center">Become a Sponsor</h3>
                        <p class="text-center">Interested in sponsoring our club? Contact us to learn more about our sponsorship opportunities.</p>
                        <div class="text-center">
                            <a href="contact.php" class="btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--SPONSORS SECTION END-->

    <!-- Custom CSS for Sponsors Page -->
    <style>
        .sponsors-section {
            padding: 60px 0;
        }
        .sponsor-category {
            margin-bottom: 40px;
            padding: 30px;
            border-radius: 5px;
            text-align: center;
        }
        .gold-sponsors {
            background-color: #f9f7e8;
            border: 1px solid #e5ca5c;
        }
        .silver-sponsors {
            background-color: #f5f5f5;
            border: 1px solid #c0c0c0;
        }
        .bronze-sponsors {
            background-color: #f8f3ee;
            border: 1px solid #cd7f32;
        }
        .sponsor-box {
            text-align: center;
            padding: 20px;
            margin-bottom: 30px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            height: 100%;
            min-height: 300px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .sponsor-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .logo-container {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .logo-container img {
            max-height: 140px;
            max-width: 100%;
        }
        .benefits-section {
            margin: 40px 0;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 5px;
            text-align: center;
        }
        .benefit-box {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            height: 100%;
            min-height: 350px;
            margin-bottom: 20px;
        }
        .benefit-box i {
            color: #e31e24;
            margin-bottom: 15px;
        }
        .benefit-box ul {
            list-style: none;
            padding: 0;
            text-align: left;
        }
        .benefit-box ul li {
            padding: 5px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .benefit-box ul li:last-child {
            border-bottom: none;
        }
        .become-sponsor {
            margin: 40px 0;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 5px;
            text-align: center;
        }
        .become-sponsor .btn {
            display: inline-block;
            background: #e31e24;
            color: white;
            padding: 10px 30px;
            margin-top: 20px;
            border-radius: 30px;
            text-transform: uppercase;
            font-weight: 700;
            transition: background 0.3s ease;
        }
        .become-sponsor .btn:hover {
            background: #c41a1e;
            text-decoration: none;
        }
        .sponsor-box h4, .sponsor-box p {
            text-align: center;
        }
    </style>
</body>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>