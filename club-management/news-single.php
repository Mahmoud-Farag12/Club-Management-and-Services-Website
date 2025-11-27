<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

// Add custom styles for improved news page
echo '<style>
.news-single {
    padding: 40px 0;
    background: #f9f9f9;
}
.news-single .main-post {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 25px;
    margin-bottom: 30px;
}
.news-single .main-post .date-category {
    margin-bottom: 15px;
    color: #777;
    font-size: 14px;
    display: flex;
    align-items: center;
}
.news-single .main-post .date-category > div {
    margin-right: 15px;
    display: flex;
    align-items: center;
}
.news-single .main-post .date-category i {
    margin-right: 6px;
    color: #F08A0A;
}
.news-single .image-wrap {
    margin-bottom: 25px;
    border-radius: 5px;
    overflow: hidden;
}
.news-single .image-wrap img {
    width: 100%;
    transition: transform 0.3s ease;
}
.news-single .image-wrap:hover img {
    transform: scale(1.02);
}
.news-single .post-content {
    font-size: 16px;
    line-height: 1.8;
    color: #444;
    margin-bottom: 30px;
}
.news-single .post-nav {
    border-top: 1px solid #eee;
    padding-top: 20px;
    margin-top: 20px;
}
.news-single .post-nav .prev-post,
.news-single .post-nav .next-post {
    padding: 15px;
    background: #f5f5f5;
    border-radius: 5px;
    transition: all 0.3s ease;
}
.news-single .post-nav .prev-post:hover,
.news-single .post-nav .next-post:hover {
    background: #eee;
}
.news-single .post-nav a {
    font-weight: 600;
    color: #F08A0A;
    text-decoration: none;
    display: block;
    margin-bottom: 5px;
}
.news-single .post-nav .name {
    color: #444;
    font-size: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

.news-single .related-posts {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 25px;
}
.news-single .related-posts h5 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    font-weight: 700;
    color: #333;
}
.news-single .related-posts .item {
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}
.news-single .related-posts .item:hover {
    transform: translateY(-5px);
}
.news-single .related-posts .image {
    display: block;
    height: 180px;
    overflow: hidden;
    margin-bottom: 10px;
    border-radius: 5px;
    background: #eee;
}
.news-single .related-posts .image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.news-single .related-posts .image:hover img {
    transform: scale(1.05);
}
.news-single .related-posts .info {
    padding: 10px;
}
.news-single .related-posts .name {
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
    display: block;
    text-decoration: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.news-single .related-posts .date {
    font-size: 12px;
    color: #777;
}

.news-single .sidebar {
    position: sticky;
    top: 20px;
}
.news-single .sidebar-block {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 20px;
    margin-bottom: 30px;
}
.news-single .sidebar-block h5 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    font-weight: 700;
    color: #333;
}
.news-single .sidebar-block .item {
    display: flex;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f5f5f5;
}
.news-single .sidebar-block .item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}
.news-single .sidebar-block .image {
    width: 80px;
    height: 60px;
    overflow: hidden;
    border-radius: 3px;
    margin-right: 15px;
    flex-shrink: 0;
    background: #eee;
}
.news-single .sidebar-block .image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.news-single .sidebar-block .image:hover img {
    transform: scale(1.1);
}
.news-single .sidebar-block .info {
    flex-grow: 1;
}
.news-single .sidebar-block .name {
    font-weight: 600;
    font-size: 14px;
    line-height: 1.4;
    margin-bottom: 5px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-decoration: none;
    color: #333;
}
.news-single .sidebar-block .name:hover {
    color: #F08A0A;
}
.news-single .sidebar-block .date {
    font-size: 12px;
    color: #777;
}
.news-single .categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.news-single .categories-list li {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f5f5f5;
}
.news-single .categories-list li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}
.news-single .categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #444;
    text-decoration: none;
    transition: all 0.3s ease;
}
.news-single .categories-list a:hover {
    color: #F08A0A;
}
.news-single .categories-list .count {
    background: #f5f5f5;
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 12px;
    color: #777;
    transition: all 0.3s ease;
}
.news-single .categories-list a:hover .count {
    background: #F08A0A;
    color: #fff;
}

.alert-dismissible {
    position: relative;
    border-radius: 5px;
}
.alert-dismissible .close {
    position: absolute;
    top: 10px;
    right: 10px;
    color: inherit;
    opacity: 0.8;
}
.alert-dismissible .close:hover {
    opacity: 1;
}
.alert {
    margin-bottom: 20px;
    transition: all 0.5s ease;
}
.alert .btn-xs {
    margin-left: 10px;
    border-radius: 3px;
    padding: 2px 8px;
    font-size: 12px;
}
.alert-dismissible .btn-xs {
    vertical-align: middle;
}
.fade {
    opacity: 1;
}

.social-share {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}
.social-share a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: #fff;
    transition: all 0.3s ease;
}
.social-share a:hover {
    transform: translateY(-3px);
}
.social-share .facebook {
    background: #3b5998;
}
.social-share .twitter {
    background: #1da1f2;
}
.social-share .linkedin {
    background: #0077b5;
}
.social-share .pinterest {
    background: #bd081c;
}
.social-share .whatsapp {
    background: #25d366;
}
</style>';

