<?php
// index.php — Pastimes Home Page
// Samsung-style: full-bleed hero, nav ON TOP, text bottom-left, 2 pill buttons
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastimes. — Pre-Owned. Branded. Better.</title>
    <link rel="stylesheet" href="css/style.css">

    <!-- ============================================================
         HERO SLIDESHOW STYLES
         Add these alongside your existing style.css rules.
         If you prefer, move the contents of this <style> block
         into your  css/style.css  file instead.
         ============================================================ -->
    <style>
        /* ── Hero wrapper (keeps nav floating on top) ── */
        .hero {
            position: relative;
            width: 100%;
            height: 100vh;          /* full viewport height */
            overflow: hidden;
            background: #000;
        }

        /* ── Each slide (image OR video) ── */
        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.2s ease;
            pointer-events: none;
            z-index: 0;
        }
        .hero-slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 1;
        }

        /* ── Video fills the slide ── */
        .hero-slide video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ── Fallback image fills the slide ── */
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ── Dark gradient overlay so text stays readable ── */
        .hero-slide::after {
            content: '';
            position: absolute;
            inset: 0;
            /* Same style as your original hero: dark on left, lighter on right */
            background: linear-gradient(
                to right,
                rgba(0,0,0,0.65) 0%,
                rgba(0,0,0,0.30) 55%,
                rgba(0,0,0,0.05) 100%
            );
            z-index: 2;
        }

        /* ── Your existing hero-content sits above everything ── */
        .hero-content {
            position: absolute;
            bottom: 12%;
            left: 7%;
            z-index: 10;            /* above slides + overlay */
            max-width: 560px;
        }

        /* ── Slideshow dot-navigation ── */
        .hero-dots {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        .hero-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.40);
            border: none;
            cursor: pointer;
            padding: 0;
            transition: background 0.3s, transform 0.3s;
        }
        .hero-dot.active {
            background: #fff;
            transform: scale(1.35);
        }

        /* ── Prev / Next arrows ── */
        .hero-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.30);
            color: #fff;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            backdrop-filter: blur(4px);
        }
        .hero-arrow:hover { background: rgba(255,255,255,0.25); }
        .hero-arrow.prev  { left: 20px; }
        .hero-arrow.next  { right: 20px; }

        /* ── Thin progress bar along the bottom ── */
        .hero-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: rgba(255,255,255,0.85);
            z-index: 10;
            transition: width 0.12s linear;
        }

        /* ── Mute / unmute button (only shows on video slides) ── */
        .hero-mute {
            position: absolute;
            bottom: 60px;
            right: 24px;
            z-index: 10;
            background: rgba(0,0,0,0.40);
            border: 1px solid rgba(255,255,255,0.25);
            color: rgba(255,255,255,0.85);
            font-size: 12px;
            padding: 6px 14px;
            border-radius: 3px;
            cursor: pointer;
            letter-spacing: 0.05em;
            backdrop-filter: blur(4px);
            transition: opacity 0.3s;
        }
        .hero-mute.hidden { opacity: 0; pointer-events: none; }

        /* ── Slide counter ── */
        .hero-counter {
            position: absolute;
            top: 100px;             /* below the nav bar */
            right: 28px;
            z-index: 10;
            font-size: 12px;
            color: rgba(255,255,255,0.60);
            letter-spacing: 0.12em;
        }
    </style>
</head>
<body>

<!-- ============================================================
     NAVIGATION
     Uses position:absolute so it sits ON TOP of the hero image
     (exactly like the Samsung website)
     After scrolling past the hero, JS adds class "fixed"
     ============================================================ -->
