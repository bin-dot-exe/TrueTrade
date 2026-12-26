<?php

$categories = [
    [
        "name" => "Merch",
        "items" => [
            ["name" => "TrueTrade Hoodie", "price" => 450],
            ["name" => "TrueTrade Cap", "price" => 200],
        ],
    ],
    [
        "name" => "Electronics",
        "items" => [
            ["name" => "Wireless Headphones", "price" => 1200],
            ["name" => "Gaming Mouse", "price" => 600],
        ],
    ],
    [
        "name" => "Vapes",
        "items" => [
            ["name" => "Disposable Vape", "price" => 180],
            ["name" => "Refillable Vape Kit", "price" => 650],
        ],
    ],
    [
        "name" => "Books",
        "items" => [
            ["name" => "Learn HTML & CSS", "price" => 350],
            ["name" => "Introduction to Programming", "price" => 400],
        ],
    ],
];

function format_price(int $amount): string
{
    return "R" . number_format($amount, 0, ".", "");
}

function category_id(string $name): string
{
    return strtolower($name);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>TrueTrade Marketplace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <aside class="nav-panel">
        
        
		<nav>
             <a> <p style="color: Cyan;">Home</p></style></a>

			<br>

			<a href = "RegisterUser.php">Login/Register</a>
			
			
			<br>
			<br>
				
        </nav>
		
    </aside>

    <main id="top">
        <section class="intro">
            <h1>Welcome to TrueTrade</h1>
           
		   <nav>
		    <?php foreach ($categories as $category): ?>
                <a href="#<?= htmlspecialchars(category_id($category["name"])) ?>">
                    <?= htmlspecialchars($category["name"]) ?>
                </a>
            <?php endforeach; ?>
		   
		   </nav>
		   
        </section>

        <?php foreach ($categories as $category): ?>
            <section class="category" id="<?= htmlspecialchars(category_id($category["name"])) ?>">
                <h2><?= htmlspecialchars($category["name"]) ?></h2>
                <div class="listings">
                    <?php foreach ($category["items"] as $item): ?>
                        <article class="listing">
                            <h3><?= htmlspecialchars($item["name"]) ?></h3>
                            <p class="price">Price: <?= htmlspecialchars(format_price($item["price"])) ?></p>
                            <button type="button">Buy Now</button>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

    <footer>
        <p>&copy; 2026 TrueTrade Marketplace</p>
    </footer>

</body>
</html>
