<?php
require_once 'config/db.php';
require_once 'includes/helpers.php';

$assets = [];
try {
    $stmt = $pdo->query("SELECT asset_key, file_path FROM site_assets");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $assets[$row['asset_key']] = $row['file_path'];
    }
} catch (Exception $e) {}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

    <!-- HERO -->
    <header class="relative h-screen w-full overflow-hidden flex items-center justify-center text-center text-white">
        <img src="<?php echo get_asset('home_bg', $assets); ?>" class="absolute inset-0 w-full h-full object-cover z-0 scale-105" alt="Pagadian City">
        <div class="absolute inset-0 bg-gradient-to-b from-navy/70 via-navy/40 to-navy/80 z-10"></div>
        <div class="container relative z-20 px-6 max-w-5xl mx-auto">
            <div class="space-y-5" data-aos="fade-up">
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm border border-white/10 rounded-full px-5 py-2 text-sm text-white/80">
                    <i class="fas fa-map-marker-alt text-gold mr-2 text-xs"></i> Zamboanga del Sur, Philippines
                </div>
                <h1 class="font-serif text-5xl md:text-7xl lg:text-8xl font-bold leading-[0.95] tracking-tight">
                    Discover<br><span class="text-gold">Pagadian</span>
                </h1>
                <p class="text-lg md:text-xl text-white/70 font-light max-w-2xl mx-auto leading-relaxed">
                    The "Little Hong Kong of the South" — where sloping streets meet crystal waters.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                    <a href="places.php" class="inline-block bg-gold text-white font-bold uppercase tracking-wider text-sm px-8 py-4 rounded-full shadow-gold hover:bg-light hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-compass mr-2"></i> Explore Destinations
                    </a>
                    <a href="about.php" class="inline-block bg-white/10 backdrop-blur-sm text-white font-semibold uppercase tracking-wider text-sm px-8 py-4 rounded-full border border-white/20 hover:bg-white/20 hover:-translate-y-1 transition-all duration-300">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
            <div class="w-8 h-12 border-2 border-white/30 rounded-full flex justify-center pt-2">
                <div class="w-1.5 h-3 bg-white/50 rounded-full animate-pulse"></div>
            </div>
        </div>
    </header>

    <!-- STATS -->
    <section class="bg-navy-light py-5">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center text-white">
                <div class="py-3">
                    <div class="counter-value text-3xl font-bold text-gold" data-target="120" data-suffix="+">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Tourist Spots</div>
                </div>
                <div class="py-3 border-l border-white/10">
                    <div class="counter-value text-3xl font-bold text-gold" data-target="50" data-suffix="+">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Hotels & Inns</div>
                </div>
                <div class="py-3 border-l border-white/10">
                    <div class="counter-value text-3xl font-bold text-gold" data-target="200" data-suffix="+">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Restaurants</div>
                </div>
                <div class="py-3 border-l border-white/10">
                    <div class="counter-value text-3xl font-bold text-gold" data-target="365">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Days of Sunshine</div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY PAGADIAN -->
    <section class="py-14 bg-navy-light/20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block text-xs font-bold text-royal uppercase tracking-[0.2em] bg-royal/5 px-4 py-1.5 rounded-full">Why Choose Us</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mt-3">Why Pagadian?</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center group">
                    <div class="w-14 h-14 bg-royal/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-royal group-hover:scale-110 transition-all duration-300">
                        <i class="fas fa-shield-alt text-lg text-royal group-hover:text-white transition-colors"></i>
                    </div>
                    <h4 class="font-serif text-base font-bold text-white mb-1">Safe & Friendly</h4>
                    <p class="text-slate-400 text-xs">Warm hospitality and welcoming community.</p>
                </div>
                <div class="text-center group">
                    <div class="w-14 h-14 bg-gold/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-gold group-hover:scale-110 transition-all duration-300">
                        <i class="fas fa-coins text-lg text-gold group-hover:text-white transition-colors"></i>
                    </div>
                    <h4 class="font-serif text-base font-bold text-white mb-1">Affordable</h4>
                    <p class="text-slate-400 text-xs">Budget-friendly food, transport & stays.</p>
                </div>
                <div class="text-center group">
                    <div class="w-14 h-14 bg-royal/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-royal group-hover:scale-110 transition-all duration-300">
                        <i class="fas fa-mountain text-lg text-royal group-hover:text-white transition-colors"></i>
                    </div>
                    <h4 class="font-serif text-base font-bold text-white mb-1">Unique Terrain</h4>
                    <p class="text-slate-400 text-xs">The only 45° inclined city in the world.</p>
                </div>
                <div class="text-center group">
                    <div class="w-14 h-14 bg-royal/10 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-royal group-hover:scale-110 transition-all duration-300">
                        <i class="fas fa-water text-lg text-royal group-hover:text-white transition-colors"></i>
                    </div>
                    <h4 class="font-serif text-base font-bold text-white mb-1">Island Paradise</h4>
                    <p class="text-slate-400 text-xs">Crystal beaches minutes from the city.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED DESTINATIONS -->
    <section class="py-14 bg-navy-light/20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block text-xs font-bold text-royal uppercase tracking-[0.2em] bg-royal/5 px-4 py-1.5 rounded-full">Discover</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mt-3">Must-Visit Places</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div data-aos="fade-up">
                    <a href="places.php?category=Tourist Attraction" class="group block h-full card-glow bg-navy-light/20 rounded-2xl overflow-hidden shadow-soft hover:shadow-glow transition-all duration-500 transform hover:-translate-y-2 border border-navy-light/20">
                        <div class="relative overflow-hidden h-[240px]">
                            <img src="<?php echo get_asset('rotunda_img', $assets); ?>" alt="Rotunda" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/70 to-transparent"></div>
                            <div class="absolute top-3 left-3 bg-gold text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">City Center</div>
                            <div class="absolute bottom-3 left-3 right-3"><h3 class="font-serif text-xl font-bold text-white">Rotunda Park</h3></div>
                        </div>
                        <div class="p-4">
                            <p class="text-slate-400 text-sm line-clamp-2 mb-2">The iconic circular park at the heart of the city.</p>
                            <span class="text-royal text-xs font-bold uppercase tracking-widest inline-flex items-center group-hover:translate-x-1 transition-transform">Explore <i class="fas fa-arrow-right ml-2 text-[10px]"></i></span>
                        </div>
                    </a>
                </div>
                <div data-aos="fade-up" data-aos-delay="100">
                    <a href="places.php?category=Nature %26 Parks" class="group block h-full card-glow bg-navy-light/20 rounded-2xl overflow-hidden shadow-soft hover:shadow-glow transition-all duration-500 transform hover:-translate-y-2 border border-navy-light/20">
                        <div class="relative overflow-hidden h-[240px]">
                            <img src="<?php echo get_asset('dao_dao_img', $assets); ?>" alt="Dao Dao" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/70 to-transparent"></div>
                            <div class="absolute top-3 left-3 bg-royal text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">Island</div>
                            <div class="absolute bottom-3 left-3 right-3"><h3 class="font-serif text-xl font-bold text-white">Dao Dao Islands</h3></div>
                        </div>
                        <div class="p-4">
                            <p class="text-slate-400 text-sm line-clamp-2 mb-2">Crystal clear waters and white sand beaches.</p>
                            <span class="text-royal text-xs font-bold uppercase tracking-widest inline-flex items-center group-hover:translate-x-1 transition-transform">Explore <i class="fas fa-arrow-right ml-2 text-[10px]"></i></span>
                        </div>
                    </a>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <a href="places.php?category=Hotels" class="group block h-full card-glow bg-navy-light/20 rounded-2xl overflow-hidden shadow-soft hover:shadow-glow transition-all duration-500 transform hover:-translate-y-2 border border-navy-light/20">
                        <div class="relative overflow-hidden h-[240px]">
                            <img src="<?php echo get_asset('puting_balas_img', $assets); ?>" alt="Puting Balas" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/70 to-transparent"></div>
                            <div class="absolute top-3 left-3 bg-gold text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-full">Nature</div>
                            <div class="absolute bottom-3 left-3 right-3"><h3 class="font-serif text-xl font-bold text-white">Puting Balas</h3></div>
                        </div>
                        <div class="p-4">
                            <p class="text-slate-400 text-sm line-clamp-2 mb-2">A serene sandbar during low tide.</p>
                            <span class="text-royal text-xs font-bold uppercase tracking-widest inline-flex items-center group-hover:translate-x-1 transition-transform">Explore <i class="fas fa-arrow-right ml-2 text-[10px]"></i></span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="text-center mt-10" data-aos="fade-up">
                <a href="places.php" class="inline-flex items-center bg-navy text-white font-bold uppercase tracking-wider text-sm px-8 py-3.5 rounded-full hover:bg-royal hover:shadow-glow hover:-translate-y-1 transition-all duration-300">
                    View All <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ADVENTURE -->
    <section class="py-14 bg-navy text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/95 to-navy-light/30"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block text-xs font-bold text-gold uppercase tracking-[0.2em] mb-3">Experience</span>
                    <h2 class="font-serif text-3xl md:text-4xl font-bold mb-4 leading-tight">Adventure Awaits</h2>
                    <p class="text-slate-300 text-base mb-6 font-light leading-relaxed">
                        From the 45-degree inclined tricycle to untouched island waters — experiences you won't find anywhere else.
                    </p>
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="flex items-center bg-white/5 rounded-xl p-3 border border-white/5 hover:border-royal/30 transition-colors group">
                            <div class="w-9 h-9 bg-royal/20 rounded-lg flex items-center justify-center mr-3 group-hover:bg-royal transition-colors"><i class="fas fa-bicycle text-royal group-hover:text-white transition-colors text-sm"></i></div>
                            <span class="text-sm text-white/80">Tricycle Ride</span>
                        </div>
                        <div class="flex items-center bg-white/5 rounded-xl p-3 border border-white/5 hover:border-royal/30 transition-colors group">
                            <div class="w-9 h-9 bg-royal/20 rounded-lg flex items-center justify-center mr-3 group-hover:bg-royal transition-colors"><i class="fas fa-water text-royal group-hover:text-white transition-colors text-sm"></i></div>
                            <span class="text-sm text-white/80">Island Hopping</span>
                        </div>
                        <div class="flex items-center bg-white/5 rounded-xl p-3 border border-white/5 hover:border-royal/30 transition-colors group">
                            <div class="w-9 h-9 bg-royal/20 rounded-lg flex items-center justify-center mr-3 group-hover:bg-royal transition-colors"><i class="fas fa-utensils text-royal group-hover:text-white transition-colors text-sm"></i></div>
                            <span class="text-sm text-white/80">Food Crawl</span>
                        </div>
                        <div class="flex items-center bg-white/5 rounded-xl p-3 border border-white/5 hover:border-royal/30 transition-colors group">
                            <div class="w-9 h-9 bg-royal/20 rounded-lg flex items-center justify-center mr-3 group-hover:bg-royal transition-colors"><i class="fas fa-camera text-royal group-hover:text-white transition-colors text-sm"></i></div>
                            <span class="text-sm text-white/80">Photo Tours</span>
                        </div>
                    </div>
                    <a href="places.php" class="inline-block bg-gold text-white px-7 py-3 rounded-full font-bold uppercase tracking-wider text-sm hover:bg-light transition-all shadow-gold">
                        <i class="fas fa-compass mr-2"></i> Find Activities
                    </a>
                </div>
                <div class="hidden lg:block" data-aos="fade-left">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-3 pt-8">
                            <img src="<?php echo get_asset('cat_attractions', $assets); ?>" class="rounded-2xl w-full h-36 object-cover border border-white/5 hover:-translate-y-1 transition-transform duration-500">
                            <img src="<?php echo get_asset('cat_history', $assets); ?>" class="rounded-2xl w-full h-44 object-cover border border-white/5 hover:-translate-y-1 transition-transform duration-500">
                        </div>
                        <div class="space-y-3">
                            <img src="<?php echo get_asset('cat_nature', $assets); ?>" class="rounded-2xl w-full h-44 object-cover border border-white/5 hover:-translate-y-1 transition-transform duration-500">
                            <img src="<?php echo get_asset('cat_dining', $assets); ?>" class="rounded-2xl w-full h-36 object-cover border border-white/5 hover:-translate-y-1 transition-transform duration-500">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-14 bg-navy-light/20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block text-xs font-bold text-royal uppercase tracking-[0.2em] bg-royal/5 px-4 py-1.5 rounded-full">Reviews</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mt-3">What Travelers Say</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-navy-light/20 p-6 rounded-2xl border border-navy-light/20 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex text-gold mb-3 text-xs"><i class="fas fa-star"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i></div>
                    <p class="text-slate-500 text-sm leading-relaxed mb-5 italic">"The inclined tricycle ride is worth the trip alone! And the islands are absolutely breathtaking."</p>
                    <div class="flex items-center">
                        <div class="w-9 h-9 bg-royal/10 rounded-full flex items-center justify-center text-royal font-bold text-xs mr-3">MR</div>
                        <div><div class="font-bold text-white text-sm">Maria R.</div><div class="text-[11px] text-slate-400">Manila</div></div>
                    </div>
                </div>
                <div class="bg-navy-light/20 p-6 rounded-2xl border border-navy-light/20 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex text-gold mb-3 text-xs"><i class="fas fa-star"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i></div>
                    <p class="text-slate-500 text-sm leading-relaxed mb-5 italic">"Freshest seafood I've ever had, and the Illana Bay sunset is unforgettable."</p>
                    <div class="flex items-center">
                        <div class="w-9 h-9 bg-gold/10 rounded-full flex items-center justify-center text-gold font-bold text-xs mr-3">JK</div>
                        <div><div class="font-bold text-white text-sm">James K.</div><div class="text-[11px] text-slate-400">Seoul</div></div>
                    </div>
                </div>
                <div class="bg-navy-light/20 p-6 rounded-2xl border border-navy-light/20 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex text-gold mb-3 text-xs"><i class="fas fa-star"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star ml-0.5"></i><i class="fas fa-star-half-alt ml-0.5"></i></div>
                    <p class="text-slate-500 text-sm leading-relaxed mb-5 italic">"Peaceful city, incredibly warm locals. Surprised by how affordable everything is!"</p>
                    <div class="flex items-center">
                        <div class="w-9 h-9 bg-royal/10 rounded-full flex items-center justify-center text-royal font-bold text-xs mr-3">SL</div>
                        <div><div class="font-bold text-white text-sm">Sarah L.</div><div class="text-[11px] text-slate-400">Cebu</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TRAVEL TIPS -->
    <section class="bg-navy-light/20 py-14 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(30,58,95,0.4),transparent_70%)]"></div>
        <div class="container mx-auto px-6 relative z-10" data-aos="fade-up">
            <div class="text-center mb-10">
                <span class="inline-block text-xs font-bold text-gold uppercase tracking-[0.2em] bg-gold/10 px-4 py-1.5 rounded-full"><i class="fas fa-lightbulb mr-1"></i> Guide</span>
                <h2 class="font-serif text-3xl font-bold text-white mb-2 mt-3">Travel Essentials</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-navy-light/30 p-5 rounded-2xl text-center border border-navy-light/20 hover:-translate-y-1 hover:bg-navy-light/40 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-gold/20 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-gold group-hover:scale-110 transition-all"><i class="fas fa-sun text-gold group-hover:text-white transition-colors text-sm"></i></div>
                    <h5 class="font-serif text-sm font-bold text-white mb-1">Best Time</h5>
                    <p class="text-[11px] text-slate-400">Dec–May for sunny trips.</p>
                </div>
                <div class="bg-navy-light/30 p-5 rounded-2xl text-center border border-navy-light/20 hover:-translate-y-1 hover:bg-navy-light/40 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-gold/20 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-gold group-hover:scale-110 transition-all"><i class="fas fa-suitcase text-gold group-hover:text-white transition-colors text-sm"></i></div>
                    <h5 class="font-serif text-sm font-bold text-white mb-1">Pack Light</h5>
                    <p class="text-[11px] text-slate-400">Clothes, sunscreen, camera.</p>
                </div>
                <div class="bg-navy-light/30 p-5 rounded-2xl text-center border border-navy-light/20 hover:-translate-y-1 hover:bg-navy-light/40 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-gold/20 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-gold group-hover:scale-110 transition-all"><i class="fas fa-shield-alt text-gold group-hover:text-white transition-colors text-sm"></i></div>
                    <h5 class="font-serif text-sm font-bold text-white mb-1">Safety</h5>
                    <p class="text-[11px] text-slate-400">Safe & very friendly city.</p>
                </div>
                <div class="bg-navy-light/30 p-5 rounded-2xl text-center border border-navy-light/20 hover:-translate-y-1 hover:bg-navy-light/40 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-gold/20 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-gold group-hover:scale-110 transition-all"><i class="fas fa-heart text-gold group-hover:text-white transition-colors text-sm"></i></div>
                    <h5 class="font-serif text-sm font-bold text-white mb-1">Hospitality</h5>
                    <p class="text-[11px] text-slate-400">World-class warm welcome.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="py-14 bg-navy text-white relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-60 h-60 bg-royal/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="container mx-auto px-6 text-center relative z-10" data-aos="fade-up">
            <div class="max-w-xl mx-auto">
                <i class="fas fa-paper-plane text-gold text-2xl mb-4"></i>
                <h2 class="font-serif text-2xl md:text-3xl font-bold mb-3">Travel Newsletter</h2>
                <p class="text-white/40 mb-6 text-sm">Get hidden gems and exclusive tips in your inbox.</p>
                <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="Enter your email" class="flex-1 bg-white/10 border border-white/10 rounded-full py-3 px-5 text-sm text-white focus:outline-none focus:border-royal/50 transition-all placeholder-slate-400">
                    <button type="submit" class="bg-gold text-white font-bold uppercase tracking-wider text-sm px-7 py-3 rounded-full hover:bg-light transition-all shadow-gold whitespace-nowrap">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js?v=8.0"></script>
</body>
</html>