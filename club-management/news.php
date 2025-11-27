<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

// Add custom styles for improved news page
echo '<style>
.content {
    background: #f9f9f9;
    padding: 40px 0;
}
.news-list {
    padding-left: 30px;
}
.news-list .item {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
    overflow: hidden;
    display: flex;
    flex-direction: row;
}
.news-list .item.img-top {
    flex-direction: row-reverse;
}
.news-list .item .img-wrap {
    flex: 0 0 40%;
    position: relative;
    overflow: hidden;
}
.news-list .item .img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.news-list .item .img-wrap:hover img {
    transform: scale(1.05);
}
.news-list .item .info {
    flex: 1;
    padding: 25px;
}
.news-list .item .name {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 10px;
    display: block;
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}
.news-list .item .name:hover {
    color: #F08A0A;
}
.news-list .item .wrap {
    color: #777;
    font-size: 14px;
    margin-bottom: 15px;
}
.news-list .item .wrap a {
    color: #777;
    text-decoration: none;
}
.news-list .item .wrap a:hover {
    color: #F08A0A;
}
.news-list .item p {
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}
.news-list .continue {
    display: inline-block;
    color: #F08A0A;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}
.news-list .continue:hover {
    border-color: #F08A0A;
}

.sidebar {
    position: sticky;
    top: 20px;
}
.sidebar-menu-wrap,
.sidebar-search-wrap,
.sidebar-calendar {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 20px;
    margin-bottom: 30px;
}
.sidebar h6 {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    font-weight: 700;
    color: #333;
}
.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.categories-list li {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f5f5f5;
}
.categories-list li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}
.categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #444;
    text-decoration: none;
    transition: all 0.3s ease;
}
.categories-list a:hover {
    color: #F08A0A;
}
.categories-list .count {
    background: #f5f5f5;
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 12px;
    color: #777;
    transition: all 0.3s ease;
}
.categories-list a:hover .count {
    background: #F08A0A;
    color: #fff;
}

.sidebar-search-wrap .wrap {
    position: relative;
}
.sidebar-search-wrap input {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #eee;
    border-radius: 5px;
    font-size: 14px;
    transition: all 0.3s ease;
}
.sidebar-search-wrap input:focus {
    border-color: #F08A0A;
    outline: none;
    box-shadow: 0 0 5px rgba(240, 138, 10, 0.2);
}
.sidebar-search-wrap button {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #777;
    cursor: pointer;
    transition: color 0.3s ease;
}
.sidebar-search-wrap button:hover {
    color: #F08A0A;
}

.pagination-wrap {
    text-align: center;
    margin-top: 30px;
}
.pagination {
    display: inline-flex;
    list-style: none;
    padding: 0;
    margin: 0;
    border-radius: 5px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.pagination li {
    margin: 0;
}
.pagination li a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    background: #fff;
    color: #444;
    text-decoration: none;
    border-right: 1px solid #eee;
    transition: all 0.3s ease;
}
.pagination li:last-child a {
    border-right: none;
}
.pagination li.active a {
    background: #F08A0A;
    color: #fff;
}
.pagination li a:hover {
    background: #f5f5f5;
}
.pagination li.active a:hover {
    background: #F08A0A;
}

#wp-calendar {
    width: 100%;
    text-align: center;
}
#wp-calendar caption {
    margin-bottom: 10px;
    font-weight: 600;
    color: #333;
}
#wp-calendar th {
    padding: 5px 0;
    text-align: center;
    background: #f5f5f5;
}
#wp-calendar td {
    padding: 5px 0;
}
#wp-calendar a {
    display: block;
    border-radius: 50%;
    background: #F08A0A;
    color: #fff;
    text-decoration: none;
    width: 30px;
    height: 30px;
    line-height: 30px;
    margin: 0 auto;
    transition: all 0.3s ease;
}
#wp-calendar a:hover {
    background: #d97b09;
    transform: scale(1.1);
}
#wp-calendar td.selected {
    background: #f9f0e6;
}
#calendar_wrap tfoot a {
    color: #F08A0A;
    text-decoration: none;
    transition: all 0.3s ease;
}
#calendar_wrap tfoot a:hover {
    text-decoration: underline;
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