<nav class="site-nav" id="mainNav">

    <!-- LEFT: Brand logo -->
    <a href="index.php" class="nav-logo">Pastimes.</a>

    <!-- CENTRE: Page links -->
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Browse</a></li>
        <li><a href="shop.php?cat=tops">Tops</a></li>
        <li><a href="shop.php?cat=jeans">Jeans</a></li>
        <li><a href="shop.php?cat=dresses">Dresses</a></li>
        <li><a href="shop.php?cat=shoes">Shoes</a></li>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="admin.php">Admin</a></li>
        <?php endif; ?>
    </ul>

    <!-- RIGHT: Icons (you can replace SVGs with your own icon images) -->
    <div class="nav-icons">

        <!-- Search icon -->
        <button class="icon-btn" title="Search">
            <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"/>
                <line x1="16.5" y1="16.5" x2="22" y2="22"/>
            </svg>
        </button>

        <!-- Cart icon -->
        <button class="icon-btn" title="Cart" onclick="window.location='cart.php'">
            <svg viewBox="0 0 24 24">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 01-8 0"/>
            </svg>
        </button>

        <!-- Account icon -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <button class="icon-btn" title="My Account" onclick="window.location='user.php'">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </button>
        <?php else: ?>
            <button class="icon-btn" title="Login" onclick="window.location='login.php'">
                <svg viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </button>
        <?php endif; ?>

    </div>
</nav>

<!-- ============================================================
     HERO BANNER — Video Slideshow
     ─────────────────────────────────────────────────────────────
     HOW TO USE YOUR OWN VIDEOS / IMAGES:
     ─────────────────────────────────────────────────────────────
     • Each <div class="hero-slide"> is one slide.
     • For a VIDEO slide  → put a <video> tag inside.
     • For an IMAGE slide → put an <img> tag inside.
     • To ADD a slide     → copy any slide block, change the src,
                            and add one more <button class="hero-dot">
                            in the dots bar below.
     • To REMOVE a slide  → delete the block + its matching dot.

     RECOMMENDED video specs: MP4 (H.264), 1920×1080, ≤ 15 MB.
     RECOMMENDED image specs: JPG/WebP, 1920×1080 or wider.
     ============================================================ -->
<section class="hero" id="heroSection">

    <!-- ── SLIDE 1 — VIDEO ─────────────────────────────────── -->
    <!--
        Replace  videos/hero1.mp4  with your own video file path.
        Keep autoplay muted loop playsinline for silent autoplay.
    -->
    <div class="hero-slide active" data-type="video">
        <video autoplay muted loop playsinline preload="auto">
            <source src="videos/hero1.mp4" type="video/mp4">
        </video>
    </div>

    <!-- ── SLIDE 2 — VIDEO ─────────────────────────────────── -->
    <!--
        Replace  videos/hero2.mp4  with your second video.
        If you only have one video, delete this entire block.
    -->
    <div class="hero-slide" data-type="video">
        <video muted loop playsinline preload="none">
            <source src="videos/hero2.mp4" type="video/mp4">
        </video>
    </div>

    <!-- ── SLIDE 3 — IMAGE (fallback / third slide) ──────── -->
    <!--
        Replace  images/hero3.jpg  with your image file.
        Delete this block if you only want video slides.
    -->
    <div class="hero-slide" data-type="image">
        <img src="images/hero3.jpg" alt="Pastimes collection">
    </div>

    <!-- ── Text block — bottom-left, exactly like Samsung ── -->
    <div class="hero-content">

        <p class="hero-eyebrow">New Season &middot; 2026 Collection</p>

        <h1 class="hero-title">
            Pre-Owned.<br>
            Branded.<br>
            Better.
        </h1>

        <p class="hero-sub">
            South Africa's curated marketplace<br>
            for second-hand branded clothing.
        </p>

        <!-- Two Samsung-style pill buttons -->
        <div class="hero-buttons">
            <a href="shop.php" class="btn-ghost">Browse now</a>
            <a href="register.php" class="btn-solid">Sell with us</a>
        </div>

    </div>

    <!-- ── Prev / Next arrows ── -->
    <button class="hero-arrow prev" id="heroPrev" aria-label="Previous slide">&#8592;</button>
    <button class="hero-arrow next" id="heroNext" aria-label="Next slide">&#8594;</button>

    <!-- ── Dot navigation ── -->
    <div class="hero-dots" id="heroDots">
        <button class="hero-dot active" data-index="0" aria-label="Slide 1"></button>
        <button class="hero-dot"        data-index="1" aria-label="Slide 2"></button>
        <button class="hero-dot"        data-index="2" aria-label="Slide 3"></button>
    </div>

    <!-- ── Slide counter (top-right) ── -->
    <div class="hero-counter" id="heroCounter">01 / 03</div>

    <!-- ── Mute button (shows only on video slides) ── -->
    <button class="hero-mute" id="heroMute">&#128263; Mute</button>

    <!-- ── Progress bar ── -->
    <div class="hero-progress" id="heroProgress"></div>

    <!-- Animated scroll hint (keep from original) -->
    <div class="scroll-hint">
        <div class="scroll-line"></div>
    </div>

