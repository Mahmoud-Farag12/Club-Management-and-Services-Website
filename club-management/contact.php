<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

// Create contact_messages table if it doesn't exist
$check_table_query = "SHOW TABLES LIKE 'contact_messages'";
$table_exists = mysqli_query($connect, $check_table_query);

if (mysqli_num_rows($table_exists) == 0) {
    // Table doesn't exist, create it
    $create_table_query = "CREATE TABLE contact_messages (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(255),
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!mysqli_query($connect, $create_table_query)) {
        // Handle error
        $table_error = "Error creating table: " . mysqli_error($connect);
    } else {
        // Table created successfully
        $table_success = "Contact messages table created successfully!";
    }
}

// Initialize variables
$name = $email = $subject = $message = "";
$errors = [];
$success_message = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    if (empty($_POST['name'])) {
        $errors[] = "Name is required";
    } else {
        $name = mysqli_real_escape_string($connect, $_POST['name']);
    }
    
    if (empty($_POST['email'])) {
        $errors[] = "Email is required";
    } else {
        $email = mysqli_real_escape_string($connect, $_POST['email']);
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
    }
    
    $subject = mysqli_real_escape_string($connect, $_POST['subject']);
    
    if (empty($_POST['message'])) {
        $errors[] = "Message is required";
    } else {
        $message = mysqli_real_escape_string($connect, $_POST['message']);
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message) 
                        VALUES ('$name', '$email', '$subject', '$message')";
        
        if (mysqli_query($connect, $insert_query)) {
            $success_message = "Your message has been sent successfully! We will get back to you soon.";
            // Clear form fields after successful submission
            $name = $email = $subject = $message = "";
        } else {
            $errors[] = "Error: " . mysqli_error($connect);
        }
    }
}
?>

      <!--BREADCRUMBS BEGIN-->
<section class="image-header">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="info">
                    <div class="wrap">
                        <ul class="breadcrumbs">
                            <li><a href="index.php">Main</a>/</li>
                            <li>Contact</li>
                        </ul>
                        <h1>Contact Us</h1>
                    </div>
                </div>
            </div>	
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

    <!--CONTACT WRAP BEGIN-->
<section class="contacts-wrap">
    <div class="container">
        <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <?php echo $success_message; ?>
            
        </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <ul>
                <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-5">
                <h4>Head office</h4>	
                <p>Selvage mixtape coloring book, street art swag sriracha activated charcoal vegan hammock selfies distillery wayfarers dreamcatcher lyft beard. </p>
                <div class="contact-office-img">
                    <img class="img-responsive" src="images/soccer/contact-office-img.jpg" alt="contact-office-img">	
                </div>
                <ul class="contact-list">
                    <li><i class="fa fa-flag" aria-hidden="true"></i><span>276 Upper Parliament Street, Liverpool L8, Great Britain</span></li>
                    <li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:team@email.com">team@email.com</a></li>
                    <li class="phone"><i class="fa fa-phone" aria-hidden="true"></i><span>+61 3 8376 6284</span></li>
                </ul>
                <ul class="contact-bar">
                    <li class="facebook"><a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                    <li class="twitter"><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <li class="google"><a href="#"><i class="fa fa-google" aria-hidden="true"></i></a></li>
                    <li class="pinterest"><a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                </ul>
            </div>
            <div class="col-md-7">
                <h4>Get in touch</h4>	
                <div class="leave-comment-wrap">
                    <form id="contactForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">								
                        <div class="row">
                            <div class="col-md-6">
                                <div class="item">
                                    <label>
                                        <span>Name <i>*</i></span>
                                        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
                                    </label>
                                </div>	
                            </div>
                            <div class="col-md-6">
                                <div class="item">
                                    <label>
                                        <span>Email <i>*</i></span>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                                    </label>
                                </div>	
                            </div>
                            <div class="col-md-12">
                                <div class="item">
                                    <label>
                                        <span>Subject</span>
                                        <input type="text" name="subject" value="<?php echo htmlspecialchars($subject); ?>">
                                    </label>
                                </div>	
                            </div>
                            <div class="col-md-12">
                                <div class="item">
                                    <label>
                                        <span>Your message<i>*</i></span>
                                        <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="comment-submit">Send us message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="contacts-map">
        <img class="img-responsive" src="images/soccer/contacts-map.jpg" alt="contacts-map">
    </div>
</section>
<!--CONTACT WRAP END-->
    <?php
    include_once 'shared/footer.php';
    include_once 'shared/script.php';
    ?>
    
<!-- Auto-dismiss alerts and form resubmission prevention -->
<script>
$(document).ready(function() {
    // Clean the URL on page load if we came from a form submission
    if (window.history.replaceState && window.location.href.indexOf('?') !== -1) {
        cleanUrl();
    }
    
    // Set timeout for alerts to auto-close
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000); // 5000 milliseconds = 5 seconds
    
    // Make alerts manually dismissible
    $('.alert .close').on('click', function() {
        $(this).parent().fadeOut('slow', function() {
            $(this).remove();
        });
    });
    
    // Intercept form submission to prevent resubmission dialog
    $('#contactForm').submit(function(e) {
        var form = $(this);
        
        // Only intercept if JavaScript is properly working
        if (window.history && window.history.replaceState) {
            e.preventDefault();
            
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function(data) {
                    // Replace the current page content with the new content
                    // This will update the page with success/error messages
                    document.open();
                    document.write(data);
                    document.close();
                    
                    // Update URL to remove query params
                    cleanUrl();
                    
                    // Scroll to top
                    $('html, body').animate({ scrollTop: 0 }, 'slow');
                }
            });
        }
        // If JavaScript/AJAX isn't available, the form will submit normally
    });
});

// Function to clean the URL by removing query parameters
function cleanUrl() {
    if (window.history && window.history.replaceState) {
        // Get the current URL without query parameters
        var cleanPageUrl = window.location.protocol + "//" + 
                         window.location.host + 
                         window.location.pathname;
        
        // Replace the current URL without reloading the page
        window.history.replaceState(null, document.title, cleanPageUrl);
    }
}
</script>