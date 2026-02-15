<!-- Scroll Progress Bar -->
<div id="scroll-progress" style="width: 0%;"></div>

<nav class="navbar fixed top-0 left-0 w-full z-50 transition-all duration-500 py-5">
    <div class="container mx-auto px-6 flex justify-between items-center">
        <!-- Brand -->
        <a class="nav-brand font-serif font-black text-2xl md:text-3xl text-white transition-colors duration-300" href="index.php">
            Pagadian<span class="text-gold">.</span>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="nav-toggle lg:hidden text-white focus:outline-none transition-colors" type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
            <i class="fas fa-bars text-2xl"></i>
        </button>
        
        <!-- Desktop Menu -->
        <div class="hidden lg:flex lg:items-center lg:space-x-1">
            <?php 
                $current_page = basename($_SERVER['PHP_SELF']);
                $nav_items = [
                    'index.php' => 'Home',
                    'places.php' => 'Destinations',
                    'about.php' => 'About',
                    'contact.php' => 'Contact'
                ];

                foreach($nav_items as $url => $label):
                    $active_class = ($current_page == $url) ? 'active' : '';
            ?>
                <a class="nav-link-item text-sm font-semibold uppercase tracking-wider text-white/90 px-4 py-2 rounded-lg transition-all duration-300 <?php echo $active_class; ?>" href="<?php echo $url; ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
            
            <a class="ml-4 text-sm font-bold uppercase tracking-wider bg-gold text-navy px-6 py-2.5 rounded-full hover:bg-light hover:text-navy transition-all duration-300 shadow-gold" href="admin/index.php">
                <i class="fas fa-user-shield mr-1 text-xs"></i> Admin
            </a>
        </div>
        
        <!-- Mobile Menu -->
        <div class="lg:hidden hidden absolute top-full left-0 w-full bg-navy/95 backdrop-blur-xl shadow-2xl border-t border-white/5" id="mobileMenu">
           <ul class="flex flex-col p-6 space-y-2">
                <?php 
                    $nav_links = [
                        'index.php' => ['label' => 'Home', 'icon' => 'fas fa-home'],
                        'places.php' => ['label' => 'Destinations', 'icon' => 'fas fa-map-marked-alt'],
                        'about.php' => ['label' => 'About', 'icon' => 'fas fa-info-circle'],
                        'contact.php' => ['label' => 'Contact', 'icon' => 'fas fa-envelope']
                    ];

                    foreach($nav_links as $url => $data):
                        $is_active = ($current_page == $url);
                        $text_color = $is_active ? 'text-gold' : 'text-white/80';
                        $bg_color = $is_active ? 'bg-white/5' : '';
                ?>
                    <li><a class="block text-sm font-semibold uppercase tracking-wider <?php echo $text_color; ?> <?php echo $bg_color; ?> hover:text-gold hover:bg-white/5 px-4 py-3 rounded-xl transition-all" href="<?php echo $url; ?>"><i class="<?php echo $data['icon']; ?> mr-3 text-gold/60 w-5"></i><?php echo $data['label']; ?></a></li>
                <?php endforeach; ?>
                <li class="pt-2 border-t border-white/5">
                    <a class="block text-center bg-gold text-navy font-bold uppercase tracking-wider text-sm px-4 py-3 rounded-xl" href="admin/index.php">Admin Login</a>
                </li>
            </ul> 
        </div>
    </div>
</nav>

<!-- Mobile Bottom Navigation -->
<nav class="fixed bottom-0 inset-x-0 bg-navy/95 backdrop-blur-xl shadow-[0_-4px_20px_rgba(0,0,0,0.3)] border-t border-navy-light/30 flex justify-around items-center py-3 z-50 lg:hidden px-2">
    <a href="index.php" class="flex flex-col items-center gap-0.5 transition-colors duration-200 <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'text-royal' : 'text-slate-400 hover:text-royal'; ?>">
        <i class="fas fa-home text-lg"></i>
        <span class="text-[10px] font-semibold uppercase tracking-wider">Home</span>
    </a>
    <a href="places.php" class="flex flex-col items-center gap-0.5 transition-colors duration-200 <?php echo (basename($_SERVER['PHP_SELF']) == 'places.php') ? 'text-royal' : 'text-slate-400 hover:text-royal'; ?>">
        <i class="fas fa-compass text-lg"></i>
        <span class="text-[10px] font-semibold uppercase tracking-wider">Explore</span>
    </a>
    <a href="about.php" class="flex flex-col items-center gap-0.5 transition-colors duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'text-royal' : 'text-slate-400 hover:text-royal'; ?>">
        <i class="fas fa-info-circle text-lg"></i>
        <span class="text-[10px] font-semibold uppercase tracking-wider">About</span>
    </a>
    <a href="contact.php" class="flex flex-col items-center gap-0.5 transition-colors duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-royal' : 'text-slate-400 hover:text-royal'; ?>">
        <i class="fas fa-envelope text-lg"></i>
        <span class="text-[10px] font-semibold uppercase tracking-wider">Contact</span>
    </a>
</nav>