</section>

<!-- ============================================================
     CATEGORY STRIP — just below the hero
     ============================================================ -->
<div class="cat-strip">
    <button class="cat-tab active" onclick="filterCat('all', this)">All</button>
    <button class="cat-tab" onclick="filterCat('tops', this)">Tops</button>
    <button class="cat-tab" onclick="filterCat('jeans', this)">Jeans</button>
    <button class="cat-tab" onclick="filterCat('dresses', this)">Dresses</button>
    <button class="cat-tab" onclick="filterCat('shoes', this)">Shoes</button>
    <button class="cat-tab" onclick="filterCat('bags', this)">Bags</button>
</div>

<!-- ============================================================
     FEATURED PRODUCTS SECTION
     Reads from tblClothes (associative array)
     ============================================================ -->
<section class="section">
    <div class="section-header">
        <h2 class="section-title">Featured Products</h2>
        <a href="shop.php" class="section-see-all">View all &rarr;</a>
    </div>

    <div class="product-grid" id="productGrid">

    <?php
    // Connect to database and read clothing items
    include 'includes/DBConn.php';
    $result = $conn->query("SELECT * FROM tblClothes WHERE is_sold = 0 LIMIT 8");

    if ($result && $result->num_rows > 0):
        // Loop through associative array rows
        while ($row = $result->fetch_assoc()):
            $cat = strtolower(htmlspecialchars($row['category']));
    ?>

        <!-- Product card -->
        <div class="product-card" data-cat="<?= $cat ?>">
            <div class="card-img">
                <img
                    src="images/<?= htmlspecialchars($row['photo_path']) ?>"
                    alt="<?= htmlspecialchars($row['item_name']) ?>"
                    onerror="this.style.display='none'">
            </div>
            <div class="card-body">
                <div class="card-brand"><?= htmlspecialchars($row['brand']) ?></div>
                <div class="card-name"><?= htmlspecialchars($row['item_name']) ?></div>
                <div class="card-meta">
                    <?= htmlspecialchars($row['size']) ?> &middot;
                    <?= htmlspecialchars($row['condition_desc']) ?>
                </div>
                <div class="card-price">R <?= number_format($row['price'], 2) ?></div>
            </div>
            <div class="card-footer">
                <!-- AddToCart Picture button — shows SellPrice popup -->
                <button class="btn-cart"
                    onclick="showPopup(
                        <?= $row['price'] ?>,
                        '<?= addslashes(htmlspecialchars($row['item_name'])) ?>'
                    )">
                    <!-- Cart icon (picture on the button) -->
                    <svg viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    Add to Cart
                </button>
            </div>
        </div>

    <?php
        endwhile;
    else:
        // Placeholder cards so the page always looks good before DB is populated
        // ── PLACEHOLDER PRODUCTS ─────────────────────────────────────
        // Column order: name, brand, size, condition, price, category, photo
        //
        // PHOTO FILENAMES — save each image to:
        //   C:\xampp\htdocs\pastimes\images\
        //
        //  item1.jpg  →  Nike Tech Hoodie        (search: "Nike Tech Fleece Hoodie")
        //  item2.jpg  →  Levi's 501 Jeans        (search: "Levis 501 jeans")
        //  item3.jpg  →  Zara Floral Dress        (search: "Zara floral dress")
        //  item4.jpg  →  Adidas Superstar         (search: "Adidas Superstar white sneakers")
        //  item5.jpg  →  Guess Tote Bag           (search: "Guess tote bag")
        //  item6.jpg  →  Woolworths Blazer        (search: "Woolworths blazer women")
        //  item7.jpg  →  H&M Mom Jeans            (search: "H&M mom jeans")
        //  item8.jpg  →  Steve Madden Boots       (search: "Steve Madden ankle boots")
        // ─────────────────────────────────────────────────────────────
        $samples = [
            ['Nike Tech Hoodie',   'Nike',         'M',  'Like New',  '850.00',  'tops',    'item1.jpg'],
            ["Levi's 501 Jeans",   "Levi's",       '32', 'Very Good', '490.00',  'jeans',   'item2.jpg'],
            ['Zara Floral Dress',  'Zara',         'S',  'Like New',  '320.00',  'dresses', 'item3.jpg'],
            ['Adidas Superstar',   'Adidas',       '9',  'Good',      '650.00',  'shoes',   'item4.jpg'],
            ['Guess Tote Bag',     'Guess',        'OS', 'Good',      '890.00',  'bags',    'item5.jpg'],
            ['Woolworths Blazer',  'Woolworths',   'L',  'Like New',  '560.00',  'tops',    'item6.jpg'],
            ['H&M Mom Jeans',      'H&M',          '30', 'Good',      '280.00',  'jeans',   'item7.jpg'],
            ['Steve Madden Boots', 'Steve Madden', '7',  'Very Good', '720.00',  'shoes',   'item8.jpg'],
        ];
        foreach ($samples as $i => $s):
    ?>
        <div class="product-card" data-cat="<?= $s[5] ?>">
            <div class="card-img">
                <img
                    src="images/<?= $s[6] ?>"
                    alt="<?= htmlspecialchars($s[0]) ?>"
                    onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="card-body">
                <div class="card-brand"><?= $s[1] ?></div>
                <div class="card-name"><?= $s[0] ?></div>
                <div class="card-meta"><?= $s[2] ?> &middot; <?= $s[3] ?></div>
                <div class="card-price">R <?= $s[4] ?></div>
            </div>
            <div class="card-footer">
                <button class="btn-cart"
                    onclick="showPopup(<?= str_replace(',','',$s[4]) ?>, '<?= addslashes($s[0]) ?>')">
                    <svg viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    Add to Cart
                </button>
            </div>
        </div>
    <?php
        endforeach;
    endif;
    ?>

    </div><!-- end product-grid -->
