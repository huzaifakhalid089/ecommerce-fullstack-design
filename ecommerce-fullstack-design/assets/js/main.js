// =============================================
// StyleShop - Professional eCommerce JavaScript
// =============================================

var SITE_URL = window.SITE_URL || '';

// Auto-detect SITE_URL if not set
if (!SITE_URL) {
    var protocol = window.location.protocol;
    var host = window.location.host;
    var pathname = window.location.pathname;
    var basePath = pathname.substring(0, pathname.indexOf('/', 1));
    if (basePath === '') basePath = '';
    SITE_URL = protocol + '//' + host + basePath;
}

$(document).ready(function() {

    // ====== AOS INIT ======
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 600, once: true });
    }

    // ====== MOBILE MENU ======
    $('#mobileMenuToggle').click(function() {
        $('#mobileMenu').removeClass('hidden').hide().fadeIn(200);
        $('body').css('overflow', 'hidden');
    });
    $('#mobileMenuClose, #mobileMenuOverlay').click(function() {
        $('#mobileMenu').fadeOut(200);
        $('body').css('overflow', '');
    });

    // ====== SEARCH BAR ======
    $('#searchToggle').click(function() {
        $('#searchBar').slideToggle(300);
        if (!$('#searchBar').hasClass('hidden')) {
            setTimeout(function() { $('#searchInput').focus(); }, 300);
        }
    });

    // ====== BACK TO TOP ======
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').addClass('show');
        } else {
            $('#backToTop').removeClass('show');
        }
    });
    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    // ====== HEADER SCROLL EFFECT ======
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('#mainHeader').addClass('shadow-md');
        } else {
            $('#mainHeader').removeClass('shadow-md');
        }
    });

    // ====== AUTO-HIDE ALERTS ======
    setTimeout(function() {
        $('.alert').fadeOut(500);
    }, 4000);

    // ====== TOAST NOTIFICATION SYSTEM ======
    window.showToast = function(type, message) {
        var config = {
            success: { bg: 'bg-gradient-to-r from-green-600 to-green-500', icon: 'fa-check-circle' },
            error: { bg: 'bg-gradient-to-r from-red-600 to-red-500', icon: 'fa-exclamation-circle' },
            info: { bg: 'bg-gradient-to-r from-blue-600 to-blue-500', icon: 'fa-info-circle' },
            warning: { bg: 'bg-gradient-to-r from-yellow-500 to-yellow-400', icon: 'fa-exclamation-triangle' }
        };
        var c = config[type] || config.info;
        
        var toast = $(
            '<div class="toast ' + c.bg + ' text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 min-w-[300px]" style="position:fixed;bottom:24px;right:24px;z-index:9999;animation:slideInRight 0.4s ease, fadeOut 0.4s ease 2.6s forwards;">' +
                '<i class="fas ' + c.icon + ' text-lg"></i>' +
                '<span class="flex-1 text-sm font-medium">' + message + '</span>' +
                '<button class="toast-close text-white/70 hover:text-white"><i class="fas fa-times"></i></button>' +
            '</div>'
        );
        
        // Remove existing toasts
        $('.toast').remove();
        
        $('body').append(toast);
        
        toast.find('.toast-close').click(function() {
            toast.remove();
        });
        
        setTimeout(function() {
            toast.remove();
        }, 3500);
    };

    // ====== ADD TO CART (AJAX) ======
    $(document).on('click', '.add-to-cart-btn', function(e) {
        e.preventDefault();
        var btn = $(this);
        var productId = btn.data('product-id');
        var quantity = btn.data('quantity') || 1;

        btn.prop('disabled', true);
        var originalHtml = btn.html();
        btn.html('<span class="spinner inline-block"></span>');

        $.ajax({
            url: SITE_URL + '/api/cart_add.php',
            type: 'POST',
            data: { product_id: productId, quantity: quantity },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#cartCount').text(res.cart_count).addClass('animate-bounce');
                    setTimeout(function() { $('#cartCount').removeClass('animate-bounce'); }, 500);
                    showToast('success', res.message || 'Added to cart! 🛒');
                    // Update cart count in mobile menu too
                    $('.mobile-cart-count').text(res.cart_count);
                } else {
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    } else {
                        showToast('error', res.message || 'Failed to add item.');
                    }
                }
            },
            error: function() {
                showToast('error', 'Something went wrong. Please try again.');
            },
            complete: function() {
                btn.prop('disabled', false);
                btn.html(originalHtml);
            }
        });
    });

    // ====== WISHLIST TOGGLE ======
    $(document).on('click', '.wishlist-toggle', function(e) {
        e.preventDefault();
        var btn = $(this);
        var productId = btn.data('product-id');

        $.ajax({
            url: SITE_URL + '/api/wishlist_toggle.php',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    if (res.action === 'added') {
                        btn.find('i').removeClass('far').addClass('fas text-red-500');
                        showToast('success', 'Added to wishlist ❤️');
                    } else {
                        btn.find('i').removeClass('fas text-red-500').addClass('far');
                        showToast('info', 'Removed from wishlist');
                    }
                } else if (res.redirect) {
                    window.location.href = res.redirect;
                }
            }
        });
    });

    // ====== CART QUANTITY UPDATE ======
    $(document).on('click', '.qty-update', function() {
        var btn = $(this);
        var cartId = btn.data('cart-id');
        var action = btn.data('action');
        var qtyInput = btn.closest('.qty-controls').find('.qty-value');
        var currentQty = parseInt(qtyInput.val());

        if (action === 'increase') {
            qtyInput.val(currentQty + 1);
        } else if (action === 'decrease' && currentQty > 1) {
            qtyInput.val(currentQty - 1);
        } else {
            return;
        }

        var newQty = parseInt(qtyInput.val());

        $.ajax({
            url: SITE_URL + '/api/cart_update.php',
            type: 'POST',
            data: { cart_id: cartId, quantity: newQty },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#cartCount').text(res.cart_count);
                    if (res.cart_total !== undefined) {
                        $('#cartTotal').text('$' + parseFloat(res.cart_total).toFixed(2));
                        $('#cartSubtotal').text('$' + parseFloat(res.cart_total).toFixed(2));
                        updateOrderSummary();
                    }
                    if (res.item_total !== undefined) {
                        btn.closest('.cart-item').find('.item-total').text('$' + parseFloat(res.item_total).toFixed(2));
                    }
                }
            }
        });
    });

    // ====== REMOVE FROM CART ======
    $(document).on('click', '.remove-from-cart', function() {
        var btn = $(this);
        var cartId = btn.data('cart-id');

        if (!confirm('Remove this item from your cart?')) return;

        $.ajax({
            url: SITE_URL + '/api/cart_remove.php',
            type: 'POST',
            data: { cart_id: cartId },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.closest('.cart-item').fadeOut(300, function() {
                        $(this).remove();
                        $('#cartCount').text(res.cart_count);
                        if (res.cart_total !== undefined) {
                            $('#cartTotal').text('$' + parseFloat(res.cart_total).toFixed(2));
                            $('#cartSubtotal').text('$' + parseFloat(res.cart_total).toFixed(2));
                            updateOrderSummary();
                        }
                        if ($('.cart-item').length === 0) {
                            location.reload();
                        }
                    });
                    showToast('success', 'Item removed from cart.');
                }
            }
        });
    });

    // ====== NEWSLETTER SUBSCRIPTION ======
    $('#newsletterForm').submit(function(e) {
        e.preventDefault();
        var email = $('#newsletterEmail').val();
        var btn = $(this).find('button');
        
        btn.prop('disabled', true).html('<span class="spinner inline-block"></span>');
        
        $.ajax({
            url: SITE_URL + '/api/newsletter.php',
            type: 'POST',
            data: { email: email },
            dataType: 'json',
            success: function(res) {
                var msg = $('#newsletterMsg');
                msg.removeClass('hidden');
                if (res.success) {
                    msg.html('<i class="fas fa-check-circle text-green-400 mr-1"></i> ' + res.message).addClass('text-green-300');
                    $('#newsletterEmail').val('');
                } else {
                    msg.html('<i class="fas fa-exclamation-circle text-yellow-400 mr-1"></i> ' + res.message).addClass('text-yellow-300');
                }
                setTimeout(function() { msg.fadeOut(); }, 3000);
            },
            complete: function() {
                btn.prop('disabled', false).html('Subscribe <i class="fas fa-paper-plane ml-2"></i>');
            }
        });
    });

    // ====== CATEGORY FILTER ======
    $(document).on('change', '#categoryFilter', function() {
        var category = $(this).val();
        var url = new URL(window.location.href);
        if (category) {
            url.searchParams.set('category', category);
        } else {
            url.searchParams.delete('category');
        }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    });

    // ====== PRODUCT QUANTITY CONTROLS ======
    $(document).on('click', '.qty-decrease', function() {
        var target = $('#' + $(this).data('target'));
        var val = parseInt(target.val());
        if (val > 1) target.val(val - 1);
        updateAddToCartQty();
    });
    $(document).on('click', '.qty-increase', function() {
        var target = $('#' + $(this).data('target'));
        var val = parseInt(target.val());
        var max = parseInt(target.attr('max'));
        if (val < max) target.val(val + 1);
        updateAddToCartQty();
    });
    function updateAddToCartQty() {
        var qty = parseInt($('#productQty').val());
        $('.add-to-cart-btn').data('quantity', qty);
    }

    // ====== ORDER SUMMARY UPDATE ======
    window.updateOrderSummary = function() {
        var subtotal = parseFloat($('#cartSubtotal').text().replace('$', '')) || 0;
        var shipping = subtotal > 50 ? 0 : 9.99;
        var tax = subtotal * 0.08;
        var total = subtotal + shipping + tax;
        
        $('#shippingCost').text(shipping > 0 ? '$' + shipping.toFixed(2) : 'Free');
        $('#taxAmount').text('$' + tax.toFixed(2));
        $('#cartTotal').text('$' + total.toFixed(2));
    };

    // ====== STAR RATING ======
    $(document).on('mouseenter', '.star-rating .star', function() {
        var val = $(this).data('value');
        $(this).closest('.star-rating').find('.star').each(function() {
            if ($(this).data('value') <= val) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
    });
    $(document).on('mouseleave', '.star-rating', function() {
        var rating = $(this).data('rating') || 0;
        $(this).find('.star').each(function() {
            if ($(this).data('value') <= rating) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
    });
    $(document).on('click', '.star-rating .star', function() {
        var val = $(this).data('value');
        var container = $(this).closest('.star-rating');
        container.data('rating', val);
        container.find('input[name="rating"]').val(val);
    });

    // ====== IMAGE ERROR HANDLER ======
    $('img').on('error', function() {
        var placeholder = $(this).closest('.product-img-placeholder');
        if (placeholder.length) {
            placeholder.html('<i class="fas fa-box text-4xl text-gray-400"></i>');
        } else {
            $(this).replaceWith('<div class="bg-gray-100 flex items-center justify-center h-full"><i class="fas fa-image text-gray-400 text-2xl"></i></div>');
        }
    });

    // ====== PASSWORD TOGGLE ======
    $(document).on('click', '.toggle-password', function() {
        var input = $('#' + $(this).data('target'));
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            $(this).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            $(this).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    console.log('StyleShop v2.0 - Professional eCommerce Platform');
});