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

    <!-- Compact Gradient Hero (NO image bg) -->
    <header class="bg-navy pt-24 pb-10 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-light/50 to-navy"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-royal/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-40 h-40 bg-gold/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="container mx-auto px-6 text-center relative z-10" data-aos="fade-up">
            <h1 class="font-serif text-3xl md:text-5xl font-bold text-white mb-2">About Pagadian</h1>
            <p class="text-sm text-white/40 uppercase tracking-wider">The Little Hong Kong of the South</p>
        </div>
    </header>

    <!-- Intro -->
    <section class="bg-navy-light/20 py-14">
        <div class="container mx-auto px-6">
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                <h2 class="font-serif text-2xl md:text-3xl font-bold text-white mb-4 leading-tight">A City on a Hill</h2>
                <p class="text-base text-slate-500 font-light leading-relaxed mb-3">
                    Known as the <strong class="font-semibold text-royal">"Little Hong Kong of the South"</strong>, Pagadian is famous for its 45-degree inclined terrain
                    and sloped tricycle rides — the only ones in the country.
                </p>
                <div class="w-16 h-1 bg-gold mx-auto rounded-full my-5"></div>
                <p class="text-sm text-slate-400 font-light leading-relaxed">
                    A gateway to Western Mindanao and a melting pot of cultures, offering a charm both vibrant and peaceful.
                </p>
            </div>
        </div>
    </section>

    <!-- Fun Facts -->
    <section class="bg-navy-light py-8">
        <div class="container mx-auto px-6" data-aos="fade-up">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center text-white">
                <div class="py-2">
                    <div class="counter-value text-2xl md:text-3xl font-bold text-gold" data-target="199" data-suffix="K+">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Population</div>
                </div>
                <div class="py-2 border-l border-white/10">
                    <div class="counter-value text-2xl md:text-3xl font-bold text-gold" data-target="71">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Barangays</div>
                </div>
                <div class="py-2 border-l border-white/10">
                    <div class="counter-value text-2xl md:text-3xl font-bold text-gold" data-target="380">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Sq Km Area</div>
                </div>
                <div class="py-2 border-l border-white/10">
                    <div class="counter-value text-2xl md:text-3xl font-bold text-gold" data-target="1937">0</div>
                    <div class="text-[11px] text-white/40 mt-1 uppercase tracking-wider">Year Founded</div>
                </div>
            </div>
        </div>
    </section>

    <!-- History Timeline -->
    <section class="bg-navy-light/20 py-14">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block text-xs font-bold text-royal uppercase tracking-[0.2em] bg-royal/5 px-4 py-1.5 rounded-full">Heritage</span>
                <h3 class="font-serif text-2xl md:text-3xl font-bold text-white mt-3">Our History</h3>
            </div>
            <div class="max-w-3xl mx-auto relative">
                <div class="absolute left-6 md:left-1/2 top-0 bottom-0 w-0.5 bg-royal/10 md:-translate-x-1/2"></div>
                <div class="space-y-8">
                    <!-- 1937 -->
                    <div class="relative flex flex-col md:flex-row items-start" data-aos="fade-up">
                        <div class="hidden md:block md:w-1/2 md:pr-10 md:text-right">
                            <div class="bg-navy-light/20 p-4 rounded-xl border border-navy-light/20 inline-block">
                                <h4 class="font-serif text-base font-bold text-white mb-1">Founded as Municipality</h4>
                                <p class="text-sm text-slate-400">Established under Zamboanga Province.</p>
                            </div>
                        </div>
                        <div class="absolute left-6 md:left-1/2 w-3.5 h-3.5 bg-royal rounded-full border-4 border-light shadow-glow z-10 -translate-x-1/2 mt-4"></div>
                        <div class="ml-14 md:ml-0 md:w-1/2 md:pl-10">
                            <span class="text-xs font-bold text-gold uppercase tracking-widest">1937</span>
                            <div class="md:hidden bg-navy-light/20 p-3 rounded-xl border border-navy-light/20 mt-1">
                                <h4 class="font-serif text-sm font-bold text-white mb-0.5">Founded as Municipality</h4>
                                <p class="text-xs text-slate-400">Established under Zamboanga Province.</p>
                            </div>
                        </div>
                    </div>
                    <!-- 1952 -->
                    <div class="relative flex flex-col md:flex-row items-start" data-aos="fade-up" data-aos-delay="50">
                        <div class="ml-14 md:ml-0 md:w-1/2 md:pr-10 md:text-right">
                            <span class="text-xs font-bold text-gold uppercase tracking-widest md:hidden">1952</span>
                            <div class="bg-navy-light/20 p-4 rounded-xl border border-navy-light/20 inline-block mt-1 md:mt-0">
                                <h4 class="font-serif text-base md:text-sm font-bold text-white mb-1">Chartered City</h4>
                                <p class="text-sm text-slate-400">Converted through Republic Act No. 791.</p>
                            </div>
                        </div>
                        <div class="absolute left-6 md:left-1/2 w-3.5 h-3.5 bg-gold rounded-full border-4 border-light shadow-gold z-10 -translate-x-1/2 mt-4"></div>
                        <div class="hidden md:block md:w-1/2 md:pl-10"><span class="text-xs font-bold text-gold uppercase tracking-widest">1952</span></div>
                    </div>
                    <!-- 2001 -->
                    <div class="relative flex flex-col md:flex-row items-start" data-aos="fade-up" data-aos-delay="100">
                        <div class="hidden md:block md:w-1/2 md:pr-10 md:text-right">
                            <div class="bg-navy-light/20 p-4 rounded-xl border border-navy-light/20 inline-block">
                                <h4 class="font-serif text-base font-bold text-white mb-1">Provincial Capital</h4>
                                <p class="text-sm text-slate-400">Capital of Zamboanga del Sur province.</p>
                            </div>
                        </div>
                        <div class="absolute left-6 md:left-1/2 w-3.5 h-3.5 bg-royal rounded-full border-4 border-light shadow-glow z-10 -translate-x-1/2 mt-4"></div>
                        <div class="ml-14 md:ml-0 md:w-1/2 md:pl-10">
                            <span class="text-xs font-bold text-gold uppercase tracking-widest">2001</span>
                            <div class="md:hidden bg-navy-light/20 p-3 rounded-xl border border-navy-light/20 mt-1">
                                <h4 class="font-serif text-sm font-bold text-white mb-0.5">Provincial Capital</h4>
                                <p class="text-xs text-slate-400">Capital of Zamboanga del Sur.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Today -->
                    <div class="relative flex flex-col md:flex-row items-start" data-aos="fade-up" data-aos-delay="150">
                        <div class="ml-14 md:ml-0 md:w-1/2 md:pr-10 md:text-right">
                            <span class="text-xs font-bold text-gold uppercase tracking-widest md:hidden">Today</span>
                            <div class="bg-navy-light/20 p-4 rounded-xl border border-navy-light/20 inline-block mt-1 md:mt-0">
                                <h4 class="font-serif text-base md:text-sm font-bold text-white mb-1">Tourism Hub</h4>
                                <p class="text-sm text-slate-400">Top destination in Western Mindanao.</p>
                            </div>
                        </div>
                        <div class="absolute left-6 md:left-1/2 w-3.5 h-3.5 bg-gold rounded-full border-4 border-light shadow-gold z-10 -translate-x-1/2 mt-4"></div>
                        <div class="hidden md:block md:w-1/2 md:pl-10"><span class="text-xs font-bold text-gold uppercase tracking-widest">Today</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="bg-navy-light/20 py-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_50%,rgba(30,58,95,0.3),transparent_60%)]"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <div class="bg-navy-light/30 p-6 rounded-2xl border border-navy-light/20" data-aos="fade-right">
                    <div class="w-10 h-10 bg-gold/20 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-eye text-gold text-sm"></i></div>
                    <h4 class="font-serif text-lg font-bold text-white mb-2">Our Vision</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">To establish Pagadian as a premier eco-tourism destination in Western Mindanao.</p>
                </div>
                <div class="bg-navy-light/30 p-6 rounded-2xl border border-navy-light/20" data-aos="fade-left">
                    <div class="w-10 h-10 bg-gold/20 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-bullseye text-gold text-sm"></i></div>
                    <h4 class="font-serif text-lg font-bold text-white mb-2">Our Mission</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Promote sustainable tourism through community engagement and digital innovation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Travel Essentials -->
    <section class="bg-navy-light/20 py-14">
        <div class="container mx-auto px-6">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block text-xs font-bold text-royal uppercase tracking-[0.2em] bg-royal/5 px-4 py-1.5 rounded-full"><i class="fas fa-compass mr-1"></i> Guide</span>
                <h3 class="font-serif text-2xl md:text-3xl font-bold text-white mt-3">Travel Essentials</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="50">
                <div class="card-glow bg-navy-light/20 rounded-2xl overflow-hidden hover:shadow-glow transition-all duration-500 group transform hover:-translate-y-1 border border-navy-light/20">
                    <div class="h-[200px] overflow-hidden relative">
                        <img src="<?php echo get_asset('guide_best_time', $assets); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy/60 to-transparent"></div>
                        <div class="absolute bottom-3 left-3"><div class="w-9 h-9 bg-gold rounded-lg flex items-center justify-center text-white shadow-gold text-sm"><i class="fas fa-sun"></i></div></div>
                    </div>
                    <div class="p-4">
                        <h5 class="font-serif text-base font-bold text-white mb-1">Best Time to Visit</h5>
                        <p class="text-slate-400 text-sm">Dec to May for perfect island weather.</p>
                    </div>
                </div>
                <div class="card-glow bg-navy-light/20 rounded-2xl overflow-hidden hover:shadow-glow transition-all duration-500 group transform hover:-translate-y-1 border border-navy-light/20">
                    <div class="h-[200px] overflow-hidden relative">
                        <img src="<?php echo get_asset('guide_food', $assets); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy/60 to-transparent"></div>
                        <div class="absolute bottom-3 left-3"><div class="w-9 h-9 bg-royal rounded-lg flex items-center justify-center text-white shadow-glow text-sm"><i class="fas fa-utensils"></i></div></div>
                    </div>
                    <div class="p-4">
                        <h5 class="font-serif text-base font-bold text-white mb-1">Culinary Delights</h5>
                        <p class="text-slate-400 text-sm">Fresh seafood and dried fish delicacies.</p>
                    </div>
                </div>
                <div class="card-glow bg-navy-light/20 rounded-2xl overflow-hidden hover:shadow-glow transition-all duration-500 group transform hover:-translate-y-1 border border-navy-light/20">
                    <div class="h-[200px] overflow-hidden relative">
                        <img src="<?php echo get_asset('guide_transport', $assets); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy/60 to-transparent"></div>
                        <div class="absolute bottom-3 left-3"><div class="w-9 h-9 bg-royal rounded-lg flex items-center justify-center text-white text-sm"><i class="fas fa-bus"></i></div></div>
                    </div>
                    <div class="p-4">
                        <h5 class="font-serif text-base font-bold text-white mb-1">Getting Around</h5>
                        <p class="text-slate-400 text-sm">Ride the famous inclined tricycle.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js?v=8.0"></script>
</body>
</html>