</section>

<!-- ============================================================
     SELL PRICE POPUP
     ============================================================ -->
<div class="popup-overlay" id="popup">
    <div class="popup-box">
        <p class="popup-label">Item</p>
        <p class="popup-item-name" id="popupName">—</p>
        <p class="popup-price-label">Sell Price</p>
        <p class="popup-price" id="popupPrice">R 0.00</p>
        <button class="popup-close" onclick="closePopup()">
            Back to Shop &larr;
        </button>
    </div>
</div>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="site-footer">
    <span class="footer-logo">Pastimes.</span>
    <span>&copy; 2026 Pastimes. Pre-Owned. Branded. Better.</span>
</footer>

<!-- ============================================================
     JAVASCRIPT
     ============================================================ -->
<script>
// ─────────────────────────────────────────────────────────────
// HERO SLIDESHOW
// ─────────────────────────────────────────────────────────────
(function () {
    var slides      = Array.from(document.querySelectorAll('.hero-slide'));
    var dots        = Array.from(document.querySelectorAll('.hero-dot'));
    var counter     = document.getElementById('heroCounter');
    var progressBar = document.getElementById('heroProgress');
    var muteBtn     = document.getElementById('heroMute');

    var current     = 0;
    var total       = slides.length;
    var autoTimer   = null;
    var progTimer   = null;
    var progPct     = 0;
    var isMuted     = true;   // videos start muted (required for autoplay)
    var DURATION    = 8000;   // ms per slide

    // Pad numbers to two digits: 1 → "01"
    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    // Stop / start the video in a given slide
    function playVideo(slide) {
        var v = slide.querySelector('video');
        if (v) { v.muted = isMuted; v.play().catch(function(){}); }
    }
    function pauseVideo(slide) {
        var v = slide.querySelector('video');
        if (v) v.pause();
    }

    // Show whether the mute button is relevant
    function updateMuteVisibility() {
        var isVideo = slides[current].dataset.type === 'video';
        muteBtn.classList.toggle('hidden', !isVideo);
    }

    // Move to slide n
    function goTo(n) {
        pauseVideo(slides[current]);
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');

        current = ((n % total) + total) % total;

        slides[current].classList.add('active');
        dots[current].classList.add('active');
        counter.textContent = pad(current + 1) + ' / ' + pad(total);
        updateMuteVisibility();
        playVideo(slides[current]);

        resetProgress();
    }

    // Progress bar animation
    function resetProgress() {
        clearInterval(progTimer);
        progPct = 0;
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';

        // Tiny delay so the CSS transition reset takes effect
        setTimeout(function () {
            progressBar.style.transition = 'width 0.12s linear';
            var step = 100 / (DURATION / 100);
            progTimer = setInterval(function () {
                progPct = Math.min(progPct + step, 100);
                progressBar.style.width = progPct + '%';
            }, 100);
        }, 30);
    }

    // Auto-advance
    function startAuto() {
        clearInterval(autoTimer);
        autoTimer = setInterval(function () { goTo(current + 1); }, DURATION);
    }
    function restartAuto() { startAuto(); }

    // Arrow buttons
    document.getElementById('heroPrev').addEventListener('click', function () {
        goTo(current - 1);
        restartAuto();
    });
    document.getElementById('heroNext').addEventListener('click', function () {
        goTo(current + 1);
        restartAuto();
    });

    // Dot buttons
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(dot.dataset.index, 10));
            restartAuto();
        });
    });

    // Mute / unmute
    muteBtn.addEventListener('click', function () {
        isMuted = !isMuted;
        var v = slides[current].querySelector('video');
        if (v) v.muted = isMuted;
        muteBtn.textContent = isMuted ? '\uD83D\uDD07 Unmute' : '\uD83D\uDD0A Mute';
    });

    // Pause slideshow when tab is hidden, resume when visible
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            clearInterval(autoTimer);
            clearInterval(progTimer);
            pauseVideo(slides[current]);
        } else {
            playVideo(slides[current]);
            resetProgress();
            startAuto();
        }
    });

    // Kick everything off
    updateMuteVisibility();
    playVideo(slides[current]);   // slide 0 is already active
    resetProgress();
    startAuto();
})();


