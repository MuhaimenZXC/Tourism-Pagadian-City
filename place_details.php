<?php
require_once 'config/db.php';
if (!isset($_GET['id'])) header("Location: places.php");
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM places WHERE id = ?");
$stmt->execute([$id]);
$place = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$place) header("Location: places.php");

$stmtImg = $pdo->prepare("SELECT * FROM place_images WHERE place_id = ?");
$stmtImg->execute([$id]);
$gallery = $stmtImg->fetchAll(PDO::FETCH_ASSOC);

$relStmt = $pdo->prepare("SELECT * FROM places WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 3");
$relStmt->execute([$place['category'], $id]);
$related = $relStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

    <!-- Compact Header -->
    <header class="bg-navy pt-24 pb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-light/30 to-navy"></div>
        <div class="absolute top-0 right-0 w-40 h-40 bg-royal/10 rounded-full blur-3xl translate-x-1/2 pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10">
            <nav aria-label="breadcrumb" class="mb-3" data-aos="fade-right">
                <ol class="flex items-center space-x-2 text-[10px] uppercase tracking-widest text-white/30 font-bold">
                    <li><a href="index.php" class="hover:text-gold transition-colors">Home</a></li>
                    <li>/</li>
                    <li><a href="places.php" class="hover:text-gold transition-colors">Destinations</a></li>
                    <li>/</li>
                    <li class="text-white/60"><?php echo htmlspecialchars($place['name']); ?></li>
                </ol>
            </nav>
            <div data-aos="fade-up">
                <span class="inline-flex items-center bg-gold/20 border border-gold/20 rounded-full px-3 py-0.5 text-gold font-bold uppercase tracking-widest text-[10px] mb-2">
                    <i class="fas fa-tag mr-1 text-[8px]"></i> <?php echo htmlspecialchars($place['category'] ?? 'General'); ?>
                </span>
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-white leading-tight"><?php echo htmlspecialchars($place['name']); ?></h1>
            </div>
        </div>
    </header>

    <div class="bg-navy-light/20">
        <div class="container mx-auto px-6 py-10">
            <div class="flex flex-col lg:flex-row gap-10">
                <!-- Left -->
                <div class="lg:w-2/3" data-aos="fade-up">
                    <!-- Gallery -->
                    <div id="galleryCar" class="carousel slide mb-8 rounded-2xl overflow-hidden shadow-card" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="<?php echo htmlspecialchars($place['image_path']); ?>" class="d-block w-full h-[380px] object-cover">
                            </div>
                            <?php foreach ($gallery as $img): ?>
                                <div class="carousel-item">
                                    <img src="<?php echo htmlspecialchars($img['image_path']); ?>" class="d-block w-full h-[380px] object-cover">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($gallery) > 0): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#galleryCar" data-bs-slide="prev">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-navy/40 backdrop-blur-sm"><i class="fas fa-arrow-left text-white text-sm"></i></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#galleryCar" data-bs-slide="next">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-navy/40 backdrop-blur-sm"><i class="fas fa-arrow-right text-white text-sm"></i></span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Share -->
                    <div class="flex items-center gap-2 mb-6">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"
                            class="w-8 h-8 bg-royal/10 rounded-lg flex items-center justify-center text-royal hover:bg-royal hover:text-white transition-all text-xs"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($place['name'] . ' — Pagadian City'); ?>" target="_blank"
                            class="w-8 h-8 bg-royal/10 rounded-lg flex items-center justify-center text-royal hover:bg-royal hover:text-white transition-all text-xs"><i class="fab fa-twitter"></i></a>
                        <button onclick="navigator.clipboard.writeText(window.location.href);this.innerHTML='<i class=\'fas fa-check\'></i>';setTimeout(()=>this.innerHTML='<i class=\'fas fa-link\'></i>',2000)"
                            class="w-8 h-8 bg-gold/10 rounded-lg flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all text-xs"><i class="fas fa-link"></i></button>
                    </div>

                    <!-- Description -->
                    <div class="mb-8">
                        <h3 class="font-serif text-xl font-bold text-white mb-3">About this place</h3>
                        <div class="text-slate-500 text-sm font-light leading-relaxed">
                            <p><?php echo nl2br(htmlspecialchars($place['description'])); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:w-1/3" data-aos="fade-left" data-aos-delay="100">
                    <div class="bg-navy-light/20 p-6 rounded-2xl sticky top-24 border border-navy-light/20">
                        <h5 class="font-sans text-[10px] font-bold text-white uppercase tracking-widest mb-5 flex items-center">
                            <i class="fas fa-info-circle text-royal mr-2"></i> Visitor Info
                        </h5>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-royal mr-3 text-xs"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Address</div>
                                    <div class="text-white text-sm"><?php echo htmlspecialchars($place['address']); ?></div>
                                </div>
                            </div>
                            <?php if (!empty($place['opening_hours'])): ?>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-royal mr-3 text-xs"><i class="far fa-clock"></i></div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Hours</div>
                                    <div class="text-white text-sm"><?php echo htmlspecialchars($place['opening_hours']); ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($place['entrance_fee'])): ?>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-gold mr-3 text-xs"><i class="fas fa-ticket-alt"></i></div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Fee</div>
                                    <div class="text-white text-sm"><?php echo htmlspecialchars($place['entrance_fee']); ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($place['contact_info'])): ?>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-royal mr-3 text-xs"><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-0.5">Contact</div>
                                    <div class="text-white text-sm"><?php echo htmlspecialchars($place['contact_info']); ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="my-5 border-t border-navy-light/20"></div>

                        <h6 class="font-sans text-[10px] font-bold text-white uppercase tracking-widest mb-2">Location</h6>
                        <div id="sm-map" class="mb-3 rounded-xl h-[180px] overflow-hidden border border-navy-light/20"></div>

                        <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $place['latitude']; ?>,<?php echo $place['longitude']; ?>"
                            target="_blank" class="block w-full bg-royal text-white text-center py-3 rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-navy transition-all shadow-glow">
                            <i class="fas fa-location-arrow mr-2"></i> Get Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related -->
    <?php if (count($related) > 0): ?>
    <section class="bg-navy-light/20 py-12 border-t border-navy-light/20">
        <div class="container mx-auto px-6">
            <h3 class="font-serif text-xl font-bold text-white mb-6" data-aos="fade-up">You May Also Like</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5" data-aos="fade-up" data-aos-delay="50">
                <?php foreach ($related as $rel): ?>
                    <a href="place_details.php?id=<?php echo $rel['id']; ?>" class="group block card-glow bg-navy-light/20 rounded-2xl overflow-hidden hover:shadow-glow transition-all duration-500 hover:-translate-y-1 border border-navy-light/20">
                        <div class="overflow-hidden h-[160px] relative">
                            <img src="<?php echo htmlspecialchars($rel['image_path']); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/50 to-transparent"></div>
                            <div class="absolute top-2 right-2 bg-gold text-white text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded-full"><?php echo htmlspecialchars($rel['category']); ?></div>
                        </div>
                        <div class="p-3">
                            <h5 class="font-serif text-sm font-bold text-white group-hover:text-royal transition-colors"><?php echo htmlspecialchars($rel['name']); ?></h5>
                            <p class="text-[11px] text-slate-400 mt-0.5 flex items-center"><i class="fas fa-map-marker-alt mr-1 text-royal/40 text-[9px]"></i><span class="line-clamp-1"><?php echo htmlspecialchars($rel['address']); ?></span></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js?v=8.0"></script>
    <script>
        const lat = <?php echo $place['latitude']; ?>;
        const lng = <?php echo $place['longitude']; ?>;
        const map = L.map('sm-map', { zoomControl: false }).setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([lat, lng]).addTo(map);
    </script>
</body>
</html>