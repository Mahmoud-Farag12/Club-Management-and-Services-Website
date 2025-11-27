<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';
?>

<style>
    .faq-section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }
    
    .faq-header {
        text-align: center;
        margin-bottom: 60px;
    }
    
    .faq-header h1 {
        color: #1a237e;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .faq-header p {
        color: #546e7a;
        font-size: 1.1rem;
    }
    
    .faq-item {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .faq-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .faq-question {
        color: #1a237e;
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    
    .faq-question::before {
        content: "Q:";
        color: #3f51b5;
        font-weight: 800;
        margin-right: 10px;
        font-size: 1.1rem;
    }
    
    .faq-answer {
        color: #455a64;
        line-height: 1.6;
        margin-bottom: 0;
        padding-left: 25px;
        position: relative;
    }
    
    .faq-answer::before {
        content: "A:";
        color: #3f51b5;
        font-weight: 800;
        position: absolute;
        left: 0;
    }
    
    .faq-answer ul {
        margin-top: 10px;
        padding-left: 20px;
    }
    
    .faq-answer li {
        margin-bottom: 8px;
        color: #455a64;
    }
    
    h2 {
        color: #1a237e;
        font-weight: 700;
        margin: 40px 0 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e8eaf6;
    }
    
    @media (max-width: 768px) {
        .faq-section {
            padding: 40px 0;
        }
        
        .faq-header h1 {
            font-size: 2rem;
        }
        
        .faq-item {
            padding: 20px;
        }
    }
</style>

<div class="container faq-section">
    <div class="faq-header">
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to common questions about our club</p>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Membership Questions -->
            <h2 class="mb-4">Membership</h2>
            <div class="faq-item">
                <h3 class="faq-question">How do I become a member of the club?</h3>
                <p class="faq-answer">To become a member, you need to fill out the membership application form available on our website. After submission, our membership committee will review your application and contact you within 5-7 business days.</p>
            </div>

            <div class="faq-item">
                <h3 class="faq-question">What are the membership fees?</h3>
                <p class="faq-answer">Membership fees vary depending on the type of membership you choose. We offer annual and monthly payment options. Please visit our membership page for detailed pricing information.</p>
            </div>

            <!-- Club Activities -->
            <h2 class="mb-4 mt-5">Club Activities</h2>
            <div class="faq-item">
                <h3 class="faq-question">What activities does the club offer?</h3>
                <p class="faq-answer">Our club offers a wide range of activities including sports events, cultural programs, workshops, networking events, and social gatherings. Check our events calendar for upcoming activities.</p>
            </div>

            <div class="faq-item">
                <h3 class="faq-question">How can I participate in club events?</h3>
                <p class="faq-answer">Members can register for events through our website or mobile app. Some events may require pre-registration, while others allow walk-in participation. Check the specific event details for registration requirements.</p>
            </div>

            <!-- Facilities -->
            <h2 class="mb-4 mt-5">Facilities</h2>
            <div class="faq-item">
                <h3 class="faq-question">What facilities are available to members?</h3>
                <p class="faq-answer">Our club provides various facilities including sports courts, swimming pool, fitness center, meeting rooms, and dining areas. Access to specific facilities may depend on your membership type.</p>
            </div>

            <div class="faq-item">
                <h3 class="faq-question">How can I book club facilities?</h3>
                <p class="faq-answer">Facilities can be booked through our online booking system. Members can log in to their account and make reservations up to 7 days in advance. Some facilities may require additional fees.</p>
            </div>

            <!-- Rules and Regulations -->
            <h2 class="mb-4 mt-5">Rules and Regulations</h2>
            <div class="faq-item">
                <h3 class="faq-question">What are the club's operating hours?</h3>
                <p class="faq-answer">The club is open from 6:00 AM to 10:00 PM on weekdays and 7:00 AM to 9:00 PM on weekends. Some facilities may have different operating hours.</p>
            </div>

            <div class="faq-item">
                <h3 class="faq-question">Can I bring guests to the club?</h3>
                <p class="faq-answer">Yes, members can bring guests. Guest passes are available at the reception desk. Each member is allowed a limited number of guest visits per month. Please check with the front desk for current guest policy details.</p>
            </div>

            <!-- Contact Information -->
            <h2 class="mb-4 mt-5">Contact Information</h2>
            <div class="faq-item">
                <h3 class="faq-question">How can I contact the club administration?</h3>
                <p class="faq-answer">You can reach us through multiple channels:
                    <ul>
                        <li>Phone: (555) 123-4567</li>
                        <li>Email: info@clubmanagement.com</li>
                        <li>Visit our reception desk during operating hours</li>
                    </ul>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>