// Check if ID parameter is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: news.php');
    exit;
}

// Get the news article
$id = mysqli_real_escape_string($connect, $_GET['id']);
$news_query = "SELECT * FROM news WHERE id = $id";
$news_result = mysqli_query($connect, $news_query);

// Check if article exists
if (mysqli_num_rows($news_result) == 0) {
    header('Location: news.php');
    exit;
}

$news = mysqli_fetch_assoc($news_result);

// Format date for display
$publish_date = date('F j, Y', strtotime($news['created_at']));

// Get related articles based on creation date
$related_query = "SELECT id, title, image, created_at FROM news 
                 WHERE id != $id 
                 ORDER BY created_at DESC LIMIT 3";
$related_result = mysqli_query($connect, $related_query);

$related_articles = [];
if ($related_result && mysqli_num_rows($related_result) > 0) {
    while ($row = mysqli_fetch_assoc($related_result)) {
        $related_articles[] = $row;
    }
}

// Get previous and next articles
$prev_article = null;
$next_article = null;

$prev_query = "SELECT id, title FROM news WHERE id < $id ORDER BY id DESC LIMIT 1";
$prev_result = mysqli_query($connect, $prev_query);
if ($prev_result && mysqli_num_rows($prev_result) > 0) {
    $prev_article = mysqli_fetch_assoc($prev_result);
}

$next_query = "SELECT id, title FROM news WHERE id > $id ORDER BY id ASC LIMIT 1";
$next_result = mysqli_query($connect, $next_query);
if ($next_result && mysqli_num_rows($next_result) > 0) {
    $next_article = mysqli_fetch_assoc($next_result);
}

// Generate meta description for SEO
$meta_description = substr(strip_tags($news['content']), 0, 155);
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
                            <li><a href="news.php">News</a>/</li>
                            <li><?php echo htmlspecialchars($news['title']); ?></li>
                        </ul>
                        <h1><?php echo htmlspecialchars($news['title']); ?></h1>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

