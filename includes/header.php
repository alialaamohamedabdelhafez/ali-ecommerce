<?php include_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PremiumShop | Master Tech Collective</title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="animate-fade">
    <!-- Flash Sale Countdown -->
    <div class="timer-banner" id="flash-sale-banner" style="display:none;">
        <i class="fa-solid fa-bolt"></i> LIMITED DROP: <span id="offer-text">Special Collection</span> ended in 
        <span class="timer-countdown" id="timer-display">00:00:00</span>
    </div>
    <!-- Full Page Loader -->
    <div id="loader">
        <div class="spinner"></div>
    </div>
    <script>
        (function(){
            const h = () => {
                const l = document.getElementById('loader');
                if(l){
                    l.style.opacity='0';
                    l.style.pointerEvents='none';
                    setTimeout(()=> { l.style.display='none'; l.style.visibility='hidden'; }, 500);
                }
            };
            if(document.readyState==='complete'||document.readyState==='interactive'){h();}
            else{window.addEventListener('load',h);document.addEventListener('DOMContentLoaded',h);setTimeout(h,2000);}
        })();
    </script>

    <!-- Sticky Header -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">PremiumShop</a>
            
            <!-- Smart Search -->
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" id="smart-search" class="search-input" placeholder="Search curated drops...">
                <div id="search-results" class="search-results"></div>
            </div>

            <nav class="navbar navbar-expand-lg p-0">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-content" aria-controls="nav-content" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars" style="color:var(--text-main);"></i>
                </button>
                
                <div class="collapse navbar-collapse" id="nav-content">
                    <ul class="navbar-nav nav-links ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="products.php">Shop</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>
            </nav>

            <div class="header-actions">
                <button id="theme-toggle" class="icon-btn" title="Toggle Theme">
                    <i class="fa-solid fa-moon"></i>
                </button>
                
                <a href="products.php?wishlist=1" class="icon-btn" title="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                    <span class="badge"><?php echo count($_SESSION['wishlist']); ?></span>
                </a>

                <a href="cart.php" class="icon-btn" title="Shopping Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="badge" id="cart-badge-count"><?php echo array_sum($_SESSION['cart']); ?></span>
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="icon-btn" title="Sign Out (<?php echo $_SESSION['user_info']['name']; ?>)">
                        <i class="fa-solid fa-user-check"></i>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="icon-btn" title="User Account">
                        <i class="fa-regular fa-user"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Toast Container -->
    <div id="toast-container"></div>
    
    <main>
    
    <!-- Product Data & Cart Sync for JS -->
    <script>
        window.allProducts = <?php echo json_encode(get_products()); ?>;
        
        (function() {
            const currentCart = <?php echo json_encode($_SESSION['cart'] ?? []); ?>;
            if (Object.keys(currentCart).length > 0) {
                localStorage.setItem('cart_backup', JSON.stringify(currentCart));
            } else {
                const backup = JSON.parse(localStorage.getItem('cart_backup') || '{}');
                if (Object.keys(backup).length > 0 && !sessionStorage.getItem('cart_restored')) {
                    const formData = new FormData();
                    formData.append('restore_cart', '1');
                    formData.append('cart_data', JSON.stringify(backup));
                    fetch('cart_action.php', { method: 'POST', body: formData })
                    .then(() => {
                        sessionStorage.setItem('cart_restored', '1');
                        location.reload();
                    });
                }
            }
        })();

        // Ratings System (Early availability for product cards)
        window.renderStars = (pid) => {
            const rating = localStorage.getItem(`rating_${pid}`) || 0;
            let html = '';
            for (let i = 1; i <= 5; i++) {
                html += `<i class="${i <= rating ? 'fa-solid' : 'fa-regular'} fa-star" onclick="setRating(${pid}, ${i})"></i>`;
            }
            return html;
        };

        window.setRating = (pid, val) => {
            localStorage.setItem(`rating_${pid}`, val);
            if (window.showToast) window.showToast('Rating saved!', 'fa-star');
            
            // Re-render stars if in view
            document.querySelectorAll(`.rating[data-pid="${pid}"]`).forEach(r => r.innerHTML = renderStars(pid));
            const modalBody = document.getElementById('modal-body');
            if (modalBody && modalBody.innerHTML.includes(`setRating(${pid}`)) {
                const modalRating = modalBody.querySelector('.rating');
                if (modalRating) modalRating.innerHTML = renderStars(pid);
            }
        };
    </script>
