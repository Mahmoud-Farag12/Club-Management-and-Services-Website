<!--MAIN SPONSOR SLIDER BEGIN-->
<div class="main-sponsor-slider-background">
    <!-- Add Sponsored by text -->
    <div class="sponsored-text" style="text-align: center; margin: 20px 0 30px; font-size: 24px; font-weight: bold; color: #333;">
        <h2>Sponsored by</h2>
    </div>
    <div id="main-sponsor-slider" class="carousel slide main-sponsor-slider" data-ride="carousel" data-interval="4000">
        <div class="carousel-inner" role="listbox" style="min-height: 220px;">
            <?php
            // Fetch all active sponsorships from the database
            $sponsorQuery = "SELECT * FROM sponsorships WHERE status = 'active' ORDER BY type";
            $sponsorResult = mysqli_query($connect, $sponsorQuery);
            
            if ($sponsorResult && mysqli_num_rows($sponsorResult) > 0) {
                $sponsors = [];
                while ($row = mysqli_fetch_assoc($sponsorResult)) {
                    $sponsors[] = $row;
                }
                
                // Split sponsors into groups of 3 for carousel items
                $sponsorGroups = array_chunk($sponsors, 3);
                
                foreach ($sponsorGroups as $index => $group) {
                    $activeClass = ($index === 0) ? 'active' : '';
                    echo '<div class="item ' . $activeClass . '">
                        <div class="container">
                            <div class="row">';
                    
                    foreach ($group as $sponsor) {
                        $sponsorTypeClass = '';
                        if ($sponsor['type'] === 'gold') {
                            $sponsorTypeClass = ' gold-sponsor';
                        } elseif ($sponsor['type'] === 'silver') {
                            $sponsorTypeClass = ' silver-sponsor';
                        } elseif ($sponsor['type'] === 'bronze') {
                            $sponsorTypeClass = ' bronze-sponsor';
                        }
                        
                        echo '<div class="col-xs-4 text-center sponsor-item">
                            <a href="' . base_url('sponsor.php') . '" title="' . htmlspecialchars($sponsor['name']) . '">
                                <div class="sponsor-image-container">
                                    <img class="sponsor-icons' . $sponsorTypeClass . '" 
                                         src="admin/app/sponsorship/uploads/' . htmlspecialchars($sponsor['logo']) . '" 
                                         alt="' . htmlspecialchars($sponsor['name']) . '">
                                </div>
                                <div class="sponsor-name">' . htmlspecialchars($sponsor['name']) . '</div>
                            </a>
                        </div>';
                    }
                    
                    // Fill remaining slots if less than 3 sponsors in group
                    $remainingSlots = 3 - count($group);
                    for ($i = 0; $i < $remainingSlots; $i++) {
                        echo '<div class="col-xs-4 text-center"></div>';
                    }
                    
                    echo '</div>
                        </div>
                    </div>';
                }
            } else {
                // Default content if no sponsors found
                echo '<div class="item active">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <p>No sponsors available at the moment</p>
                            </div>
                        </div>
                    </div>
                </div>';
            }
            ?>
            <!-- Controls -->
            <a class="nav-arrow left-arrow" href="#main-sponsor-slider" role="button" data-slide="prev">
                <i class="fa fa-angle-left" aria-hidden="true"></i>
                <span class="sr-only">Previous</span>
            </a>
            <a class="nav-arrow right-arrow" href="#main-sponsor-slider" role="button" data-slide="next">
                <i class="fa fa-angle-right" aria-hidden="true"></i>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>
<!--MAIN SPONSOR SLIDER END-->

<!-- Sponsor Styles -->
<style>
/* Carousel transition effects */
.carousel-inner .item {
  opacity: 0;
  transition: opacity 1.5s ease-in-out;
}

.carousel-inner .active {
  opacity: 1;
}

/* Hide carousel controls on mobile */
@media (max-width: 767px) {
  .main-sponsor-slider .nav-arrow {
    display: none;
  }
}

/* Sponsor styles */
.main-sponsor-slider .sponsor-icons {
  width: 180px;
  height: 100px;
  object-fit: contain;
  transition: transform 0.3s ease;
  padding: 10px;
  background-color: transparent;
  border-radius: 8px;
  border: none !important;
  box-shadow: none !important;
  animation: sponsorFloat 4s ease-in-out infinite;
  margin: 0 auto;
}

/* Make sure parent container maintains aspect ratio */
.sponsor-item {
  padding: 15px;
  transition: all 0.3s ease;
  height: 160px; /* Fixed height for all sponsor items */
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.sponsor-image-container {
  width: 200px;
  height: 110px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
}

.sponsor-item a {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  height: 100%;
  width: 100%;
}

.main-sponsor-slider .gold-sponsor {
  width: 200px;
  height: 110px;
  animation-duration: 4.5s;
}

.main-sponsor-slider .silver-sponsor,
.main-sponsor-slider .bronze-sponsor {
  animation-duration: 5s;
  animation-delay: 0.3s;
}

/* Define floating animation for sponsors */
@keyframes sponsorFloat {
  0% { 
    transform: translateY(0) rotate(0deg); 
  }
  25% {
    transform: translateY(-5px) rotate(-1deg);
  }
  50% { 
    transform: translateY(-10px) rotate(1deg); 
  }
  75% {
    transform: translateY(-5px) rotate(-1deg);
  }
  100% { 
    transform: translateY(0) rotate(0deg); 
  }
}

.sponsor-name {
  margin-top: 8px;
  font-size: 14px;
  font-weight: 600;
  color: #333;
  transition: color 0.3s ease;
}

.main-sponsor-slider a:hover .sponsor-icons {
  animation-play-state: paused;
}

.main-sponsor-slider a:hover .sponsor-name {
  color: #fc0;
}

.main-sponsor-slider-background {
  background-color: transparent;
  padding: 30px 0;
  border: none;
}
</style>

<script>
// Ensure sponsor carousel autoplays correctly
$(document).ready(function() {
    // Initialize the carousel with autoplay
    $('#main-sponsor-slider').carousel({
        interval: 4000,
        pause: "hover",
        wrap: true
    });
    
    // Force start the carousel
    $('#main-sponsor-slider').carousel('cycle');
});
</script> 