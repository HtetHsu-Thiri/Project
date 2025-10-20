<?php
// Simple PHP Routing: Get page from URL, default to 'home'
$page = $_GET['page'] ?? 'home'; 
$message = '';
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $message = '<p class="success-message">🎉 Message sent successfully! (Note: Real email sending needs server config)</p>';
}

$title = "Normal Clothes Co.";
$content = "";

// PHP to set content for each page
switch ($page) {
    case 'shop':
        $title = "Shop | The True Wardrobe";
        $content = '<h1>Our Latest Collection</h1>';
        $content .= '<div class="gallery-grid">';
        
        // ROW 1: Two Photos (Flexible)
        $content .= '<div class="gallery-item two-col"><img src="images/T-shirt.jpg" alt="T-Shirt"><p>Freestyle T-Shirt</p></div>';
        $content .= '<div class="gallery-item two-col"><img src="images/Jean.jpg" alt="Jeans"><p>Cargo Jeans</p></div>';
        
        // ROW 2: Three Photos (Flexible)
        $content .= '<div class="gallery-item three-col"><img src="images/Hoodie.webp" alt="Hoodie"><p>Comfort Hoodie</p></div>';
        $content .= '<div class="gallery-item three-col"><img src="images/Jogger.jpg" alt="Joggers"><p>Soft Joggers</p></div>';
        $content .= '<div class="gallery-item three-col"><img src="images/sneaker.jpg" alt="Sneakers"><p>Essential Sneakers</p></div>';

        // More items for the required 2+ rows
        $content .= '<div class="gallery-item three-col"><img src="images/socks.jpg" alt="Socks"><p>Stripe Socks</p></div>';
        $content .= '<div class="gallery-item two-col"><img src="images/cap.jpg" alt="Cap"><p>Basic Cap</p></div>';
        $content .= '</div>';
        break;

    case 'contact':
        $title = "Contact | The True Wardrobe";
        $content = '<h1>Contact Us</h1>' . $message;
        
        // Form: action points to the email script
        $content .= '<form class="contact-form" action="send_email.php" method="POST">';
        $content .= '<label for="name">Name:</label><input type="text" id="name" name="name" required>';
        $content .= '<label for="email">Email:</label><input type="email" id="email" name="email" required>';
        $content .= '<label for="message">Message:</label><textarea id="message" name="message" required></textarea>';
        $content .= '<button type="submit">Send Message</button>';
        $content .= '</form>';
        break;

    case 'home':
    default:
        $title = "Home | The True Wardrobe";
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="?page=home" class="logo">The True Wardrobe</a>
            <div class="nav-links">
                <a href="?page=home">Home</a>
                <a href="?page=shop">Shop</a>
                <a href="?page=contact">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="main-content-container">
        <h1>Welcome to The True Wardrobe</h1>
        <p>Essential Wear, Made Better</p>
        <a href="?page=shop" class="button">Shop Now!</a>
    </div>
        <?php echo $content; ?> 
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Normal Clothes Co.</p>
        <div class="social-links">
            <a href="https://mkfashionshop.com/" target="_blank">Facebook</a> | 
            <a href="https://www.instagram.com/mkfashionmyanmar/" target="_blank">Instagram</a> | 
            <a href="https://www.threads.co.nz/?shpxid=51b1beba-1fa6-4e78-b259-7dc46c3ba114" target="_blank">Threads/X</a>
        </div>
    </footer>
    
    <script src="script.js"></script>
</body>
</html>
