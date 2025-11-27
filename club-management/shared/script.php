<script type="text/javascript" src="<?= base_url("js/library/jquery.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/jquery-ui.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/bootstrap.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/jquery.sticky.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/jquery.jcarousel.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/jcarousel.connected-carousels.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/owl.carousel.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/progressbar.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/jquery.bracket.min.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/chartist.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/Chart.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/fancySelect.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/isotope.pkgd.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/imagesloaded.pkgd.js") ?>"></script>

<script type="text/javascript" src="<?= base_url("js/jquery.team-coundown.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/matches-slider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/header.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/matches_broadcast_listing.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/news-line.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/match_galery.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/main-club-gallery.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/product-slider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/circle-bar.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/standings.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/shop-price-filter.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/timeseries.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/radar.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/slider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/preloader.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/diagram.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/bi-polar-diagram.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/label-placement-diagram.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/donut-chart.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/animate-donut.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/advanced-smil.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/svg-path.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/pick-circle.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/horizontal-bar.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/gauge-chart.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/stacked-bar.js") ?>"></script>

<script type="text/javascript" src="<?= base_url("js/library/chartist-plugin-legend.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/chartist-plugin-threshold.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/library/chartist-plugin-pointlabels.js") ?>"></script>

<script type="text/javascript" src="<?= base_url("js/treshold.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/visible.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/anchor.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/landing_carousel.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/landing_sport_standings.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/twitterslider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/champions.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/landing_mainnews_slider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/carousel.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/video_slider.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/footer_slides.js") ?>"></script>
<script type="text/javascript" src="<?= base_url("js/player_test.js") ?>"></script>

<script type="text/javascript" src="<?= base_url("js/main.js") ?>"></script>

<!--CHATBOT SWITCHER BEGIN-->
<a class="demo-switcher-small-button">
    <i class="fa fa-comment fa-fw margin-bottom"></i>
</a>
<div class="demo-switcher">
    <div class="switcher-header">
        <p><i class="fa fa-comment" aria-hidden="true"></i> ClubHub AI Chat</p>
    </div>
    <div class="switcher-menu">
        <div class="chat-container">
            <div class="chat-messages" id="chat-messages">
                <!-- Messages will appear here -->
            </div>
            <div class="chat-input">
                <input type="text" id="user-input" placeholder="Ask me something...">
                <button id="send-button"><i class="fa fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-container {
        padding: 10px;
    }

    .chat-messages {
        height: 300px;
        overflow-y: auto;
        margin-bottom: 10px;
        border: 1px solid #eee;
        padding: 10px;
        border-radius: 5px;
    }

    .chat-input {
        display: flex;
    }

    .chat-input input {
        flex: 1;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px 0 0 4px;
    }

    .chat-input button {
        padding: 8px 15px;
        background: #4CAF50;
        color: white;
        border: none;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
    }

    .message {
        margin-bottom: 10px;
        padding: 8px;
        border-radius: 4px;
    }

    .user-message {
        background: #e3f2fd;
        text-align: right;
    }

    .bot-message {
        background: #f1f1f1;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sendButton = document.getElementById('send-button');
        const userInput = document.getElementById('user-input');
        const chatMessages = document.getElementById('chat-messages');

        // Function to add a message to the chat
        function addMessage(text, isUser) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
            messageDiv.textContent = text;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Function to call your API
        async function callChatAPI(message) {
            const API_URL = 'https://openrouter.ai/api/v1/chat/completions';
            const API_KEY = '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';

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_KEY}`,
                        'HTTP-Referer': window.location.origin,
                        'X-Title': 'ClubHub AI Chat'
                    },
                    body: JSON.stringify({
                        model: "deepseek/deepseek-r1:free",
                        messages: [
                            {
                                role: "user",
                                content: message
                            }
                        ]
                    })
                });

                if (!response.ok) {
                    throw new Error(`API request failed with status ${response.status}`);
                }

                const data = await response.json();
                return data.choices[0].message.content;
            } catch (error) {
                console.error('API Error:', error);
                return "Sorry, I'm having trouble connecting to the service.";
            }
        }

        // Event listener for send button
        sendButton.addEventListener('click', async function() {
            const message = userInput.value.trim();
            if (message) {
                addMessage(message, true);
                userInput.value = '';

                const botResponse = await callChatAPI(message);
                addMessage(botResponse, false);
            }
        });

        // Send message on Enter key
        userInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendButton.click();
            }
        });
    });
</script>

<!--CHATBOT SWITCHER END-->  

<script type="text/javascript" src="<?= base_url("dev-assets/demo-switcher.js") ?>"></script>
</body>


</html>
<?php

?>