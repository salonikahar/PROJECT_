<?php

include('server/connection.php');


$productsPerPage = 44; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $productsPerPage;


$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='jordan' LIMIT ?, ?");
$stmt->bind_param("ii", $offset, $productsPerPage);
$stmt->execute();
$products = $stmt->get_result();


$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM products WHERE product_category='jordan'");
$totalStmt->execute();
$totalResult = $totalStmt->get_result();
$totalRow = $totalResult->fetch_assoc();
$totalProducts = $totalRow['total'];
$totalPages = ceil($totalProducts / $productsPerPage);

?>

<?php  include('header.php'); ?>

<!-- Shop -->
<section id="featured" class="my-5 py-5 mb-4" style="color: black; font-family: monospace;">
    <div class="container text-center mt-5 py-5">
        <h2 style="font-family: Roboto Slab;">get the best deals over the kicks you like</h2><br>
        <marquee><h3 style="color: #060270; font-family: 'Roboto Slab'">step up your sneaker game with limited edition jordans</h3></marquee>
    </div>
    <div class="row mx-auto container-fluid">
        <!-- Shoes -->
        <?php while ($row = $products->fetch_assoc()) { ?>
        <div class="product text-center col-lg-3 col-md-4 col-sm-12 mb-5">
            <img class="img-f mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" height="250" width="250">
            <h5 class="p-name mt-3"><?php echo $row['product_name']; ?></h5>
            <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
            <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn" style="background-color: gold;">purchase</button></a>
        </div>
        <?php } ?>
    </div>

    <!-- Pagination -->
    <div class="container text-center mt-5">
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>"><</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" <?php if ($i == $page) echo 'class="active"'; ?>>
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>">></a>
            <?php endif; ?>
        </div>
    </div>
</section>

  <?php  include('footer.php'); ?>