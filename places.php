<?php
require_once 'config/db.php';

$whereClauses = [];
$params = [];

if (!empty($_GET['search'])) {
    $whereClauses[] = "(name LIKE ? OR description LIKE ? OR address LIKE ?)";
    $term = "%" . $_GET['search'] . "%";
    $params[] = $term; $params[] = $term; $params[] = $term;
}
if (!empty($_GET['category'])) {
    $whereClauses[] = "category = ?";
    $params[] = $_GET['category'];
}

$sort = $_GET['sort'] ?? 'newest';
$orderBy = match($sort) {
    'name_asc' => 'name ASC',
    'name_desc' => 'name DESC',
    default => 'id DESC',
};

$sql = "SELECT * FROM places";
if (count($whereClauses) > 0) $sql .= " WHERE " . implode(" AND ", $whereClauses);
$sql .= " ORDER BY " . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
    
    <!-- Compact Header -->
    <header class="bg-navy pt-24 pb-10 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-light/40 to-navy"></div>
        <div class="absolute top-0 right-0 w-48 h-48 bg-royal/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10 text-center" data-aos="fade-down">
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-white mb-2">Explore Destinations</h1>
            <p class="text-sm text-white/40 max-w-md mx-auto">Curated spots to visit, dine, and relax in Pagadian.</p>
        </div>
    </header>

    <a href="#map-section" class="fixed bottom-20 right-6 z-40 bg-royal text-white px-4 py-2.5 rounded-full shadow-glow font-bold text-sm lg:hidden hover:scale-105 transition-transform">
        <i class="fas fa-map mr-1"></i> Map
    </a>

    <div class="bg-navy-light/20 min-h-screen">
        <div class="container mx-auto px-6 py-10">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar -->
                <div class="lg:w-1/4">
                    <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
                        <div class="offcanvas-header p-5 border-b lg:hidden">
                            <h5 class="offcanvas-title font-serif text-lg font-bold text-white" id="filterOffcanvasLabel">Filters</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterOffcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body p-0">
                            <div class="bg-navy-light/20 p-5 rounded-2xl w-full sticky top-24 border border-navy-light/20">
                                <div class="flex justify-between items-center mb-4">
                                    <h5 class="font-sans text-xs font-bold text-white uppercase tracking-widest hidden lg:block">Filters</h5>
                                    <?php if (!empty($_GET)): ?>
                                        <a href="places.php" class="text-xs text-slate-400 hover:text-royal transition-colors"><i class="fas fa-times mr-1"></i>Clear</a>
                                    <?php endif; ?>
                                </div>

                                <form action="places.php" method="GET" class="mb-5">
                                    <label class="block text-[10px] text-royal uppercase tracking-widest mb-2 font-bold">Search</label>
                                    <div class="relative">
                                        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                                            class="w-full bg-navy-light/10 border border-navy-light/20 rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none transition-all">
                                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-royal"><i class="fas fa-search text-xs"></i></button>
                                    </div>
                                </form>

                                <form action="places.php" method="GET">
                                    <?php if (isset($_GET['search'])): ?>
                                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                                    <?php endif; ?>
                                    <div class="mb-4">
                                        <label class="block text-[10px] text-royal uppercase tracking-widest mb-2 font-bold">Category</label>
                                        <?php
                                        $cats = ['Tourist Attraction', 'Food & Dining', 'Hotels', 'Culture & Events', 'Nature & Parks', 'Adventure'];
                                        foreach ($cats as $c):
                                            $checked = (isset($_GET['category']) && $_GET['category'] == $c) ? 'checked' : '';
                                            $id = 'cat_' . md5($c);
                                            ?>
                                            <div class="flex items-center mb-2 group cursor-pointer">
                                                <input class="w-3.5 h-3.5 text-royal border-navy-light/20 focus:ring-royal cursor-pointer accent-royal" type="radio" name="category"
                                                    value="<?php echo $c; ?>" id="<?php echo $id; ?>" <?php echo $checked; ?> onchange="this.form.submit()">
                                                <label class="ml-2.5 text-sm text-slate-500 cursor-pointer group-hover:text-white transition-colors" for="<?php echo $id; ?>"><?php echo $c; ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="lg:hidden mt-4">
                                        <button type="button" class="w-full bg-navy text-white py-2.5 rounded-xl font-bold text-sm" data-bs-dismiss="offcanvas" data-bs-target="#filterOffcanvas">Apply</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main -->
                <div class="lg:w-3/4">
                    <?php if (isset($_GET['view']) && $_GET['view'] == 'map'): ?>
                        <div id="map-section" class="mb-6 rounded-2xl overflow-hidden shadow-soft h-[350px] border border-navy-light/20" data-aos="fade-down">
                            <div id="big-map" style="height: 100%;"></div>
                        </div>
                    <?php endif; ?>

                    <div class="flex flex-col md:flex-row justify-between items-center mb-5 gap-3">
                        <h4 class="font-serif text-lg font-bold text-white">
                            <?php
                            if (!empty($_GET['search'])) echo '"' . htmlspecialchars($_GET['search']) . '"';
                            elseif (!empty($_GET['category'])) echo htmlspecialchars($_GET['category']);
                            else echo 'All Destinations';
                            ?>
                            <span class="text-slate-400 font-normal text-sm ml-1">(<?php echo count($places); ?>)</span>
                        </h4>
                        <div class="flex gap-2 items-center">
                            <select onchange="window.location.href='places.php?<?php echo http_build_query(array_diff_key($_GET, ['sort'=>''])); ?>&sort='+this.value"
                                class="bg-navy-light/20 border border-navy-light/20 rounded-xl text-sm text-slate-500 py-2 px-3 focus:outline-none focus:border-royal cursor-pointer">
                                <option value="newest" <?php echo $sort=='newest'?'selected':''; ?>>Newest</option>
                                <option value="name_asc" <?php echo $sort=='name_asc'?'selected':''; ?>>A → Z</option>
                                <option value="name_desc" <?php echo $sort=='name_desc'?'selected':''; ?>>Z → A</option>
                            </select>
                            <button class="lg:hidden px-3 py-2 bg-navy-light/20 border border-navy-light/20 rounded-xl text-sm text-slate-500" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                                <i class="fas fa-filter mr-1 text-royal"></i>Filter
                            </button>
                            <div class="bg-navy-light/20 p-0.5 rounded-xl border border-navy-light/20 flex">
                                <a href="places.php?<?php echo http_build_query(array_merge($_GET, ['view' => 'grid'])); ?>"
                                    class="px-2.5 py-1.5 rounded-lg transition-colors <?php echo (!isset($_GET['view']) || $_GET['view'] == 'grid') ? 'bg-royal text-white' : 'text-slate-400 hover:text-white'; ?>"><i class="fas fa-th-large text-sm"></i></a>
                                <a href="places.php?<?php echo http_build_query(array_merge($_GET, ['view' => 'map'])); ?>"
                                    class="px-2.5 py-1.5 rounded-lg transition-colors <?php echo (isset($_GET['view']) && $_GET['view'] == 'map') ? 'bg-royal text-white' : 'text-slate-400 hover:text-white'; ?>"><i class="fas fa-map text-sm"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <?php if (count($places) == 0): ?>
                            <div class="col-span-full text-center py-16 bg-navy-light/20 rounded-2xl">
                                <div class="inline-flex items-center justify-center w-14 h-14 bg-royal/10 rounded-full mb-3 text-royal"><i class="fas fa-search"></i></div>
                                <h5 class="text-base text-slate-500 mb-3">No places found.</h5>
                                <a href="places.php" class="inline-block bg-royal text-white px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-navy transition-colors">View All</a>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($places as $i => $place): $featured = $i < 3; ?>
                            <div data-aos="fade-up" data-aos-delay="<?php echo min($i * 50, 200); ?>">
                                <a href="place_details.php?id=<?php echo $place['id']; ?>" class="group block h-full card-glow bg-navy-light/20 rounded-2xl overflow-hidden hover:shadow-glow transition-all duration-500 transform hover:-translate-y-1 border border-navy-light/20">
                                    <div class="overflow-hidden h-[180px] relative">
                                        <img src="<?php echo htmlspecialchars($place['image_path']); ?>" alt="<?php echo htmlspecialchars($place['name']); ?>"
                                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        <div class="absolute inset-0 bg-gradient-to-t from-navy/50 to-transparent"></div>
                                        <div class="absolute top-3 right-3 bg-gold text-white text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded-full"><?php echo htmlspecialchars($place['category'] ?? 'Spot'); ?></div>
                                        <?php if ($featured): ?>
                                            <div class="absolute top-3 left-3 bg-royal text-white text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded-full flex items-center"><i class="fas fa-star mr-1 text-[8px]"></i>Featured</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-4">
                                        <h5 class="font-serif text-base font-bold text-white mb-1 group-hover:text-royal transition-colors"><?php echo htmlspecialchars($place['name']); ?></h5>
                                        <p class="text-[11px] text-slate-400 flex items-start mb-2"><i class="fas fa-map-marker-alt mt-0.5 mr-1.5 text-royal/40 text-[10px]"></i><span class="line-clamp-1"><?php echo htmlspecialchars($place['address']); ?></span></p>
                                        <div class="text-[11px] font-bold text-royal uppercase tracking-widest group-hover:translate-x-1 transition-transform inline-flex items-center">View <i class="fas fa-arrow-right ml-1.5 text-[9px]"></i></div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js?v=8.0"></script>
    <script>
        if (document.getElementById('big-map')) {
            const map = L.map('big-map').setView([7.8257, 123.4370], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            const places = <?php echo json_encode($places); ?>;
            places.forEach(p => {
                if (p.latitude && p.longitude) {
                    L.marker([p.latitude, p.longitude]).addTo(map).bindPopup(`<div class="text-center"><b>${p.name}</b><br><a href='place_details.php?id=${p.id}' class="text-xs font-bold">View</a></div>`);
                }
            });
        }
    </script>
</body>
</html>