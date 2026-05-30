<?php
include 'include/header.php';
include 'connection.php';

// Fetch all dish types
$dtResult  = mysqli_query($conn, "SELECT * FROM dish_types ORDER BY id ASC");
$dishTypes = [];
while ($dt = mysqli_fetch_assoc($dtResult)) $dishTypes[] = $dt;

// Active dish type filter
$activeDT = isset($_GET['dish_type']) ? (int)$_GET['dish_type'] : 0;

// Static categories used in hotels
$staticCategories = [
    'Starters', 'Main Course', 'Breads', 'Rice & Biryani',
    'Desserts', 'Beverages', 'Soups', 'Salads'
];

// Build WHERE clause
$dtWhere = $activeDT ? "AND m.dish_type_id = $activeDT" : "";

// Fetch items grouped by category (max 4 per category for preview)
$menuData = [];
foreach ($staticCategories as $cat) {
    $catEsc = mysqli_real_escape_string($conn, $cat);
    $q = mysqli_query($conn,
        "SELECT m.*, d.name AS dish_type_name
         FROM menu_items m
         JOIN dish_types d ON m.dish_type_id = d.id
         WHERE m.category = '$catEsc' $dtWhere
         ORDER BY m.id ASC LIMIT 4"
    );
    $rows = [];
    while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;

    // Count total for this category + filter
    $countQ = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as total FROM menu_items m
         WHERE m.category = '$catEsc' $dtWhere"
    ));
    $total = $countQ['total'];

    if ($total > 0) {
        $menuData[$cat] = ['items' => $rows, 'total' => $total];
    }
}
?>