<div class="news-single">
    <div class="container">
        <?php 
        // Add alert message if coming from search results
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            echo '<div class="alert alert-info alert-dismissible fade in" role="alert">';
            echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
            echo 'You came from search results for: <strong>' . htmlspecialchars($_GET['search']) . '</strong> ';
            echo '<a href="news.php?search=' . urlencode($_GET['search']) . '" class="btn btn-xs btn-default">Back to search results</a>';
            echo '</div>';
        }
        
        // Add alert message if coming from date archive
        if (isset($_GET['month']) && isset($_GET['year'])) {
            $month = intval($_GET['month']);
            $year = intval($_GET['year']);
            $month_name = date("F", mktime(0, 0, 0, $month, 1));
            
            if (isset($_GET['day'])) {
                $day = intval($_GET['day']);
                $display_date = date("F j, Y", mktime(0, 0, 0, $month, $day, $year));
            } else {
                $display_date = $month_name . ' ' . $year;
            }
            
            echo '<div class="alert alert-info alert-dismissible fade in" role="alert">';
            echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
            echo 'You came from news archive: <strong>' . $display_date . '</strong> ';
            
            $back_link = 'news.php?month=' . $month . '&year=' . $year;
            if (isset($_GET['day'])) {
                $back_link .= '&day=' . $day;
            }
            if (isset($_GET['search'])) {
                $back_link .= '&search=' . urlencode($_GET['search']);
            }
            
            echo '<a href="' . $back_link . '" class="btn btn-xs btn-default">Back to archive</a>';
            echo '</div>';
        }
        ?>
        <div class="row">
            <div class="col-md-8">
                <!-- Article Content -->
                <article class="main-post">
                    <!-- Date -->
                    <div class="date-category">
                        <div class="date">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                            <?php echo $publish_date; ?>
                        </div>
                        <div class="views">
                            <i class="fa fa-eye" aria-hidden="true"></i>
                            <!-- Simulated view count -->
                            <?php echo rand(50, 500); ?> views
                        </div>
                    </div>
                    
                    <!-- Image -->
                    <?php if (!empty($news['image'])): ?>
                        <div class="image-wrap">
                            <img src="admin/app/news/uploads/<?php echo htmlspecialchars($news['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($news['title']); ?>"
                                 class="img-responsive" 
                                 onerror="this.src='images/common/store-item-img.jpg'">
                        </div>
                    <?php endif; ?>
                    
                    <!-- Content -->
                    <div class="post-content">
                        <?php echo nl2br(htmlspecialchars($news['content'])); ?>
                    </div>
                    
                    <!-- Social Share -->
                    <div class="social-share">
                        <span style="margin-right:10px;font-weight:600;">Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" class="facebook">
                            <i class="fa fa-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($news['title']); ?>" 
                           target="_blank" class="twitter">
                            <i class="fa fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" class="linkedin">
                            <i class="fa fa-linkedin"></i>
                        </a>
                        <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&media=<?php echo !empty($news['image']) ? urlencode('http://' . $_SERVER['HTTP_HOST'] . '/admin/app/news/uploads/' . $news['image']) : ''; ?>&description=<?php echo urlencode($news['title']); ?>" 
                           target="_blank" class="pinterest">
                            <i class="fa fa-pinterest"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($news['title'] . ' - http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" class="whatsapp">
                            <i class="fa fa-whatsapp"></i>
                        </a>
                    </div>
                    
                    <!-- Navigation between articles -->
                    <div class="post-nav">
                        <div class="row">
                            <div class="col-sm-6">
                                <?php if ($prev_article): ?>
                                    <div class="prev-post">
                                        <a href="news-single.php?id=<?php echo $prev_article['id']; ?>">
                                            <i class="fa fa-angle-left" aria-hidden="true"></i> Previous Article
                                        </a>
                                        <span class="name"><?php echo htmlspecialchars($prev_article['title']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-sm-6">
                                <?php if ($next_article): ?>
                                    <div class="next-post">
                                        <a href="news-single.php?id=<?php echo $next_article['id']; ?>">
                                            Next Article <i class="fa fa-angle-right" aria-hidden="true"></i>
                                        </a>
                                        <span class="name"><?php echo htmlspecialchars($next_article['title']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
                
                <!-- Related articles -->
                <?php if (!empty($related_articles)): ?>
                    <div class="related-posts">
                        <h5>You May Also Like</h5>
                        <div class="row">
                            <?php foreach ($related_articles as $article): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item">
                                        <a href="news-single.php?id=<?php echo $article['id']; ?>" class="image">
                                            <?php if (!empty($article['image'])): ?>
                                                <img src="admin/app/news/uploads/<?php echo htmlspecialchars($article['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($article['title']); ?>"
                                                     onerror="this.src='images/common/store-item-img.jpg'">
                                            <?php else: ?>
                                                <img src="images/common/store-item-img.jpg" alt="No image">
                                            <?php endif; ?>
                                        </a>
                                        <div class="info">
                                            <a href="news-single.php?id=<?php echo $article['id']; ?>" class="name"><?php echo htmlspecialchars($article['title']); ?></a>
                                            <div class="date"><?php echo date('d M Y', strtotime($article['created_at'])); ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="sidebar">
                    <!-- Search box -->
                    <div class="sidebar-block">
                        <h5>Search News</h5>
                        <form action="news.php" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search news...">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                </span>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Recent News -->
                    <div class="sidebar-block">
                        <h5>Recent News</h5>
                        <?php
                        $recent_query = "SELECT id, title, image, created_at FROM news 
                                        WHERE id != $id 
                                        ORDER BY created_at DESC LIMIT 5";
                        $recent_result = mysqli_query($connect, $recent_query);
                        
                        if ($recent_result && mysqli_num_rows($recent_result) > 0):
                            while ($recent = mysqli_fetch_assoc($recent_result)):
                        ?>
                            <div class="item">
                                <?php if (!empty($recent['image'])): ?>
                                    <a href="news-single.php?id=<?php echo $recent['id']; ?>" class="image">
                                        <img src="admin/app/news/uploads/<?php echo htmlspecialchars($recent['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($recent['title']); ?>"
                                             onerror="this.src='images/common/store-item-img.jpg'">
                                    </a>
                                <?php endif; ?>
                                <div class="info">
                                    <a href="news-single.php?id=<?php echo $recent['id']; ?>" class="name">
                                        <?php echo htmlspecialchars($recent['title']); ?>
                                    </a>
                                    <div class="date"><?php echo date('d M Y', strtotime($recent['created_at'])); ?></div>
                                </div>
                            </div>
                        <?php 
                            endwhile;
                        endif;
                        ?>
                    </div>
                    
                    <!-- Archives -->
                    <div class="sidebar-block">
                        <h5>Archives</h5>
                        <ul class="categories-list">
                            <?php
                            // Get monthly archives instead of categories
                            $archives_query = "SELECT DISTINCT YEAR(created_at) as year, MONTH(created_at) as month, 
                                              COUNT(*) as count 
                                              FROM news 
                                              GROUP BY YEAR(created_at), MONTH(created_at) 
                                              ORDER BY year DESC, month DESC";
                            $archives_result = mysqli_query($connect, $archives_query);
                            
                            if ($archives_result):
                                while ($archive = mysqli_fetch_assoc($archives_result)):
                                    $month_name = date("F", mktime(0, 0, 0, $archive['month'], 1));
                            ?>
                                <li>
                                    <a href="news.php?month=<?php echo $archive['month']; ?>&year=<?php echo $archive['year']; ?>">
                                        <span class="count"><?php echo $archive['count']; ?></span>
                                        <?php echo $month_name . ' ' . $archive['year']; ?>
                                    </a>
                                </li>
                            <?php 
                                endwhile;
                            endif;
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>

<!-- Auto-dismiss alerts after 5 seconds -->
<script>
$(document).ready(function() {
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
});
</script> 