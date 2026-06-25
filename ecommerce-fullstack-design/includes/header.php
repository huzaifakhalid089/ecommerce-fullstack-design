<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="StyleShop - Premium Fashion & Lifestyle eCommerce Store. Shop the latest trends in clothing, shoes, accessories, and electronics.">
    <meta name="keywords" content="ecommerce, fashion, clothing, shoes, accessories, electronics, online shopping">
    <meta name="author" content="StyleShop">
    <meta property="og:title" content="<?php echo isset($page_title) ? h($page_title) . ' | ' : ''; ?><?php echo SITE_NAME; ?>">
    <meta property="og:description" content="Premium Fashion & Lifestyle - Shop the latest trends">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛍️</text></svg>">
    
    <title><?php echo isset($page_title) ? h($page_title) . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81', 950: '#1e1b4b'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'bounce-slow': 'bounce 3s infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { transform: 'translateY(20px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } },
                        slideDown: { '0%': { transform: 'translateY(-10px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
var SITE_URL = '<?php echo SITE_URL; ?>';
var SITE_NAME = '<?php echo SITE_NAME; ?>';
</script>
</head>
<body class="bg-gray-50 font-sans antialiased">

<!-- ====== TOP ANNOUNCEMENT BAR ====== -->
<div class="bg-gradient-to-r from-primary-700 via-primary-600 to-primary-800 text-white text-sm relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-white rounded-full"></div>
        <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-white rounded-full"></div>
    </div>
    <div class="container mx-auto px-4 py-2.5 flex flex-wrap justify-between items-center relative z-10">
        <div class="flex items-center gap-4 text-xs md:text-sm">
            <span class="hidden sm:inline-flex items-center"><i class="fas fa-truck mr-1.5 text-primary-200"></i>Free Shipping over $50</span>
            <span class="hidden md:inline-flex items-center"><i class="fas fa-rotate-left mr-1.5 text-primary-200"></i>30-Day Returns</span>
            <span class="inline-flex items-center"><i class="fas fa-headset mr-1.5 text-primary-200"></i>24/7 Support</span>
        </div>
        <div class="flex items-center gap-3 text-xs md:text-sm">
            <?php if (isLoggedIn()): ?>
                <span class="hidden sm:inline">Welcome, <strong><?php echo h($_SESSION['user_name']); ?></strong></span>
                <?php if (isAdmin()): ?>
                    <a href="<?php echo SITE_URL; ?>/admin/index.php" class="hover:text-primary-200 transition inline-flex items-center">
                        <i class="fas fa-cog mr-1"></i><span class="hidden sm:inline">Admin</span>
                    </a>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/orders.php" class="hover:text-primary-200 transition inline-flex items-center">
                    <i class="fas fa-receipt mr-1"></i><span class="hidden sm:inline">Orders</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/profile.php" class="hover:text-primary-200 transition inline-flex items-center">
                    <i class="fas fa-user mr-1"></i><span class="hidden sm:inline">Profile</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="hover:text-primary-200 transition inline-flex items-center">
                    <i class="fas fa-sign-out-alt mr-1"></i><span class="hidden sm:inline">Logout</span>
                </a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/login.php" class="hover:text-primary-200 transition inline-flex items-center">
                    <i class="fas fa-user mr-1"></i>Login
                </a>
                <a href="<?php echo SITE_URL; ?>/signup.php" class="hover:text-primary-200 transition inline-flex items-center bg-white/10 px-3 py-1 rounded-full">
                    <i class="fas fa-user-plus mr-1"></i>Sign Up
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ====== MAIN HEADER ====== -->
<header class="bg-white shadow-sm sticky top-0 z-50 transition-all duration-300" id="mainHeader">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16 md:h-20">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>/index.php" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                    <i class="fas fa-store text-white text-lg"></i>
                </div>
                <div class="hidden sm:block">
                    <span class="text-xl font-bold text-gray-900"><?php echo SITE_NAME; ?></span>
                    <span class="text-xs text-gray-500 block -mt-1"><?php echo SITE_TAGLINE; ?></span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="<?php echo SITE_URL; ?>/index.php" class="px-4 py-2 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg font-medium transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'text-primary-600 bg-primary-50' : ''; ?>">
                    <i class="fas fa-home mr-1.5"></i>Home
                </a>
                <a href="<?php echo SITE_URL; ?>/shop.php" class="px-4 py-2 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg font-medium transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'shop.php' ? 'text-primary-600 bg-primary-50' : ''; ?>">
                    <i class="fas fa-store mr-1.5"></i>Shop
                </a>
                
                <!-- Categories Dropdown -->
                <div class="relative group">
                    <button class="px-4 py-2 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg font-medium transition-all inline-flex items-center">
                        <i class="fas fa-th-large mr-1.5"></i>Categories
                        <i class="fas fa-chevron-down ml-1.5 text-xs"></i>
                    </button>
                    <div class="absolute top-full left-0 mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="p-2">
                            <?php $navCats = getCategoriesWithCount(); ?>
                            <?php foreach ($navCats as $navCat): ?>
                            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($navCat['category']); ?>" 
                               class="flex items-center justify-between px-4 py-2.5 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all">
                                <span><?php echo h($navCat['category']); ?></span>
                                <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full"><?php echo $navCat['count']; ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <a href="<?php echo SITE_URL; ?>/contact.php" class="px-4 py-2 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg font-medium transition-all <?php echo basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'text-primary-600 bg-primary-50' : ''; ?>">
                    <i class="fas fa-envelope mr-1.5"></i>Contact
                </a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                <!-- Search -->
                <button id="searchToggle" class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all" title="Search">
                    <i class="fas fa-search"></i>
                </button>
                
                <!-- Wishlist -->
                <a href="<?php echo SITE_URL; ?>/wishlist.php" class="relative w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all" title="Wishlist">
                    <i class="far fa-heart"></i>
                    <?php if (isLoggedIn() && getWishlistCount() > 0): ?>
                    <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 shadow-lg">
                        <?php echo getWishlistCount(); ?>
                    </span>
                    <?php endif; ?>
                </a>
                
                <!-- Notifications -->
                <?php if (isLoggedIn()): ?>
                <div class="relative notification-dropdown">
                    <button id="notificationToggle" class="w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all relative" title="Notifications">
                        <i class="fas fa-bell"></i>
                        <span id="notifCount" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 shadow-lg">0</span>
                    </button>
                    <div id="notificationDropdown" class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 hidden z-50">
                        <div class="p-4 border-b flex items-center justify-between">
                            <h4 class="font-bold text-gray-900 text-sm">Notifications</h4>
                            <button id="markAllRead" class="text-xs text-primary-600 hover:underline">Mark all read</button>
                        </div>
                        <div id="notificationList" class="max-h-80 overflow-y-auto">
                            <div class="p-4 text-center text-gray-400 text-sm">Loading...</div>
                        </div>
                        <div class="p-3 border-t text-center">
                            <a href="<?php echo SITE_URL; ?>/orders.php" class="text-xs text-primary-600 hover:underline">View All</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Cart -->
                <a href="<?php echo SITE_URL; ?>/cart.php" class="relative w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all group" title="Cart">
                    <i class="fas fa-shopping-bag text-lg"></i>
                    <span id="cartCount" class="absolute -top-0.5 -right-0.5 bg-primary-600 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 shadow-lg">
                        <?php echo getCartCount(); ?>
                    </span>
                </a>

                <!-- Mobile Menu Toggle -->
                <button id="mobileMenuToggle" class="lg:hidden w-10 h-10 flex items-center justify-center text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Search Bar Overlay -->
    <div id="searchBar" class="hidden border-t border-gray-100 bg-white">
        <div class="container mx-auto px-4 py-4">
            <form action="<?php echo SITE_URL; ?>/shop.php" method="GET" class="relative max-w-2xl mx-auto">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" placeholder="Search products, categories, brands..." 
                       class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm"
                       autocomplete="off" id="searchInput">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-primary-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                    Search
                </button>
            </form>
            <!-- Quick Suggestions -->
            <div class="max-w-2xl mx-auto mt-3 flex flex-wrap gap-2 text-xs text-gray-500">
                <span class="text-gray-400">Popular:</span>
                <a href="<?php echo SITE_URL; ?>/shop.php?search=shoes" class="hover:text-primary-600 transition">Shoes</a>
                <a href="<?php echo SITE_URL; ?>/shop.php?search=wireless" class="hover:text-primary-600 transition">Wireless</a>
                <a href="<?php echo SITE_URL; ?>/shop.php?search=jacket" class="hover:text-primary-600 transition">Jacket</a>
                <a href="<?php echo SITE_URL; ?>/shop.php?search=backpack" class="hover:text-primary-600 transition">Backpack</a>
            </div>
        </div>
    </div>
</header>

<!-- ====== MOBILE MENU ====== -->
<div id="mobileMenu" class="hidden fixed inset-0 z-50 lg:hidden">
    <div class="absolute inset-0 bg-black/50" id="mobileMenuOverlay"></div>
    <div class="absolute right-0 top-0 h-full w-80 max-w-full bg-white shadow-2xl">
        <div class="flex items-center justify-between p-4 border-b">
            <span class="font-bold text-lg">Menu</span>
            <button id="mobileMenuClose" class="w-10 h-10 flex items-center justify-center hover:bg-gray-100 rounded-xl">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-4 space-y-1 overflow-y-auto h-[calc(100%-65px)]">
            <a href="<?php echo SITE_URL; ?>/index.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-home mr-3 w-5 text-center"></i>Home
            </a>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-store mr-3 w-5 text-center"></i>Shop All
            </a>
            <div class="border-t my-2"></div>
            <p class="px-4 text-xs text-gray-400 uppercase tracking-wider font-semibold">Categories</p>
            <?php foreach ($navCats ?? getCategoriesWithCount() as $navCat): ?>
            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($navCat['category']); ?>" 
               class="flex items-center justify-between px-4 py-2.5 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                <span><i class="fas fa-chevron-right mr-3 text-xs text-gray-400"></i><?php echo h($navCat['category']); ?></span>
                <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full"><?php echo $navCat['count']; ?></span>
            </a>
            <?php endforeach; ?>
            <div class="border-t my-2"></div>
            <a href="<?php echo SITE_URL; ?>/cart.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-shopping-bag mr-3 w-5 text-center"></i>Cart
                <span class="bg-primary-600 text-white text-xs px-2 py-0.5 rounded-full ml-2"><?php echo getCartCount(); ?></span>
            </a>
            <a href="<?php echo SITE_URL; ?>/wishlist.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="far fa-heart mr-3 w-5 text-center"></i>Wishlist
            </a>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-envelope mr-3 w-5 text-center"></i>Contact
            </a>
            <?php if (isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/orders.php" class="block px-4 py-3 text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-receipt mr-3 w-5 text-center"></i>My Orders
            </a>
            <?php if (isAdmin()): ?>
            <a href="<?php echo SITE_URL; ?>/admin/index.php" class="block px-4 py-3 text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-cog mr-3 w-5 text-center"></i>Admin Panel
            </a>
            <?php endif; ?>
            <a href="<?php echo SITE_URL; ?>/logout.php" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl font-medium transition-all">
                <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>Logout
            </a>
            <?php else: ?>
            <div class="border-t my-2"></div>
            <a href="<?php echo SITE_URL; ?>/login.php" class="block px-4 py-3 text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-sign-in-alt mr-3 w-5 text-center"></i>Login
            </a>
            <a href="<?php echo SITE_URL; ?>/signup.php" class="block px-4 py-3 text-primary-600 hover:bg-primary-50 rounded-xl font-medium transition-all">
                <i class="fas fa-user-plus mr-3 w-5 text-center"></i>Sign Up
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ====== NOTIFICATION DROPDOWN SCRIPT ====== -->
<?php if (isLoggedIn()): ?>
<script>
$(document).ready(function() {
    function loadNotifications() {
        $.ajax({
            url: SITE_URL + '/api/notifications.php?action=list',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    var list = $('#notificationList');
                    list.empty();
                    
                    if (res.unread_count > 0) {
                        $('#notifCount').text(res.unread_count).show();
                    } else {
                        $('#notifCount').hide();
                    }
                    
                    if (res.notifications.length === 0) {
                        list.html('<div class="p-6 text-center text-gray-400 text-sm"><i class="fas fa-bell-slash text-2xl mb-2 block"></i>No notifications</div>');
                    } else {
                        var html = '';
                        $.each(res.notifications, function(i, notif) {
                            var bgClass = notif.is_read ? '' : 'bg-primary-50/50';
                            var link = notif.link || '#';
                            // Fix relative URLs
                            if (link && link.startsWith('/')) {
                                link = SITE_URL + link;
                            }
                            html += '<a href="' + link + '" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 ' + bgClass + '">' +
                                        '<div class="flex items-start gap-3">' +
                                            '<div class="mt-0.5">' +
                                                (notif.is_read ? '<i class="far fa-circle text-gray-300 text-xs"></i>' : '<i class="fas fa-circle text-primary-500 text-xs"></i>') +
                                            '</div>' +
                                            '<div class="flex-1 min-w-0">' +
                                                '<p class="text-sm font-medium text-gray-900">' + notif.title + '</p>' +
                                                '<p class="text-xs text-gray-500 truncate">' + notif.message + '</p>' +
                                                '<p class="text-xs text-gray-400 mt-1">' + timeAgo(notif.created_at) + '</p>' +
                                            '</div>' +
                                        '</div>' +
                                    '</a>';
                        });
                        list.html(html);
                    }
                }
            },
            error: function() {
                $('#notificationList').html('<div class="p-6 text-center text-gray-400 text-sm"><i class="fas fa-exclamation-circle text-2xl mb-2 block"></i>Could not load notifications</div>');
            }
        });
    }
    
    // Toggle notification dropdown
    $('#notificationToggle').click(function(e) {
        e.stopPropagation();
        $('#notificationDropdown').toggleClass('hidden');
        if (!$('#notificationDropdown').hasClass('hidden')) {
            loadNotifications();
        }
    });
    
    // Close dropdown when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.notification-dropdown').length) {
            $('#notificationDropdown').addClass('hidden');
        }
    });
    
    // Mark all as read
    $('#markAllRead').click(function(e) {
        e.preventDefault();
        $.ajax({
            url: SITE_URL + '/api/notifications.php?action=mark_all_read',
            type: 'GET',
            dataType: 'json',
            success: function() {
                $('#notifCount').hide();
                loadNotifications();
            }
        });
    });
    
    // Initial load
    if ($('#notificationList').length) {
        loadNotifications();
    }
    // Refresh every 30 seconds
    setInterval(function() {
        if (!$('#notificationDropdown').hasClass('hidden')) {
            loadNotifications();
        }
        // Update count badge even when dropdown is closed
        $.ajax({
            url: SITE_URL + '/api/notifications.php?action=count',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success && res.count > 0) {
                    $('#notifCount').text(res.count).show();
                } else {
                    $('#notifCount').hide();
                }
            }
        });
    }, 30000);
    
    // Helper function for time ago
    window.timeAgo = function(datetime) {
        var timestamp = new Date(datetime).getTime() / 1000;
        var now = Math.floor(Date.now() / 1000);
        var diff = now - timestamp;
        var intervals = {
            31536000: 'year', 2592000: 'month', 604800: 'week',
            86400: 'day', 3600: 'hour', 60: 'minute', 1: 'second'
        };
        for (var seconds in intervals) {
            var count = Math.floor(diff / seconds);
            if (count >= 1) {
                return count + ' ' + intervals[seconds] + (count > 1 ? 's' : '') + ' ago';
            }
        }
        return 'just now';
    };
});
</script>
<?php endif; ?>

<!-- ====== MAIN CONTENT ====== -->
<main class="min-h-screen">