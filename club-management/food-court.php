<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';
require_member();

// Database connection (assuming it's already in env.php or similar)
$query = "SELECT * FROM restaurants";
$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Food Court</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Arial', sans-serif;
    }

    body {
      background-color: #fff;
      color: #111;
    }

    header {
      background-color: #111;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .hero {
      background: linear-gradient(rgba(255, 196, 0, 0.9), rgba(255, 196, 0, 0.9)),
                  url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover no-repeat;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: White;
      font-size: 48px;
      font-weight: bold;
      text-transform: uppercase;
    }

    .content {
      padding: 40px 80px;
    }

    .section-title {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 20px;
      border-left: 5px solid gold;
      padding-left: 10px;
      color: #222;
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr); /* 3 columns */
      gap: 30px;
    }
 
    .menu-item {
      background-color: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s ease;
      text-decoration: none;
      color: inherit;
    }

    .menu-item:hover {
      transform: scale(1.05);
    }

    .menu-item img {
      width: 100%;
      height: 180px;
      object-fit: contain;
      background-color: #f9f9f9;
    }

    .menu-info {
      padding: 15px;
    }

    .menu-info h3 {
      font-size: 20px;
      margin-bottom: 10px;
    }

    .menu-info p {
      font-size: 14px;
      color: #555;
    }

    footer {
      background-color: #111;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <div class="hero">
    Food Court
  </div>

  <div class="content">
    <div class="section-title">Restaurants</div>
    
    <div class="menu-grid">
      <?php while ($restaurant = mysqli_fetch_assoc($result)): ?>
        <a href="menu.php?restaurant_id=<?= $restaurant['id'] ?>" class="menu-item">
          <?php if (!empty($restaurant['image'])): ?>
            <img src="<?= base_url('admin/app/restaurant/restaurants/uploads/' . $restaurant['image']) ?>" alt="<?= htmlspecialchars($restaurant['name']) ?>">
          <?php else: ?>
            <img src="<?= base_url('images/default-restaurant.jpg') ?>" alt="Default restaurant image">
          <?php endif; ?>
          <div class="menu-info">
            <h3><?= htmlspecialchars($restaurant['name']) ?></h3>
            <p><?= htmlspecialchars($restaurant['location']) ?></p>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </div>

</body>
</html>
  
<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>