@media (max-width: 991px) {
    .sidebar {
        position: static;
    }
    .news-list {
        padding-left: 15px;
    }
}
@media (max-width: 767px) {
    .news-list .item,
    .news-list .item.img-top {
        flex-direction: column;
    }
    .news-list .item .img-wrap {
        flex: 0 0 auto;
        height: 200px;
    }
}
</style>';

// Get news articles from the database
$news_query = "SELECT * FROM news ORDER BY created_at DESC";
$news_result = mysqli_query($connect, $news_query);

// Get total number of news articles for pagination
$total_news_query = "SELECT COUNT(*) as total FROM news";
$total_result = mysqli_query($connect, $total_news_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_news = $total_row['total'];

// Pagination settings
$news_per_page = 5;
$total_pages = ceil($total_news / $news_per_page);

// Get current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($page, $total_pages)); // Ensure page is between 1 and total pages

// Calculate offset for query
$offset = ($page - 1) * $news_per_page;

// Get news for current page
$paginated_query = "SELECT * FROM news ORDER BY created_at DESC LIMIT $offset, $news_per_page";
$news_result = mysqli_query($connect, $paginated_query);

// Remove the category query that was causing the error
// $categories_query = "SELECT category, COUNT(*) as count FROM news GROUP BY category";
// $categories_result = mysqli_query($connect, $categories_query);
// $categories = [];
// if ($categories_result) {
//     while ($row = mysqli_fetch_assoc($categories_result)) {
//         $categories[] = $row;
//     }
// }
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
                            <li>News</li>
                        </ul>
                        <h1>Club News</h1>
                    </div>
                </div>
            </div>	
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

    <!--CONTENT BEGIN-->

    <div class="content">
        <div class="container">
            <div class="row row-offcanvas row-offcanvas-left">

                <!--SIDEBAR BEGIN-->
<section class="sidebar col-xs-6 col-md-3 sidebar-offcanvas" id="sidebar">
    <div class="sidebar-menu-wrap">
        <h6>Archives</h6>
        <ul class="categories-list">
            <li>
                <a href="news.php"><span class="count"><?php echo $total_news; ?></span>All News</a>
            </li>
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
    <div class="sidebar-search-wrap">
        <h6>Search</h6>
        <form action="news.php" method="GET">
            <div class="wrap">
                <input type="text" name="search" placeholder="Search news..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
            </div>
        </form>
    </div>
    <div class="sidebar-calendar">
        <h6>News Calendar</h6>
        <div class="widget widget_calendar">
            <div id="calendar_wrap" class="calendar_wrap">
                <?php
                // Get current month and year
                $current_month = isset($_GET['cal_month']) ? intval($_GET['cal_month']) : intval(date('m'));
                $current_year = isset($_GET['cal_year']) ? intval($_GET['cal_year']) : intval(date('Y'));
                
                // Get month name
                $month_name = date('F', mktime(0, 0, 0, $current_month, 1, $current_year));
                
                // Get previous and next month/year
                $prev_month = ($current_month == 1) ? 12 : $current_month - 1;
                $prev_year = ($current_month == 1) ? $current_year - 1 : $current_year;
                $next_month = ($current_month == 12) ? 1 : $current_month + 1;
                $next_year = ($current_month == 12) ? $current_year + 1 : $current_year;
                
                // Get days with news articles for current month
                $days_with_news_query = "SELECT DAY(created_at) as day FROM news 
                                         WHERE MONTH(created_at) = $current_month 
                                         AND YEAR(created_at) = $current_year 
                                         GROUP BY DAY(created_at)";
                $days_with_news_result = mysqli_query($connect, $days_with_news_query);
                
                $days_with_news = [];
                if ($days_with_news_result) {
                    while ($row = mysqli_fetch_assoc($days_with_news_result)) {
                        $days_with_news[] = intval($row['day']);
                    }
                }
                
                // Get first and last day of month
                $first_day_timestamp = mktime(0, 0, 0, $current_month, 1, $current_year);
                $last_day = date('t', $first_day_timestamp); // t gives number of days in month
                $first_day_of_week = date('N', $first_day_timestamp); // 1 (Monday) through 7 (Sunday)
                
                ?>
                <table id="wp-calendar">
                    <caption>
                        <?php echo $month_name . ' ' . $current_year; ?>
                    </caption>
                    <thead>
                        <tr>
                            <th scope="col" title="Monday">M</th>
                            <th scope="col" title="Tuesday">T</th>
                            <th scope="col" title="Wednesday">W</th>
                            <th scope="col" title="Thursday">T</th>
                            <th scope="col" title="Friday">F</th>
                            <th scope="col" title="Saturday">S</th>
                            <th scope="col" title="Sunday">S</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                            // Add empty cells for days before the first day of month
                            for ($i = 1; $i < $first_day_of_week; $i++) {
                                echo '<td colspan="1" class="pad">&nbsp;</td>';
                            }
                            
                            // Add cells for days of the month
                            $day_of_week = $first_day_of_week;
                            for ($day = 1; $day <= $last_day; $day++) {
                                // Check if this day has news
                                $has_news = in_array($day, $days_with_news);
                                
                                // Check if this day is currently selected
                                $is_selected = isset($_GET['day']) && $_GET['day'] == $day && 
                                              isset($_GET['month']) && $_GET['month'] == $current_month && 
                                              isset($_GET['year']) && $_GET['year'] == $current_year;
                                
                                $class = $is_selected ? ' class="selected"' : '';
                                
                                if ($has_news) {
                                    echo '<td' . $class . '><a href="news.php?month=' . $current_month . '&year=' . $current_year . '&day=' . $day . 
                                         (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . 
                                         '">' . $day . '</a></td>';
                                } else {
                                    echo '<td' . $class . '>' . $day . '</td>';
                                }
                                
                                // Start a new row if needed
                                if ($day_of_week == 7) {
                                    echo '</tr>';
                                    if ($day < $last_day) {
                                        echo '<tr>';
                                    }
                                    $day_of_week = 1;
                                } else {
                                    $day_of_week++;
                                }
                            }
                            
                            // Add empty cells for days after the last day of month
                            if ($day_of_week > 1) {
                                for ($i = $day_of_week; $i <= 7; $i++) {
                                    echo '<td class="pad">&nbsp;</td>';
                                }
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" id="prev" class="pad">
                                <a href="news.php?cal_month=<?php echo $prev_month; ?>&cal_year=<?php echo $prev_year; 
                                    echo (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''); ?>">
                                    <?php echo date('F', mktime(0, 0, 0, $prev_month, 1, $prev_year)); ?>
                                </a>
                            </td>
                            <td class="pad">&nbsp;</td>
                            <td colspan="3" id="next" class="pad">
                                <a href="news.php?cal_month=<?php echo $next_month; ?>&cal_year=<?php echo $next_year;
                                    echo (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''); ?>">
                                    <?php echo date('F', mktime(0, 0, 0, $next_month, 1, $next_year)); ?>
                                </a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>	
<!--SIEDBAR END-->
                <!--NEWS LIST BEGIN-->
<div class="news-list col-xs-12 col-md-9">
    <p class="hidden-md hidden-lg">
        <button type="button" class="btn sidebar-btn" data-toggle="offcanvas" title="Toggle sidebar">sidebar</button>
    </p>
    
    <?php
    // Check if search parameter is provided
    $search_condition = '';
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = mysqli_real_escape_string($connect, $_GET['search']);
        $search_condition = " WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
        
        // Recalculate pagination
        $total_news_query = "SELECT COUNT(*) as total FROM news" . $search_condition;
        $total_result = mysqli_query($connect, $total_news_query);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_news = $total_row['total'];
        $total_pages = ceil($total_news / $news_per_page);
        
        // Get news for current page with search
        $paginated_query = "SELECT * FROM news" . $search_condition . " ORDER BY created_at DESC LIMIT $offset, $news_per_page";
        $news_result = mysqli_query($connect, $paginated_query);
        
        echo '<div class="alert alert-info alert-dismissible fade in" role="alert">';
        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
        echo 'Showing results for: <strong>' . htmlspecialchars($_GET['search']) . '</strong> (' . $total_news . ' results found) ';
        echo '<a href="news.php" class="btn btn-xs btn-default">Clear Filter</a>';
        echo '</div>';
    }
    
    // Add date-based filtering by year and month
    if (isset($_GET['month']) && isset($_GET['year']) && !empty($_GET['month']) && !empty($_GET['year'])) {
        $month = mysqli_real_escape_string($connect, $_GET['month']);
        $year = mysqli_real_escape_string($connect, $_GET['year']);
        
        // If day is specified, filter by specific day
        if (isset($_GET['day']) && !empty($_GET['day'])) {
            $day = mysqli_real_escape_string($connect, $_GET['day']);
            $date_condition = " WHERE DAY(created_at) = '$day' AND MONTH(created_at) = '$month' AND YEAR(created_at) = '$year'";
            
            // Get the date in readable format for display
            $display_date = date("F j, Y", mktime(0, 0, 0, $month, $day, $year));
        } else {
            // Filter by month and year only
            $date_condition = " WHERE MONTH(created_at) = '$month' AND YEAR(created_at) = '$year'";
            
            // Get the month name for display
            $month_name = date("F", mktime(0, 0, 0, $month, 1));
            $display_date = $month_name . ' ' . $year;
        }
        
        // If search is also applied, combine conditions
        if (!empty($search_condition)) {
            $date_condition = str_replace("WHERE", "AND", $date_condition);
        }
        
        // Recalculate pagination
        $total_news_query = "SELECT COUNT(*) as total FROM news" . $search_condition . $date_condition;
        $total_result = mysqli_query($connect, $total_news_query);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_news = $total_row['total'];
        $total_pages = ceil($total_news / $news_per_page);
        
        // Get news for current page with date filter
        $paginated_query = "SELECT * FROM news" . $search_condition . $date_condition . " ORDER BY created_at DESC LIMIT $offset, $news_per_page";
        $news_result = mysqli_query($connect, $paginated_query);
        
        echo '<div class="alert alert-info alert-dismissible fade in" role="alert">';
        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
        echo 'Showing news from: <strong>' . $display_date . '</strong> (' . $total_news . ' results found) ';
        
        // Only show 'Clear Filter' button if we're not showing search results
        if (empty($_GET['search'])) {
            echo '<a href="news.php" class="btn btn-xs btn-default">Clear Filter</a>';
        } else {
            // If both search and date filters are applied, provide a link back to just search results
            echo '<a href="news.php?search=' . urlencode($_GET['search']) . '" class="btn btn-xs btn-default">Clear Date Filter</a>';
        }
        
        echo '</div>';
    }
    
    // Remove category filter since category doesn't exist
    /* 
    // Check if category filter is applied
    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $category = mysqli_real_escape_string($connect, $_GET['category']);
        $category_condition = " WHERE category = '$category'";
        
        // If search is also applied, combine conditions
        if (!empty($search_condition)) {
            $category_condition = str_replace("WHERE", "AND", $category_condition);
        }
        
        // Recalculate pagination
        $total_news_query = "SELECT COUNT(*) as total FROM news" . $search_condition . $category_condition;
        $total_result = mysqli_query($connect, $total_news_query);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_news = $total_row['total'];
        $total_pages = ceil($total_news / $news_per_page);
        
        // Get news for current page with category filter
        $paginated_query = "SELECT * FROM news" . $search_condition . $category_condition . " ORDER BY created_at DESC LIMIT $offset, $news_per_page";
        $news_result = mysqli_query($connect, $paginated_query);
        
        echo '<div class="alert alert-info">Showing news in category: <strong>' . htmlspecialchars($_GET['category']) . '</strong> (' . $total_news . ' results found)</div>';
    }
    */
    
    // Display news articles
    if (mysqli_num_rows($news_result) > 0) {
        $count = 0;
        while ($news = mysqli_fetch_assoc($news_result)) {
            $count++;
            $has_image = !empty($news['image']);
            $image_class = $count % 2 == 0 ? '' : 'img-top';
            ?>
            <div class="item <?php echo $image_class; ?>">
                <?php if ($has_image): ?>
                    <div class="img-wrap">
                        <?php 
                        // Remove category badge
                        /* if (!empty($news['category'])): ?>
                            <div class="bage"><a href="news.php?category=<?php echo urlencode($news['category']); ?>"><?php echo htmlspecialchars($news['category']); ?></a></div>
                        <?php endif; */
                        ?>
                        <a href="news-single.php?id=<?php echo $news['id']; 
                            // Pass search parameter if it exists
                            echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                            
                            // Pass date parameters if they exist
                            if (isset($_GET['month']) && isset($_GET['year'])) {
                                echo '&month=' . $_GET['month'] . '&year=' . $_GET['year'];
                                if (isset($_GET['day'])) {
                                    echo '&day=' . $_GET['day'];
                                }
                            }
                        ?>">
                            <img src="admin/app/news/uploads/<?php echo htmlspecialchars($news['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($news['title']); ?>"
                                 onerror="this.src='images/common/store-item-img.jpg'">
                        </a>
                    </div>
                <?php endif; ?>
                <div class="info">
                    <a href="news-single.php?id=<?php echo $news['id']; 
                        // Pass search parameter if it exists
                        echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                        
                        // Pass date parameters if they exist
                        if (isset($_GET['month']) && isset($_GET['year'])) {
                            echo '&month=' . $_GET['month'] . '&year=' . $_GET['year'];
                            if (isset($_GET['day'])) {
                                echo '&day=' . $_GET['day'];
                            }
                        }
                    ?>" class="name"><?php echo htmlspecialchars($news['title']); ?></a>
                    <div class="wrap">
                        <a href="news-single.php?id=<?php echo $news['id']; 
                            // Pass search parameter if it exists
                            echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                            
                            // Pass date parameters if they exist
                            if (isset($_GET['month']) && isset($_GET['year'])) {
                                echo '&month=' . $_GET['month'] . '&year=' . $_GET['year'];
                                if (isset($_GET['day'])) {
                                    echo '&day=' . $_GET['day'];
                                }
                            }
                        ?>"><?php echo date('d M Y', strtotime($news['created_at'])); ?></a>
                        <?php 
                        // Remove author since it likely doesn't exist
                        /* if (!empty($news['author'])): ?>
                            by <a href="news.php?author=<?php echo urlencode($news['author']); ?>"><?php echo htmlspecialchars($news['author']); ?></a>
                        <?php endif; */
                        ?>
                    </div>
                    <div class="clear"></div>
                    <?php if (!$has_image || ($count > 2 && $count % 3 == 0)): ?>
                        <p><?php echo htmlspecialchars(substr(strip_tags($news['content']), 0, 200)) . '...'; ?></p>
                        <a href="news-single.php?id=<?php echo $news['id']; 
                            // Pass search parameter if it exists
                            echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                            
                            // Pass date parameters if they exist
                            if (isset($_GET['month']) && isset($_GET['year'])) {
                                echo '&month=' . $_GET['month'] . '&year=' . $_GET['year'];
                                if (isset($_GET['day'])) {
                                    echo '&day=' . $_GET['day'];
                                }
                            }
                        ?>" class="continue">Continue Reading</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="alert alert-warning">No news articles found.</div>';
    }
    ?>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination-wrap">
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li><a href="news.php?page=<?php echo ($page - 1) . 
                        (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . 
                        (isset($_GET['month']) && isset($_GET['year']) ? '&month=' . $_GET['month'] . '&year=' . $_GET['year'] : '') .
                        (isset($_GET['day']) ? '&day=' . $_GET['day'] : ''); ?>">
                        <i class="fa fa-chevron-left" aria-hidden="true"></i></a></li>
                <?php endif; ?>
                
                <?php
                // Show at most 5 page links
                $start_page = max(1, $page - 2);
                $end_page = min($start_page + 4, $total_pages);
                
                for ($i = $start_page; $i <= $end_page; $i++): 
                ?>
                    <li <?php echo ($i == $page) ? 'class="active"' : ''; ?>>
                        <a href="news.php?page=<?php echo $i . 
                            (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . 
                            (isset($_GET['month']) && isset($_GET['year']) ? '&month=' . $_GET['month'] . '&year=' . $_GET['year'] : '') . 
                            (isset($_GET['day']) ? '&day=' . $_GET['day'] : ''); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <li><a href="news.php?page=<?php echo ($page + 1) . 
                        (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . 
                        (isset($_GET['month']) && isset($_GET['year']) ? '&month=' . $_GET['month'] . '&year=' . $_GET['year'] : '') .
                        (isset($_GET['day']) ? '&day=' . $_GET['day'] : ''); ?>">
                        <i class="fa fa-chevron-right" aria-hidden="true"></i></a></li>
                <?php endif; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
<!--NEWS LIST END-->


            </div>
        </div>
    </div>

    <!--CONTENT END-->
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