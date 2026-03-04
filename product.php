<?php
include "config.php";

if(!isset($_GET['id'])) {
    die("Product not found");
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM product p 
                       JOIN category c ON p.category_id = c.category_id
                       WHERE p.product_id = :id");
$stmt->execute(['id'=>$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    die("Product not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($product['name']); ?> | ByteMarket</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
<h1>ByteMarket</h1>
</header>

<div class="product-detail">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <img src="images/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
    <p><strong>Price:</strong> $<?php echo number_format($product['price'],2); ?></p>
    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
    <a href="index.php">← Back to Products</a>
</div>
</body>
</html>