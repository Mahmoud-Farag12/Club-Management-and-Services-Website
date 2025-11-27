<footer class="footer" style="background: linear-gradient(145deg, #1a1a1a, #121212); color: #f5f5f5; padding: 60px 0 20px; font-family: 'Montserrat', Arial, sans-serif; position: relative; box-shadow: 0 -5px 25px rgba(0,0,0,0.15); overflow: hidden;">

    <!-- Top Gradient Line -->
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #f1c40f, #e74c3c, #3498db, #2ecc71, #9b59b6);"></div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row">
            
            <!-- Column 1: Logo & Main Navigation -->
            <div class="col-md-4 col-sm-12 mb-4">
                <a href="<?=base_url("index.php")?>" class="foot-logo" style="font-size: 28px; font-weight: 800; color: #fff; text-decoration: none; letter-spacing: 1.5px; display: inline-block; margin-bottom: 20px;">
                    CLUB<span style="color: #f1c40f;">HUB</span>
                </a>
                <p style="color: #bbb; font-size: 14px; line-height: 1.7;">Streamlining your club's operations and enhancing member experiences through intelligent digital solutions.</p>
                <h5 style="color: #fff; font-size: 16px; margin-top: 25px;">Main Navigation</h5>
                <ul style="list-style: none; padding-left: 0;">
                    <?php
                    $navItems = [
                        ["Home", "index.php"],
                        ["News", "news.php"],
                        ["Store", "store.php"],
                        ["Activities", "activities.php"],
                        ["Food Court", "food-court.php"]
                    ];
                    foreach ($navItems as [$label, $link]) {
                        echo "<li style='margin: 10px 0;'>
                            <a href='".base_url($link)."' style='color: #f5f5f5; text-decoration: none; position: relative; display: inline-block;'>
                                <i class='fa fa-angle-right' style='margin-right: 8px; color: #f1c40f;'></i>$label
                                <span style='position: absolute; bottom: 0; left: 0; height: 1px; width: 0; background: #f1c40f; transition: 0.3s;'></span>
                            </a>
                        </li>";
                    }
                    ?>
                </ul>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-md-4 col-sm-12 mb-4">
                <h4 style="color: #fff; font-size: 18px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
                    Quick Links
                    <span style="display: block; width: 50px; height: 3px; background-color: #f1c40f; margin-top: 5px;"></span>
                </h4>
                <ul style="list-style: none; padding-left: 0;">
                    <?php
                    $quickLinks = [
                        ["Profile", "profile.php", "fa-user"],
                        ["Apply", "apply.php", "fa-pencil"],
                        ["Contact", "contact.php", "fa-envelope"],
                        ["Help", "help.php", "fa-question-circle"]
                    ];
                    foreach ($quickLinks as [$label, $link, $icon]) {
                        echo "<li style='margin: 10px 0;'>
                            <a href='".base_url($link)."' style='color: #ccc; text-decoration: none; display: inline-block; position: relative;'>
                                <i class='fa $icon' style='color: #f1c40f; margin-right: 8px; width: 18px; text-align: center;'></i>$label
                                <span style='position: absolute; bottom: 0; left: 0; height: 1px; width: 0; background: #f1c40f; transition: 0.3s;'></span>
                            </a>
                        </li>";
                    }
                    ?>
                </ul>
            </div>

            <!-- Column 3: Newsletter -->
            <div class="col-md-4 col-sm-12 mb-4">
                <h4 style="color: #fff; font-size: 18px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
                    Stay Connected
                    <span style="display: block; width: 50px; height: 3px; background-color: #f1c40f; margin-top: 5px;"></span>
                </h4>
                <p style="color: #ccc; font-size: 14px;">Subscribe to our newsletter to get the latest updates and offers.</p>
                <form action="#" method="post" style="margin-top: 15px;">
                    <input type="email" name="email" placeholder="Enter your email" required style="padding: 8px 10px; width: 100%; border: none; border-radius: 3px; margin-bottom: 10px;">
                    <button type="submit" style="background-color: #f1c40f; color: #1a1a1a; border: none; padding: 8px 20px; border-radius: 3px; font-weight: 600; cursor: pointer;">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="text-center mt-4" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; font-size: 13px; color: #888;">
            &copy; <?= date("Y") ?> CLUBMANAGEMENT. All Rights Reserved.
        </div>
    </div>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" title="Back to Top">
        <i class="fa fa-arrow-up"></i>
    </a>
</footer>

<!-- Footer & Back-to-Top Styles -->
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.footer a:hover {
    color: #f1c40f !important;
}

.footer a:hover span:last-child {
    width: 100% !important;
}

.footer a:hover i.fa-angle-right {
    transform: translateX(3px) !important;
}

.footer li:hover {
    transform: translateX(5px) !important;
}

.footer .socials a:hover i {
    color: #111111 !important;
}

.footer .socials a:hover span {
    transform: scale(1) !important;
}

.footer .foot-up:hover div {
    transform: translateY(-3px);
    box-shadow: 0 5px 10px rgba(241,196,15,0.3);
}

.footer .newsletter-signup button:hover {
    background-color: #e0b40d !important;
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #f1c40f;
    color: #111;
    font-size: 20px;
    padding: 10px 12px;
    border-radius: 50%;
    text-align: center;
    display: none;
    z-index: 999;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: background-color 0.3s, transform 0.3s;
}

.back-to-top:hover {
    background-color: #e0b40d;
    transform: translateY(-3px);
}
</style>

<!-- Back-to-Top Script -->
<script>
    window.addEventListener("scroll", function () {
        const btn = document.querySelector(".back-to-top");
        btn.style.display = window.scrollY > 300 ? "block" : "none";
    });

    document.querySelector(".back-to-top").addEventListener("click", function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
