<?php
// admin/contacts.php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check admin access
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/index.php');
    exit();
}

$page_title = 'Manage Contacts';
include '../includes/header.php';

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$contacts = [];

try {
    $contacts = getContacts($status_filter);
} catch (Exception $e) {
    $error = 'Error loading contacts: ' . $e->getMessage();
}
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Contact Messages</h1>
            <p class="text-primary-200 mt-1">Manage customer inquiries</p>
        </div>
        <a href="index.php" class="bg-white text-primary-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Dashboard
        </a>
    </div>
</div>

<section class="py-8">
    <div class="container mx-auto px-4">
        <!-- Status Filters -->
        <div class="flex flex-wrap gap-2 mb-6">
            <a href="contacts.php" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo empty($status_filter) ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                All
            </a>
            <a href="contacts.php?status=pending" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Pending
            </a>
            <a href="contacts.php?status=replied" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'replied' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Replied
            </a>
            <a href="contacts.php?status=closed" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'closed' ? 'bg-gray-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Closed
            </a>
        </div>

        <?php if (isset($error)): ?>
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <?php if (isset($contacts) && count($contacts) > 0): ?>
        <div class="space-y-4">
            <?php foreach ($contacts as $contact): ?>
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" data-aos="fade-up">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="font-bold text-primary-600"><?php echo strtoupper(substr($contact['name'], 0, 1)); ?></span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900"><?php echo h($contact['name']); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo h($contact['email']); ?></p>
                                </div>
                            </div>
                            <h4 class="font-bold text-gray-900 mt-3"><?php echo h($contact['subject']); ?></h4>
                            <p class="text-gray-600 mt-2"><?php echo nl2br(h($contact['message'])); ?></p>
                            <p class="text-xs text-gray-400 mt-3"><?php echo timeAgo($contact['created_at']); ?></p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                <?php echo $contact['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($contact['status'] === 'replied' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'); ?>">
                                <?php echo ucfirst($contact['status']); ?>
                            </span>
                            <?php if ($contact['user_id']): ?>
                            <span class="text-xs text-gray-400">User #<?php echo $contact['user_id']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Show previous replies -->
                    <?php
                    $replies = getContactReplies($contact['id']);
                    if (count($replies) > 0):
                    ?>
                    <div class="mt-4 pl-6 border-l-2 border-primary-200 space-y-3">
                        <?php foreach ($replies as $reply): ?>
                        <div class="bg-primary-50 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-primary-700">
                                    <i class="fas fa-reply mr-1"></i> Admin Reply
                                </span>
                                <span class="text-xs text-gray-400"><?php echo timeAgo($reply['created_at']); ?></span>
                            </div>
                            <p class="text-sm text-gray-700"><?php echo nl2br(h($reply['reply_message'])); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Reply Form -->
                    <?php if ($contact['status'] !== 'closed'): ?>
                    <div class="mt-4 pt-4 border-t">
                        <form class="contact-reply-form" data-contact-id="<?php echo $contact['id']; ?>">
                            <div class="flex gap-3">
                                <textarea name="reply_message" rows="2" placeholder="Type your reply..." required
                                          class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none text-sm"></textarea>
                                <button type="submit" class="bg-primary-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-primary-700 transition self-end whitespace-nowrap">
                                    <i class="fas fa-paper-plane mr-1"></i> Reply
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-600 mb-2">No contact messages</h3>
            <p class="text-gray-500">No messages found<?php echo $status_filter ? ' with status "' . h($status_filter) . '"' : ''; ?>.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
$(document).ready(function() {
    $('.contact-reply-form').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var contactId = form.data('contact-id');
        var replyMessage = form.find('textarea[name="reply_message"]').val();
        var btn = form.find('button[type="submit"]');
        
        btn.prop('disabled', true).html('<span class="spinner inline-block"></span>');
        
        $.ajax({
            url: SITE_URL + '/api/contact_reply.php',
            type: 'POST',
            data: {
                contact_id: contactId,
                reply_message: replyMessage
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    showToast('success', 'Reply sent successfully!');
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    showToast('error', res.message || 'Failed to send reply');
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Reply');
                }
            },
            error: function(xhr, status, error) {
                showToast('error', 'Something went wrong: ' + error);
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Reply');
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>