<style>
/* ── Page hero ── */
.menu-hero {
    background: linear-gradient(135deg, #8fa77a 0%, #939972 50%, #be8967 100%);
    padding: 80px 0 50px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.menu-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c0522a' fill-opacity='0.07'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.4;
}
.menu-hero h1 { color: #fff; font-family:'Playfair Display',serif; font-size: clamp(32px,5vw,52px); margin-bottom: 12px; position: relative; }
.menu-hero p  { color: rgba(255,255,255,.65); max-width: 580px; margin: 0 auto; font-size: 15px; position: relative; }
.menu-hero .accent-line {
    width: 56px; height: 3px; background: #c0522a;
    margin: 16px auto; border-radius: 2px; position: relative;
}

/* ── Dish type filter pills ── */
.dish-filter-bar {
    background: #fff;
    border-bottom: 1px solid #ede8e0;
    padding: 18px 0;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.dish-filter-bar .filter-pills {
    display: flex; flex-wrap: wrap; gap: 10px;
    justify-content: center; align-items: center;
}
.filter-pill {
    display: inline-block;
    padding: 7px 20px;
    border-radius: 100px;
    font-size: 13px; font-weight: 600;
    text-decoration: none;
    border: 1.5px solid #e0d8d0;
    color: #555;
    background: #fafaf8;
    transition: all .22s ease;
    white-space: nowrap;
}
.filter-pill:hover,
.filter-pill.active {
    background: #c0522a;
    border-color: #c0522a;
    color: #fff;
    box-shadow: 0 4px 14px rgba(192,82,42,.25);
}
.filter-pill .pill-icon { margin-right: 5px; }

/* ── Category section ── */
.menu-section { padding: 60px 0 20px; }
.cat-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 32px; padding-bottom: 16px;
    border-bottom: 2px solid #f0ebe3;
}
.cat-header .cat-title-wrap { display: flex; align-items: center; gap: 14px; }
.cat-icon-box {
    width: 46px; height: 46px; border-radius: 12px;
    background: linear-gradient(135deg, #c0522a, #e07040);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #fff; flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(192,82,42,.3);
}
.cat-title { font-family:'Playfair Display',serif; font-size: 22px; font-weight: 700; color: #1a1a18; margin: 0; }
.cat-count { font-size: 12px; color: #aaa; font-weight: 600; letter-spacing: .06em; margin-top: 2px; }
.view-all-btn {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12px; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: #c0522a;
    border: 1.5px solid #c0522a; border-radius: 100px;
    padding: 7px 18px; text-decoration: none;
    transition: all .22s ease; white-space: nowrap;
}
.view-all-btn:hover { background: #c0522a; color: #fff; }

/* ── Menu card ── */
.menu-card {
    display: flex; align-items: center; gap: 16px;
    background: #fff; border-radius: 14px;
    padding: 16px; margin-bottom: 16px;
    border: 1px solid #ede8e0;
    transition: box-shadow .25s ease, transform .25s ease;
}
.menu-card:hover {
    box-shadow: 0 8px 28px rgba(0,0,0,.09);
    transform: translateY(-2px);
}
.menu-card .dish-img {
    width: 82px; height: 72px; border-radius: 10px;
    object-fit: cover; flex-shrink: 0;
    border: 2px solid #f0ebe3;
}
.menu-card .dish-info { flex: 1; min-width: 0; }
.menu-card .dish-name {
    font-size: 15px; font-weight: 700; color: #1a1a18;
    margin: 0 0 4px; line-height: 1.3;
    display: flex; align-items: center; gap: 7px;
}
.menu-card .dish-desc {
    font-size: 12.5px; color: #999; margin: 0 0 8px;
    line-height: 1.5;
    overflow: hidden; display: -webkit-box;
    -webkit-line-clamp: 2; -webkit-box-orient: vertical;
}
.menu-card .dish-meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.menu-card .dish-type-tag {
    font-size: 11px; font-weight: 600; padding: 2px 10px;
    border-radius: 100px; background: #f5f0ea; color: #7a5c3a;
    border: 1px solid #e8ddd0;
}
.menu-card .dish-price {
    font-size: 17px; font-weight: 800; color: #c0522a;
    font-family: 'Playfair Display', serif;
    margin-left: auto; flex-shrink: 0;
}

/* Veg / non-veg indicator */
.veg-dot {
    display: inline-block; width: 12px; height: 12px;
    border-radius: 3px; flex-shrink: 0;
}
.veg-dot.veg     { background: #2d8a2d; border: 2px solid #2d8a2d; }
.veg-dot.nonveg  { background: #b02020; border: 2px solid #b02020; }

/* ── Empty state ── */
.empty-cat {
    text-align: center; padding: 50px 20px; color: #bbb;
}
.empty-cat i { font-size: 38px; margin-bottom: 12px; display: block; }
</style>


<!-- ══ Hero ══ -->
<section class="menu-hero">
    <div class="container">
        <h1 data-aos="fade-up">Our Menu</h1>
        <div class="accent-line"></div>
        <p data-aos="fade-up" data-aos-delay="100">
            From smoky tandoor classics to wok-tossed favourites &amp; Italian delights —
            a culinary journey crafted for every palate.
        </p>
    </div>
</section>


<!-- ══ Dish Type Filter Bar ══ -->
<div class="dish-filter-bar">
    <div class="container">
        <div class="filter-pills">

            <a href="menu.php"
               class="filter-pill <?= $activeDT === 0 ? 'active' : '' ?>">
                🍽️ All Cuisines
            </a>

            <?php
            $pillIcons = [
                'Indian'       => '🇮🇳',
                'Chinese'      => '🥢',
                'Italian'      => '🍕',
                'Continental'  => '🥩',
                'Mexican'      => '🌮',
                'Thai'         => '🍜',
                'Mughlai'      => '🫕',
                'South Indian' => '🥥',
                'Fast Food'    => '🍔',
                'Beverages'    => '🥤',
            ];
            foreach ($dishTypes as $dt):
                $icon = $pillIcons[$dt['name']] ?? '🍴';
            ?>
            <a href="menu.php?dish_type=<?= $dt['id'] ?>"
               class="filter-pill <?= $activeDT === (int)$dt['id'] ? 'active' : '' ?>">
                <span class="pill-icon"><?= $icon ?></span>
                <?= htmlspecialchars($dt['name']) ?>
            </a>
            <?php endforeach; ?>

        </div>
    </div>
</div>


<!-- ══ Menu Sections ══ -->
<section class="menu-section">
    <div class="container">

        <?php if (empty($menuData)): ?>
        <div class="empty-cat">
            <i class="bi bi-emoji-frown"></i>
            <p>No dishes found for this cuisine. Try another filter!</p>
        </div>

        <?php else: ?>

        <?php
        $catIcons = [
            'Starters'       => '🥗',
            'Main Course'    => '🍛',
            'Breads'         => '🫓',
            'Rice & Biryani' => '🍚',
            'Desserts'       => '🍮',
            'Beverages'      => '🥤',
            'Soups'          => '🍲',
            'Salads'         => '🥙',
        ];

        foreach ($menuData as $cat => $data):
            $icon    = $catIcons[$cat] ?? '🍴';
            $total   = $data['total'];
            $items   = $data['items'];
            $dtParam = $activeDT ? "&dish_type=$activeDT" : "";
        ?>

        <!-- Category Block -->
        <div class="mb-5" data-aos="fade-up">

            <!-- Category Header -->
            <div class="cat-header">
                <div class="cat-title-wrap">
                    <div class="cat-icon-box"><?= $icon ?></div>
                    <div>
                        <h3 class="cat-title"><?= htmlspecialchars($cat) ?></h3>
                        <div class="cat-count"><?= $total ?> DISH<?= $total > 1 ? 'ES' : '' ?> AVAILABLE</div>
                    </div>
                </div>
                <?php if ($total > 4): ?>
                <a href="menu_category.php?cat=<?= urlencode($cat) ?><?= $dtParam ?>"
                   class="view-all-btn">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>

            <!-- Item Grid (2 columns) -->
            <div class="row g-3">
                <?php foreach ($items as $item): ?>
                <div class="col-md-6">
                    <div class="menu-card">
                        <img class="dish-img"
                             src="<?= htmlspecialchars($item['image']) ?>"
                             onerror="this.src='https://via.placeholder.com/82x72?text=🍽'"
                             alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="dish-info">
                            <div class="dish-name">
                                <span class="veg-dot <?= $item['is_veg'] ? 'veg' : 'nonveg' ?>"></span>
                                <?= htmlspecialchars($item['name']) ?>
                            </div>
                            <p class="dish-desc" style="font-size: 0.9rem; color: #1a1a1a;">
                                <?= htmlspecialchars($item['description']) ?>
                            </p>
                            <div class="dish-meta">
                                <span class="dish-type-tag">
                                    <?= htmlspecialchars($item['dish_type_name']) ?>
                                </span>
                            </div>
                        </div>
                        <div style="font-weight: 900;">₹<?= number_format($item['price'], 0) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($total > 4): ?>
            <div class="text-center mt-3">
                <a href="menu_category.php?cat=<?= urlencode($cat) ?><?= $dtParam ?>"
                   class="view-all-btn">
                    View All <?= $total ?> <?= htmlspecialchars($cat) ?> Items
                    <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
            <?php endif; ?>

        </div>
        <?php endforeach; ?>
        <?php endif; ?>

    </div>
</section>

<?php include 'include/footer.php'; ?>