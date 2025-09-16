<?php

$connection = new mysqli("localhost", "root", "", "tender");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}


function displayFranchises($connection, $category) {
    $category = $connection->real_escape_string(trim($category));
    $query = "SELECT * FROM franchises WHERE status='Approved' AND category='$category'";
    $result = $connection->query($query);

    if (!$result) {
        echo "<p style='color:red;'>Query Error for category '$category': " . $connection->error . "</p>";
        return;
    }

    if ($result->num_rows === 0) {
        echo "<p style='color:gray;'>No approved franchises found for <strong>$category</strong>.</p>";
        return;
    }

    while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>
                <h3>" . htmlspecialchars($row['business_name']) . "</h3>
                <p>Starting from " . htmlspecialchars($row['investment_required']) . "</p>
                <a href='" . htmlspecialchars($row['google_review_link']) . "'><button>View More</button></a>
                <a href='final_pdf.pdf' download class='btn btn-warning'><button style='background-color:orange;'>Apply Now</button></a>
              </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Franchise Opportunities</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }

    nav {
      background-color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 32px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    nav h2 {
      margin: 0;
      font-size: 24px;
    }

    .search-bar input {
      padding: 10px 16px;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .search-bar button {
      padding: 10px 16px;
      background-color: #007bff;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      margin-left: 8px;
      cursor: pointer;
    }

    .hero {
      background-color: #007bff;
      color: white;
      text-align: center;
      padding: 60px 20px;
    }

    .hero h1 {
      font-size: 42px;
      margin-bottom: 12px;
    }

    .hero p {
      font-size: 20px;
      margin: 0;
    }

    .section {
      padding: 60px 40px;
    }

    .section h2 {
      margin-bottom: 40px;
      font-size: 30px;
      text-align: center;
    }

    .card-row {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      gap: 40px;
      padding-bottom: 20px;
    }

    .card {
      background-color: white;
      border-radius: 14px;
      padding: 30px;
      width: 340px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
      flex: 0 0 auto;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-6px);
    }

    .card h3 {
      font-size: 22px;
      margin-top: 0;
    }

    .card p {
      margin: 10px 0;
      font-size: 17px;
    }

    .card a button {
      margin-top: 14px;
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px 18px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .card-row::-webkit-scrollbar {
      display: none;
    }

    .card-row {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
</head>
<body>

  <nav>
    <h2>Franchise Opportunities</h2>
    <div class="search-bar">
      <input type="text" placeholder="Search">
      <button>Search</button>
    </div>
  </nav>

  <div class="hero">
    <h1>Find Your Perfect Franchise</h1>
    <p>Discover opportunities in every industry.</p>
  </div>

  
  <div class="section">
    <h2>Featured Franchises of Food and Beverage</h2>
    <div class="card-row">
      <?php displayFranchises($connection, 'Food and Beverage'); ?>
    </div>
  </div>

  
  <div class="section">
    <h2>Featured Franchises of Retail</h2>
    <div class="card-row">
      <?php displayFranchises($connection, 'Retail'); ?>
    </div>
  </div>


  <div class="section">
    <h2>Featured Franchises of Personal Care</h2>
    <div class="card-row">
      <?php displayFranchises($connection, 'Personal Care'); ?>
    </div>
  </div>

  
  <div class="section">
    <h2>Featured Franchises of Medical</h2>
    <div class="card-row">
      <?php displayFranchises($connection, 'Medical'); ?>
    </div>
  </div>

</body>
</html>