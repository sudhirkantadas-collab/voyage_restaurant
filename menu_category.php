<?php
include 'include/header.php';
include 'connection.php';

$cat    = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$catEsc = mysqli_real_escape_string($conn, $cat);
if (!$cat) { header('Location: menu.php'); exit; }

// Dish type filter
$dtResult  = mysqli_query($conn, "SELECT * FROM dish_types ORDER BY id ASC");
$dishTypes = [];
while ($dt = mysqli_fetch_assoc($dtResult)) $dishTypes[] = $dt;

$activeDT = isset($_GET['dish_type']) ? (int)$_GET['dish_type'] : 0;
$dtWhere  = $activeDT ? "AND m.dish_type_id = $activeDT" : "";

// Veg filter
$vegFilter = isset($_GET['veg']) ? (int)$_GET['veg'] : -1;
$vegWhere  = ($vegFilter === 0 || $vegFilter === 1) ? "AND m.is_veg = $vegFilter" : "";

// Fetch all items
$items = [];
$q = mysqli_query($conn,
    "SELECT m.*, d.name AS dish_type_name
     FROM menu_items m
     JOIN dish_types d ON m.dish_type_id = d.id
     WHERE m.category = '$catEsc' $dtWhere $vegWhere
     ORDER BY m.is_veg DESC, m.id ASC"
);
while ($r = mysqli_fetch_assoc($q)) $items[] = $r;

$pillIcons = [
    'Indian'       => '🇮🇳', 'Chinese'      => '🥢',
    'Italian'      => '🍕', 'Continental'  => '🥩',
    'Mexican'      => '🌮', 'Thai'         => '🍜',
    'Mughlai'      => '🫕', 'South Indian' => '🥥',
    'Fast Food'    => '🍔', 'Beverages'    => '🥤',
];
?>

