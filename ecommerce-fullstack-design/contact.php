<?php
// contact.php - Fixed form submission
session_start();
ob_start(); // Start output buffering
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Contact Us';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">Contact Us</h1>
                <p class="text-primary-200 mt-2">We'd love to hear from you!</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-primary-200">
                <a href="<?php echo SITE_URL; ?>/index.php" class="hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-white">Contact</span>
            </div>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div data-aos="fade-right">
                <div class="bg-white rounded-2xl shadow-sm border p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Send us a Message</h2>
                    <p class="text-gray-500 mb-6">Fill out the form below and we'll get back to you as soon as possible.</p>
                    
                    <div id="contactResult"></div>
                    
                    <form id="contactForm" method="POST" action="<?php echo SITE_URL; ?>/api/contact_submit.php">
                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Your Name *</label>
                                <input type="text" id="contactName" name="name" required 
                                       value="<?php echo isLoggedIn() ? h($_SESSION['user_name']) : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address *</label>
                                <input type="email" id="contactEmail" name="email" required
                                       value="<?php echo isLoggedIn() ? h($_SESSION['user_email']) : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject *</label>
                                <input type="text" id="contactSubject" name="subject" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Message *</label>
                                <textarea id="contactMessage" name="message" rows="5" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"></textarea>
                            </div>
                            <button type="submit" id="contactSubmitBtn" class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20">
                                <i class="fas fa-paper-plane mr-2"></i> Send Message
                            </button>
                        </div>
                    </form>

                    <?php if (isLoggedIn()): ?>
                    <!-- Previous Messages -->
                    <?php
                    try {
                        $stmt = db()->prepare("SELECT * FROM contacts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
                        $stmt->execute([$_SESSION['user_id']]);
                        $my_messages = $stmt->fetchAll();
                    } catch (Exception $e) {
                        $my_messages = [];
                    }
                    ?>
                    <?php if (count($my_messages) > 0): ?>
                    <div class="mt-10 pt-8 border-t">
                        <h3 class="font-bold text-gray-900 mb-4">Your Previous Messages</h3>
                        <div class="space-y-4">
                            <?php foreach ($my_messages as $msg): ?>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-medium text-gray-900"><?php echo h($msg['subject']); ?></span>
                                    <span class="text-xs px-2 py-1 rounded-full 
                                        <?php echo $msg['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($msg['status'] === 'replied' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'); ?>">
                                        <?php echo ucfirst($msg['status']); ?>
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600"><?php echo h(truncate($msg['message'], 100)); ?></p>
                                <p class="text-xs text-gray-400 mt-2"><?php echo timeAgo($msg['created_at']); ?></p>
                                
                                <?php
                                $replies = getContactReplies($msg['id']);
                                if (count($replies) > 0):
                                ?>
                                <div class="mt-3 pl-4 border-l-2 border-primary-200 space-y-2">
                                    <?php foreach ($replies as $reply): ?>
                                    <div class="bg-primary-50 rounded-lg p-3">
                                        <p class="text-xs text-primary-600 font-medium">Admin Reply:</p>
                                        <p class="text-sm text-gray-700"><?php echo h($reply['reply_message']); ?></p>
                                        <p class="text-xs text-gray-400 mt-1"><?php echo timeAgo($reply['created_at']); ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Info -->
            <div data-aos="fade-left">
                <div class="bg-white rounded-2xl shadow-sm border p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Address</h4>
                                <p class="text-gray-600"><?php echo SITE_ADDRESS; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Phone</h4>
                                <p class="text-gray-600"><?php echo SITE_PHONE; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Email</h4>
                                <p class="text-gray-600"><?php echo SITE_EMAIL; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Working Hours</h4>
                                <p class="text-gray-600">Monday - Saturday: 9:00 AM - 9:00 PM</p>
                                <p class="text-gray-600">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-primary-700 to-primary-600 rounded-2xl p-8 text-white">
                    <h3 class="text-xl font-bold mb-4">Need Immediate Help?</h3>
                    <p class="text-primary-100 mb-4">Our customer support team is available 24/7 to assist you with any questions or concerns.</p>
                    <a href="tel:<?php echo SITE_PHONE; ?>" class="inline-flex items-center gap-2 bg-white text-primary-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-100 transition">
                        <i class="fas fa-phone"></i> Call Us Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        var btn = $('#contactSubmitBtn');
        btn.prop('disabled', true).html('<span class="spinner inline-block"></span> Sending...');
        
        $.ajax({
            url: SITE_URL + '/api/contact_submit.php',
            type: 'POST',
            data: {
                name: $('#contactName').val(),
                email: $('#contactEmail').val(),
                subject: $('#contactSubject').val(),
                message: $('#contactMessage').val()
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#contactResult').html(
                        '<div class="bg-green-50 text-green-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">' +
                            '<i class="fas fa-check-circle"></i> ' + res.message +
                        '</div>'
                    );
                    $('#contactForm')[0].reset();
                    <?php if (isLoggedIn()): ?>
                    $('#contactName').val('<?php echo h($_SESSION['user_name']); ?>');
                    $('#contactEmail').val('<?php echo h($_SESSION['user_email']); ?>');
                    <?php endif; ?>
                    setTimeout(function() { 
                        $('#contactResult').fadeOut(500); 
                    }, 5000);
                } else {
                    $('#contactResult').html(
                        '<div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">' +
                            '<i class="fas fa-exclamation-circle"></i> ' + res.message +
                        '</div>'
                    );
                    setTimeout(function() { 
                        $('#contactResult').fadeOut(500); 
                    }, 5000);
                }
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-2"></i> Send Message');
            },
            error: function(xhr, status, error) {
                $('#contactResult').html(
                    '<div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">' +
                        '<i class="fas fa-exclamation-circle"></i> Something went wrong: ' + error +
                    '</div>'
                );
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-2"></i> Send Message');
                setTimeout(function() { 
                    $('#contactResult').fadeOut(500); 
                }, 5000);
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
</parameter>
</write_to_file>