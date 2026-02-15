<?php
require_once 'config/config.php';
require_once 'PHPMailer-7.0.0/src/Exception.php';
require_once 'PHPMailer-7.0.0/src/PHPMailer.php';
require_once 'PHPMailer-7.0.0/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        $mail->setFrom(SMTP_FROM, $name);
        $mail->addAddress(SMTP_FROM);
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Inquiry: " . $subject;
        $mail->Body = "Name: $name<br>Email: $email<br>Message:<br>$message";

        $mail->send();
        $msg = "<div class='bg-green-50 border border-green-200 text-green-700 p-3 mb-5 rounded-xl flex items-center text-sm'><i class='fas fa-check-circle mr-2 text-green-500'></i>Message sent!</div>";
    } catch (Exception $e) {
        $msg = "<div class='bg-red-50 border border-red-200 text-red-700 p-3 mb-5 rounded-xl flex items-center text-sm'><i class='fas fa-exclamation-circle mr-2 text-red-500'></i>Error: {$mail->ErrorInfo}</div>";
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

    <!-- Compact Header -->
    <header class="bg-navy pt-24 pb-10 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-light/40 to-navy"></div>
        <div class="absolute -right-20 -bottom-20 w-60 h-60 bg-royal/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="container mx-auto px-6 text-center relative z-10" data-aos="fade-down">
            <h1 class="font-serif text-3xl md:text-4xl font-bold text-white mb-2">Get in Touch</h1>
            <p class="text-sm text-white/40 max-w-md mx-auto">Questions or travel stories? We'd love to hear from you.</p>
        </div>
    </header>

    <div class="bg-navy-light/20">
        <div class="container mx-auto px-4 sm:px-6 py-8 sm:py-12 pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Contact Form -->
                <div class="lg:col-span-2" data-aos="fade-up">
                    <?php echo $msg; ?>
                    <div class="bg-navy-light/20 p-4 sm:p-6 md:p-8 rounded-2xl border border-navy-light/20">
                        <h3 class="font-serif text-lg font-bold text-white mb-1">Send a Message</h3>
                        <p class="text-slate-400 text-xs mb-6">We typically respond within 24 hours.</p>
                        
                        <form method="POST">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-white uppercase tracking-widest mb-1.5">Name</label>
                                    <input type="text" name="name" class="w-full bg-navy-light/10 border border-navy-light/20 rounded-xl p-3 focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none transition-all placeholder-slate-400 text-sm text-white" placeholder="Your Name" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-white uppercase tracking-widest mb-1.5">Email</label>
                                    <input type="email" name="email" class="w-full bg-navy-light/10 border border-navy-light/20 rounded-xl p-3 focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none transition-all placeholder-slate-400 text-sm text-white" placeholder="your@email.com" required>
                                </div>
                                <div class="col-span-full">
                                    <label class="block text-[10px] font-bold text-white uppercase tracking-widest mb-1.5">Subject</label>
                                    <input type="text" name="subject" class="w-full bg-navy-light/10 border border-navy-light/20 rounded-xl p-3 focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none transition-all placeholder-slate-400 text-sm text-white" placeholder="What is this about?" required>
                                </div>
                                <div class="col-span-full">
                                    <label class="block text-[10px] font-bold text-white uppercase tracking-widest mb-1.5">Message</label>
                                    <textarea name="message" class="w-full bg-navy-light/10 border border-navy-light/20 rounded-xl p-3 focus:ring-2 focus:ring-royal/20 focus:border-royal outline-none transition-all placeholder-slate-400 h-32 resize-none text-sm text-white" placeholder="How can we help?" required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="w-full sm:w-auto bg-gold text-white px-8 py-3 rounded-full font-bold uppercase tracking-widest text-sm hover:bg-royal hover:text-white transition-all shadow-gold">
                                <i class="fas fa-paper-plane mr-2"></i> Send
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Info Sidebar -->
                <div data-aos="fade-left" data-aos-delay="100">
                    <div class="space-y-5">
                        <div class="bg-navy-light/20 p-5 rounded-2xl border border-navy-light/20">
                            <h5 class="font-sans text-[10px] font-bold text-white uppercase tracking-widest mb-4 flex items-center">
                                <i class="fas fa-building text-royal mr-2"></i> Tourism Office
                            </h5>
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-royal mr-2.5 text-xs"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Address</div>
                                        <div class="text-white text-sm">City Hall, Rizal Ave, Pagadian 7016</div>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-royal/10 flex items-center justify-center text-royal mr-2.5 text-xs"><i class="fas fa-phone-alt"></i></div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Phone</div>
                                        <div class="text-white text-sm">(062) 214-1234</div>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-gold/10 flex items-center justify-center text-gold mr-2.5 text-xs"><i class="fas fa-envelope"></i></div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Email</div>
                                        <div class="text-white text-sm break-all">tourism@pagadian.gov.ph</div>
                                    </div>
                                </div>
                            </div>

                            <div class="my-4 border-t border-navy-light/20"></div>

                            <h6 class="text-[10px] font-bold text-white uppercase tracking-widest mb-2 flex items-center"><i class="far fa-clock text-royal mr-2"></i>Hours</h6>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between"><span class="text-slate-400">Mon–Fri</span><span class="font-medium text-white">8AM – 5PM</span></div>
                                <div class="flex justify-between"><span class="text-slate-400">Saturday</span><span class="font-medium text-white">8AM – 12PM</span></div>
                                <div class="flex justify-between"><span class="text-slate-400">Sunday</span><span class="font-medium text-red-400">Closed</span></div>
                            </div>
                        </div>

                        <div class="bg-navy-light/20 p-3 rounded-2xl border border-navy-light/20">
                            <div id="office-map" class="h-[180px] rounded-xl overflow-hidden"></div>
                        </div>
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
        const map = L.map('office-map', { zoomControl: false, scrollWheelZoom: false }).setView([7.8257, 123.4370], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([7.8257, 123.4370]).addTo(map).bindPopup('<b>Tourism Office</b><br>City Hall');
    </script>
</body>
</html>