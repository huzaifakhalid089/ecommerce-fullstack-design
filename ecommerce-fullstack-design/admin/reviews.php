<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireAdmin();

$page_title = 'Manage Reviews';
include '../includes/header.php';

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'pending';

$sql = "SELECT r.*, u.full_name as user_name, p.name as product_name, p.image as product_image 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        JOIN products p ON r.product_id = p.id";
$params = [];

if (!empty($status_filter) && $status_filter !== 'all') {
    $sql .= " WHERE r.status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY r.created_at DESC";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Manage Reviews</h1>
            <p class="text-primary-200 mt-1">Approve or reject customer reviews</p>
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
            <a href="reviews.php?status=all" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'all' ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                All
            </a>
            <a href="reviews.php?status=pending" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Pending
            </a>
            <a href="reviews.php?status=approved" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Approved
            </a>
            <a href="reviews.php?status=rejected" class="px-4 py-2 rounded-xl text-sm font-medium transition <?php echo $status_filter === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50'; ?>">
                Rejected
            </a>
        </div>

        <?php if (count($reviews) > 0): ?>
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Product</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">User</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Rating</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Comment</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Date</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Status</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($reviews as $review): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-sm font-medium"><?php echo h($review['product_name']); ?></td>
                            <td class="p-4 text-sm"><?php echo h($review['user_name']); ?></td>
                            <td class="p-4 text-sm">
                                <div class="flex text-yellow-400 text-xs">
                                    <?php echo starsHtml($review['rating']); ?>
                                </div>
                            </td>
                            <td class="p-4 text-sm max-w-xs">
                                <p class="truncate"><?php echo h($review['comment']); ?></p>
                            </td>
                            <td class="p-4 text-sm text-gray-500"><?php echo date('M j, Y', strtotime($review['created_at'])); ?></td>
                            <td class="p-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    <?php echo $review['status'] === 'approved' ? 'bg-green-100 text-green-700' : ($review['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                    <?php echo ucfirst($review['status']); ?>
                                </span>
                            </td>
                            <td class="p-4 text-sm">
                                <?php if ($review['status'] !== 'approved'): ?>
                                <button class="approve-review-btn bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200 transition text-xs font-medium mr-1" data-review-id="<?php echo $review['id']; ?>" data-action="approved">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <?php endif; ?>
                                <?php if ($review['status'] !== 'rejected'): ?>
                                <button class="reject-review-btn bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition text-xs font-medium" data-review-id="<?php echo $review['id']; ?>" data-action="rejected">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-star text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-600 mb-2">No reviews found</h3>
            <p class="text-gray-500"><?php echo $status_filter === 'pending' ? 'No pending reviews to moderate.' : 'No reviews yet.'; ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
$(document).ready(function() {
    $('.approve-review-btn, .reject-review-btn').click(function() {
        var btn = $(this);
        var reviewId = btn.data('review-id');
        var action = btn.data('action');
        
        btn.prop('disabled', true).html('<span class="spinner inline-block" style="width:16px;height:16px;"></span>');
        
        $.ajax({
            url: SITE_URL + '/api/approve_review.php',
            type: 'POST',
            data: {
                review_id: reviewId,
                action: action
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    showToast('success', res.message);
                    setTimeout(function() { location.reload(); }, 1000);
                } else {
                    showToast('error', res.message);
                    btn.prop('disabled', false).text(action === 'approved' ? 'Approve' : 'Reject');
                }
            },
            error: function() {
                showToast('error', 'Something went wrong.');
                btn.prop('disabled', false).text(action === 'approved' ? 'Approve' : 'Reject');
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>