<style>
.cat-hero {
    background: linear-gradient(135deg, #1a0a00 0%, #3d1a00 60%, #1a0a00 100%);
    padding: 70px 0 44px; text-align: center;
}
.cat-hero h1 { color:#fff; font-family:'Playfair Display',serif; font-size: clamp(28px,4vw,44px); margin-bottom:10px; }
.cat-hero .breadcrumb { background: none; justify-content: center; margin: 0; }
.cat-hero .breadcrumb-item, .cat-hero .breadcrumb-item a { color: rgba(255,255,255,.6); font-size: 13px; }
.cat-hero .breadcrumb-item.active { color: #c0522a; }
.cat-hero .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,.3); }

.filter-bar-cat {
    background: #fff; border-bottom: 1px solid #ede8e0;
    padding: 16px 0; position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
}
.filter-pills { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.filter-pill {
    padding: 6px 18px; border-radius: 100px; font-size: 13px; font-weight: 600;
    text-decoration: none; border: 1.5px solid #e0d8d0; color: #555;
    background: #fafaf8; transition: all .2s ease; white-space: nowrap;
}
.filter-pill:hover, .filter-pill.active {
    background: #c0522a; border-color: #c0522a; color: #fff;
    box-shadow: 0 4px 12px rgba(192,82,42,.22);
}
.filter-pill.veg-pill.active   { background: #2d8a2d; border-color: #2d8a2d; }
.filter-pill.nonveg-pill.active{ background: #b02020; border-color: #b02020; }
.filter-divider { width: 1px; height: 28px; background: #e0d8d0; margin: 0 4px; }

.menu-card {
    display:flex; align-items:center; gap:16px;
    background:#fff; border-radius:14px; padding:16px;
    border:1px solid #ede8e0; transition: box-shadow .25s, transform .25s;
    height: 100%;
}
.menu-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,.09); transform: translateY(-2px); }
.menu-card .dish-img {
    width:90px; height:78px; border-radius:10px;
    object-fit:cover; flex-shrink:0; border:2px solid #f0ebe3;
}
.menu-card .dish-name {
    font-size:15px; font-weight:700; color:#1a1a18;
    margin:0 0 5px; display:flex; align-items:center; gap:7px;
}
.menu-card .dish-desc { font-size:12.5px; color:#999; margin:0 0 8px; line-height:1.5; }
.menu-card .dish-type-tag {
    font-size:11px; font-weight:600; padding:2px 10px; border-radius:100px;
    background:#f5f0ea; color:#7a5c3a; border:1px solid #e8ddd0;
}
.menu-card .dish-price {
    font-size:18px; font-weight:800; color:#c0522a;
    font-family:'Playfair Display',serif; margin-left:auto; flex-shrink:0;
}
.veg-dot { display:inline-block; width:12px; height:12px; border-radius:3px; flex-shrink:0; }
.veg-dot.veg    { background:#2d8a2d; border:2px solid #2d8a2d; }
.veg-dot.nonveg { background:#b02020; border:2px solid #b02020; }
.result-count { font-size:13px; color:#888; margin-bottom:20px; }
</style>


<!-- ══ Hero ══ -->
<section class="cat-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="menu.php">Menu</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($cat) ?></li>
            </ol>
        </nav>
        <h1><?= htmlspecialchars($cat) ?></h1>
        <p style="color:rgba(255,255,255,.6);font-size:14px;margin:0;">
            <?= count($items) ?> dish<?= count($items) != 1 ? 'es' : '' ?> available
            <?= $activeDT ? '· Filtered by cuisine' : '' ?>
        </p>
    </div>
</section>


<!-- ══ Filter Bar ══ -->
<div class="filter-bar-cat">
    <div class="container">
        <div class="filter-pills">

            <?php
            $base = "menu_category.php?cat=" . urlencode($cat);
            $vegParam = ($vegFilter >= 0) ? "&veg=$vegFilter" : "";
            ?>

            <!-- Cuisine pills -->
            <a href="<?= $base . $vegParam ?>"
               class="filter-pill <?= $activeDT === 0 ? 'active' : '' ?>">
                🍽️ All
            </a>
            <?php foreach ($dishTypes as $dt):
                $icon = $pillIcons[$dt['name']] ?? '🍴';
            ?>
            <a href="<?= $base ?>&dish_type=<?= $dt['id'] . $vegParam ?>"
               class="filter-pill <?= $activeDT === (int)$dt['id'] ? 'active' : '' ?>">
                <?= $icon ?> <?= htmlspecialchars($dt['name']) ?>
            </a>
            <?php endforeach; ?>

            <div class="filter-divider"></div>

            <!-- Veg / Non-veg pills -->
            <?php $dtParam = $activeDT ? "&dish_type=$activeDT" : ""; ?>
            <a href="<?= $base . $dtParam ?>"
               class="filter-pill <?= $vegFilter === -1 ? 'active' : '' ?>">🍴 All</a>
            <a href="<?= $base . $dtParam ?>&veg=1"
               class="filter-pill veg-pill <?= $vegFilter === 1 ? 'active' : '' ?>">🟢 Veg</a>
            <a href="<?= $base . $dtParam ?>&veg=0"
               class="filter-pill nonveg-pill <?= $vegFilter === 0 ? 'active' : '' ?>">🔴 Non-Veg</a>

        </div>
    </div>
</div>


<!-- ══ Items ══ -->
<section class="sec-pad">
    <div class="container">

        <div class="result-count">
            Showing <strong><?= count($items) ?></strong> item<?= count($items) != 1 ? 's' : '' ?>
            in <strong><?= htmlspecialchars($cat) ?></strong>
            <?php if ($activeDT): ?>
            · Cuisine: <strong><?= htmlspecialchars($dishTypes[$activeDT-1]['name'] ?? '') ?></strong>
            <?php endif; ?>
            <?php if ($vegFilter === 1): ?> · <span style="color:#2d8a2d;font-weight:700;">🟢 Veg only</span><?php endif; ?>
            <?php if ($vegFilter === 0): ?> · <span style="color:#b02020;font-weight:700;">🔴 Non-Veg only</span><?php endif; ?>
        </div>

        <?php if (empty($items)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-emoji-frown" style="font-size:42px;display:block;margin-bottom:14px;"></i>
            No dishes found with this filter.
            <a href="<?= $base ?>">Clear filters</a>
        </div>

        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($items as $item): ?>
            <div class="col-md-6" data-aos="fade-up">
                <div class="menu-card">
                    <img class="dish-img"
                         src="<?= htmlspecialchars($item['image']) ?>"
                         onerror="this.src='https://via.placeholder.com/90x78?text=🍽'"
                         alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="dish-info" style="flex:1;min-width:0;">
                        <div class="dish-name">
                            <span class="veg-dot <?= $item['is_veg'] ? 'veg' : 'nonveg' ?>"></span>
                            <?= htmlspecialchars($item['name']) ?>
                        </div>
                        <p class="dish-desc"><?= htmlspecialchars($item['description']) ?></p>
                        <span class="dish-type-tag"><?= htmlspecialchars($item['dish_type_name']) ?></span>
                    </div>
                    <div class="dish-price">₹<?= number_format($item['price'], 0) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-5">
            <a href="menu.php<?= $activeDT ? "?dish_type=$activeDT" : '' ?>"
               class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-2"></i> Back to Full Menu
            </a>
        </div>

    </div>
</section>

<?php include 'include/footer.php'; ?>