// ─────────────────────────────────────────────────────────────
// POPUP: show sell price when Add to Cart is clicked
// ─────────────────────────────────────────────────────────────
function showPopup(price, name) {
    document.getElementById('popupName').textContent = name;
    document.getElementById('popupPrice').textContent =
        'R ' + parseFloat(price).toFixed(2);
    document.getElementById('popup').classList.add('show');
}
function closePopup() {
    document.getElementById('popup').classList.remove('show');
}
document.getElementById('popup').addEventListener('click', function (e) {
    if (e.target === this) closePopup();
});


// ─────────────────────────────────────────────────────────────
// CATEGORY FILTER
// ─────────────────────────────────────────────────────────────
function filterCat(cat, btn) {
    document.querySelectorAll('.cat-tab').forEach(function (t) {
        t.classList.remove('active');
    });
    btn.classList.add('active');

    document.querySelectorAll('.product-card').forEach(function (card) {
        card.style.display =
            (cat === 'all' || card.dataset.cat === cat) ? '' : 'none';
    });
}


// ─────────────────────────────────────────────────────────────
// NAV: becomes sticky after scrolling past hero
// ─────────────────────────────────────────────────────────────
var nav  = document.getElementById('mainNav');
var hero = document.getElementById('heroSection');
window.addEventListener('scroll', function () {
    if (window.scrollY > hero.offsetHeight - 80) {
        nav.classList.add('fixed');
    } else {
        nav.classList.remove('fixed');
    }
});
</script>

</body>
</html>