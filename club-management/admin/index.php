<?php
// Error reporting for development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required files with error checking
if (!@include_once './shared/head.php') {
    die('Failed to include head.php');
}

// Authentication and session check
auth();
check_admin_session();

// Include database connection and functions
if (!@include_once './vendor/env.php') {
    die('Failed to include env.php');
}
if (!@include_once './vendor/functions.php') {
    die('Failed to include functions.php');
}

// Initialize variables to prevent undefined variable errors
$sales_data = ['total_orders' => 0, 'total_revenue' => 0, 'avg_order_value' => 0];
$recent_orders = $top_products = $trend_result = $inventory_result = false;
$trend_dates = $trend_orders = $trend_revenue = [];
$inventory_labels = $inventory_data = [];

// Database connection check
if (!$connect) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Function to safely execute queries
function safe_query($connection, $query) {
    $result = mysqli_query($connection, $query);
    if (!$result) {
        error_log("Query failed: " . mysqli_error($connection) . "\nQuery: " . $query);
        return false;
    }
    return $result;
}

// Improved time elapsed function with proper week handling
function time_elapsed_string($datetime, $full = false) {
    try {
        if (empty($datetime)) {
            return 'just now';
        }
        
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        // Calculate weeks and remaining days
        $weeks = floor($diff->d / 7);
        $remaining_days = $diff->d % 7;
        
        $units = [
            'y' => 'year',
            'm' => 'month',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        ];
        
        // Prepare time parts
        $parts = [];
        
        // Handle years
        if ($diff->y > 0) {
            $parts[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
        }
        
        // Handle months
        if ($diff->m > 0) {
            $parts[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
        }
        
        // Handle weeks and days
        if ($weeks > 0) {
            $parts[] = $weeks . ' week' . ($weeks > 1 ? 's' : '');
        }
        if ($remaining_days > 0) {
            $parts[] = $remaining_days . ' day' . ($remaining_days > 1 ? 's' : '');
        }
        
        // Handle hours
        if ($diff->h > 0) {
            $parts[] = $diff->h . ' hour' . ($diff->h > 1 ? 's' : '');
        }
        
        // Handle minutes
        if ($diff->i > 0) {
            $parts[] = $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
        }
        
        // Handle seconds
        if ($diff->s > 0 && empty($parts)) {
            $parts[] = $diff->s . ' second' . ($diff->s > 1 ? 's' : '');
        }

        if (!$full) {
            $parts = array_slice($parts, 0, 1);
        }
        
        return $parts ? implode(', ', $parts) . ' ago' : 'just now';
    } catch (Exception $e) {
        error_log("time_elapsed_string error: " . $e->getMessage());
        return 'recently';
    }
}

try {
    // 1. Sales Summary with error handling
    $sales_query = "SELECT 
        COUNT(*) as total_orders,
        SUM(total_price) as total_revenue,
        AVG(total_price) as avg_order_value
    FROM paid_orders";
    
    $sales_result = safe_query($connect, $sales_query);
    if ($sales_result) {
        $sales_data = mysqli_fetch_assoc($sales_result) ?: $sales_data;
    }

    // 2. Recent Paid Orders with error handling
    $recent_orders_query = "SELECT 
        po.id as payment_id,
        o.order_number,
        po.total_price,
        po.payment_method,
        po.created_at,
        u.name AS customer_name
    FROM paid_orders po
    JOIN orders o ON po.order_id = o.id
    LEFT JOIN users u ON po.user_id = u.id
    ORDER BY po.created_at DESC
    LIMIT 5";
    
    $recent_orders = safe_query($connect, $recent_orders_query);

    // 3. Top Selling Products with error handling
    $top_products_query = "SELECT 
        m.id,
        m.name,
        m.price,
        SUM(od.quantity) as total_sold,
        SUM(od.subtotal) as total_revenue
    FROM order_details od
    JOIN merchandise m ON od.merchandise_id = m.id
    GROUP BY od.merchandise_id
    ORDER BY total_sold DESC
    LIMIT 5";
    
    $top_products = safe_query($connect, $top_products_query);

    // 4. Sales Trend Data (Last 30 days) with error handling
    $trend_query = "SELECT 
        DATE(po.created_at) as day,
        COUNT(*) as order_count,
        SUM(po.total_price) as daily_revenue
    FROM paid_orders po
    WHERE po.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(po.created_at)
    ORDER BY day ASC";
    
    $trend_result = safe_query($connect, $trend_query);
    if ($trend_result) {
        while ($row = mysqli_fetch_assoc($trend_result)) {
            $trend_dates[] = $row['day'];
            $trend_orders[] = (int)$row['order_count'];
            $trend_revenue[] = (float)$row['daily_revenue'];
        }
    }

    // 5. Inventory Status with error handling
    $inventory_query = "SELECT 
        stock_status,
        COUNT(*) as product_count
    FROM merchandise
    GROUP BY stock_status";
    
    $inventory_result = safe_query($connect, $inventory_query);
    if ($inventory_result) {
        while ($row = mysqli_fetch_assoc($inventory_result)) {
            $inventory_labels[] = ucfirst(str_replace('_', ' ', $row['stock_status']));
            $inventory_data[] = (int)$row['product_count'];
        }
    }

} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    // Continue execution with default values
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once './shared/head.php'; ?>
    <title>Dashboard - Club Management</title>
    <style>
        .card-icon {
            font-size: 1.5rem;
        }
        .info-card .card-title {
            font-size: 1rem;
        }
        .info-card h6 {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }
        .trend-change {
            font-size: 0.85rem;
        }
        .error-placeholder {
            color: #dc3545;
            font-style: italic;
        }
        .activity-item {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <?php include_once './shared/header.php'; ?>
    <?php include_once './shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>

        <section class="section dashboard">
            <div class="row">
                <!-- Left side columns -->
                <div class="col-lg-8">
                    <div class="row">
                        <!-- Sales Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Orders</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-cart"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6><?= isset($sales_data['total_orders']) ? number_format($sales_data['total_orders']) : '<span class="error-placeholder">N/A</span>' ?></h6>
                                            <span class="text-success small pt-1 fw-bold">All Time</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Revenue Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card revenue-card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Revenue</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success">
                                            <i class="bi bi-currency-dollar"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>$<?= isset($sales_data['total_revenue']) ? number_format($sales_data['total_revenue'], 2) : '<span class="error-placeholder">N/A</span>' ?></h6>
                                            <span class="text-success small pt-1 fw-bold">All Time</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Avg Order Value -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card customers-card">
                                <div class="card-body">
                                    <h5 class="card-title">Avg Order Value</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning">
                                            <i class="bi bi-graph-up"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>$<?= isset($sales_data['avg_order_value']) ? number_format($sales_data['avg_order_value'], 2) : '<span class="error-placeholder">N/A</span>' ?></h6>
                                            <span class="text-success small pt-1 fw-bold">All Time</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Sales Trend <span>| Last 30 Days</span></h5>
                                    <div id="reportsChart"></div>
                                    <script>
                                        document.addEventListener("DOMContentLoaded", () => {
                                            try {
                                                // Get the data from PHP
                                                const dates = <?= !empty($trend_dates) ? json_encode($trend_dates) : '[]' ?>;
                                                const ordersData = <?= !empty($trend_orders) ? json_encode($trend_orders) : '[]' ?>;
                                                const revenueData = <?= !empty($trend_revenue) ? json_encode($trend_revenue) : '[]' ?>;
                                                
                                                // Calculate reasonable max values for y-axis
                                                const maxOrders = Math.max(...ordersData, 10) * 1.2; // Ensure minimum of 10 and add 20% padding
                                                const maxRevenue = Math.max(...revenueData, 100) * 1.2; // Ensure minimum of 100 and add 20% padding
                                                
                                                // Format numbers for display
                                                const formatNumber = (value) => {
                                                    if (value >= 1000000) return (value/1000000).toFixed(1) + 'M';
                                                    if (value >= 1000) return (value/1000).toFixed(1) + 'K';
                                                    return value;
                                                };

                                                new ApexCharts(document.querySelector("#reportsChart"), {
                                                    series: [
                                                        {
                                                            name: 'Orders',
                                                            data: ordersData,
                                                            type: 'line'
                                                        },
                                                        {
                                                            name: 'Revenue ($)',
                                                            data: revenueData,
                                                            type: 'line'
                                                        }
                                                    ],
                                                    chart: {
                                                        height: 350,
                                                        type: 'line',
                                                        toolbar: {
                                                            show: true,
                                                            tools: {
                                                                download: true,
                                                                selection: true,
                                                                zoom: true,
                                                                zoomin: true,
                                                                zoomout: true,
                                                                pan: true,
                                                                reset: true
                                                            }
                                                        },
                                                        zoom: {
                                                            enabled: true
                                                        }
                                                    },
                                                    colors: ['#4154f1', '#2eca6a'],
                                                    stroke: {
                                                        curve: 'smooth',
                                                        width: [3, 3],
                                                        dashArray: [0, 0]
                                                    },
                                                    markers: {
                                                        size: 5,
                                                        hover: {
                                                            size: 7
                                                        }
                                                    },
                                                    xaxis: {
                                                        type: 'datetime',
                                                        categories: dates,
                                                        labels: {
                                                            formatter: function(value) {
                                                                return new Date(value).toLocaleDateString('en-US', { 
                                                                    month: 'short', 
                                                                    day: 'numeric' 
                                                                });
                                                            }
                                                        }
                                                    },
                                                    yaxis: [
                                                        {
                                                            title: {
                                                                text: 'Orders',
                                                                style: {
                                                                    color: '#4154f1'
                                                                }
                                                            },
                                                            min: 0,
                                                            max: maxOrders,
                                                            tickAmount: 5,
                                                            labels: {
                                                                formatter: function(val) {
                                                                    return formatNumber(val);
                                                                }
                                                            }
                                                        },
                                                        {
                                                            opposite: true,
                                                            title: {
                                                                text: 'Revenue ($)',
                                                                style: {
                                                                    color: '#2eca6a'
                                                                }
                                                            },
                                                            min: 0,
                                                            max: maxRevenue,
                                                            tickAmount: 5,
                                                            labels: {
                                                                formatter: function(val) {
                                                                    return formatNumber(val);
                                                                }
                                                            }
                                                        }
                                                    ],
                                                    tooltip: {
                                                        shared: true,
                                                        intersect: false,
                                                        y: {
                                                            formatter: function (value, { seriesIndex }) {
                                                                return seriesIndex === 0 ? 
                                                                    value + ' orders' : 
                                                                    '$' + value.toLocaleString();
                                                            }
                                                        },
                                                        x: {
                                                            format: 'MMM dd, yyyy'
                                                        }
                                                    },
                                                    legend: {
                                                        position: 'top',
                                                        horizontalAlign: 'center'
                                                    },
                                                    grid: {
                                                        borderColor: '#f1f1f1',
                                                    },
                                                    noData: {
                                                        text: "No data available",
                                                        align: 'center',
                                                        verticalAlign: 'middle'
                                                    }
                                                }).render();
                                            } catch (e) {
                                                console.error("Chart error:", e);
                                                document.querySelector("#reportsChart").innerHTML = 
                                                    '<div class="text-center p-4 text-danger">Error loading chart data</div>';
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                        </div><!-- End Reports -->

                        <!-- Recent Sales -->
                        <div class="col-12">
                            <div class="card recent-sales overflow-auto">
                                <div class="card-body">
                                    <h5 class="card-title">Recent Paid Orders</h5>
                                    <?php if ($recent_orders && mysqli_num_rows($recent_orders) > 0): ?>
                                    <table class="table table-borderless datatable">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>Amount</th>
                                                <th>Method</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($order['order_number'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($order['customer_name'] ?? 'Guest') ?></td>
                                                <td>$<?= isset($order['total_price']) ? number_format($order['total_price'], 2) : '0.00' ?></td>
                                                <td><?= isset($order['payment_method']) ? ucfirst($order['payment_method']) : 'N/A' ?></td>
                                                <td><?= isset($order['created_at']) ? date('M j, Y', strtotime($order['created_at'])) : 'N/A' ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <div class="alert alert-info">No recent orders found</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Top Selling -->
                        <div class="col-12">
                            <div class="card top-selling overflow-auto">
                                <div class="card-body pb-0">
                                    <h5 class="card-title">Top Selling Products</h5>
                                    <?php if ($top_products && mysqli_num_rows($top_products) > 0): ?>
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Sold</th>
                                                <th>Revenue</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($product = mysqli_fetch_assoc($top_products)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($product['name'] ?? 'Unknown Product') ?></td>
                                                <td>$<?= isset($product['price']) ? number_format($product['price'], 2) : '0.00' ?></td>
                                                <td><?= isset($product['total_sold']) ? number_format($product['total_sold']) : '0' ?></td>
                                                <td>$<?= isset($product['total_revenue']) ? number_format($product['total_revenue'], 2) : '0.00' ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <div class="alert alert-info">No top selling products found</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right side columns -->
                <div class="col-lg-4">
                    <!-- Inventory Status -->
                    <div class="card">
                        <div class="card-body pb-0">
                            <h5 class="card-title">Inventory Status</h5>
                            <div id="inventoryChart" style="min-height: 300px;"></div>
                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    try {
                                        echarts.init(document.querySelector("#inventoryChart")).setOption({
                                            tooltip: { trigger: 'item' },
                                            legend: { top: '5%', left: 'center' },
                                            series: [{
                                                name: 'Inventory Status',
                                                type: 'pie',
                                                radius: ['40%', '70%'],
                                                avoidLabelOverlap: false,
                                                label: { show: false, position: 'center' },
                                                emphasis: {
                                                    label: { show: true, fontSize: '18', fontWeight: 'bold' }
                                                },
                                                labelLine: { show: false },
                                                data: <?= !empty($inventory_labels) ? json_encode(array_map(function($label, $data) {
                                                    return ['value' => $data, 'name' => $label];
                                                }, $inventory_labels, $inventory_data)) : '[]' ?>,
                                                color: ['#2eca6a', '#ff771d']
                                            }]
                                        });
                                    } catch (e) {
                                        console.error("Inventory chart error:", e);
                                        document.querySelector("#inventoryChart").innerHTML = 
                                            '<div class="text-center p-4 text-danger">Error loading inventory data</div>';
                                    }
                                });
                            </script>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Payments</h5>
                            <div class="activity">
                                <?php 
                                $activity_query = "SELECT 
                                    po.id, po.total_price, po.created_at, 
                                    u.name as customer_name
                                FROM paid_orders po
                                LEFT JOIN users u ON po.user_id = u.id
                                ORDER BY po.created_at DESC
                                LIMIT 5";
                                $activities = safe_query($connect, $activity_query);
                                
                                if ($activities && mysqli_num_rows($activities) > 0): 
                                    while ($activity = mysqli_fetch_assoc($activities)): 
                                ?>
                                <div class="activity-item d-flex">
                                    <div class="activite-label"><?= time_elapsed_string($activity['created_at'] ?? '') ?></div>
                                    <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
                                    <div class="activity-content">
                                        Payment of <strong>$<?= isset($activity['total_price']) ? number_format($activity['total_price'], 2) : '0.00' ?></strong> 
                                        by <?= htmlspecialchars($activity['customer_name'] ?? 'Customer') ?>
                                    </div>
                                </div>
                                <?php 
                                    endwhile;
                                else: ?>
                                <div class="text-muted">No recent payments found</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Sales Distribution -->
                    <div class="card">
                        <div class="card-body pb-0">
                            <h5 class="card-title">Sales Distribution</h5>
                            <div id="salesDistributionChart" style="min-height: 300px;"></div>
                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    try {
                                        echarts.init(document.querySelector("#salesDistributionChart")).setOption({
                                            legend: { data: ['Cash Payments'] },
                                            radar: {
                                                indicator: [
                                                    { name: 'Jan', max: 10000 },
                                                    { name: 'Feb', max: 10000 },
                                                    { name: 'Mar', max: 10000 },
                                                    { name: 'Apr', max: 10000 },
                                                    { name: 'May', max: 10000 },
                                                    { name: 'Jun', max: 10000 }
                                                ]
                                            },
                                            series: [{
                                                name: 'Monthly Sales',
                                                type: 'radar',
                                                data: [{
                                                    value: [4200, 3000, 7000, 3500, 5000, 8000],
                                                    name: 'Cash Payments'
                                                }]
                                            }]
                                        });
                                    } catch (e) {
                                        console.error("Sales distribution chart error:", e);
                                        document.querySelector("#salesDistributionChart").innerHTML = 
                                            '<div class="text-center p-4 text-danger">Error loading sales distribution</div>';
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php
    include_once './shared/footer.php';
    include_once './shared/script.php';
    
    // Close database connection if it exists
    if (isset($connect) && $connect) {
        mysqli_close($connect);
    }
    ?>
</body>
</html>