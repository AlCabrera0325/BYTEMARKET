<?php
include "config.php";

// Fetch all categories
$cat_stmt = $pdo->prepare("SELECT * FROM category ORDER BY category_id");
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch 6 products per category
$products = [];
foreach($categories as $cat) {
    $stmt = $pdo->prepare("SELECT * FROM product WHERE category_id = :cat_id LIMIT 6");
    $stmt->execute(['cat_id' => $cat['category_id']]);
    $products[$cat['category_id']] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ByteMarket</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>ByteMarket</h1>
</header>

<!-- Tabs -->
<div class="tabs">
<?php foreach($categories as $index => $cat): ?>
    <button class="tab-button <?php echo $index===0?'active':'';?>" data-tab="tab-<?php echo $cat['category_id']; ?>">
        <?php echo htmlspecialchars($cat['name']); ?>
    </button>
<?php endforeach; ?>
</div>

<!-- Tab content -->
<?php foreach($categories as $index => $cat): ?>
<div id="tab-<?php echo $cat['category_id'];?>" class="tab-content <?php echo $index===0?'active':'';?>">
    <div class="grid">
        <?php foreach($products[$cat['category_id']] as $prod): ?>
            <div class="product-card">
                <a href="product.php?id=<?php echo $prod['product_id']; ?>">
                    <img src="images/<?php echo $prod['image'];?>" alt="<?php echo htmlspecialchars($prod['name']);?>">
                    <h3><?php echo htmlspecialchars($prod['name']);?></h3>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

<script>
// Tabs
const tabButtons = document.querySelectorAll(".tab-button");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach(btn=>{
    btn.addEventListener("click",()=>{
        tabButtons.forEach(b=>b.classList.remove("active"));
        tabContents.forEach(c=>c.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById(btn.dataset.tab).classList.add("active");
    });
});
</script>
</body>
</html>