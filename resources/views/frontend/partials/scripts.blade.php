<script>
// ==================== CART HELPERS ====================
function updateCartBadge(count) {
    $('#cartCount').text(count).toggleClass('d-none', count === 0);
}

function restoreCartSession(callback) {
    var stored = localStorage.getItem('cart_session_id');
    if (stored) {
        $.ajax({
            url: '{{ route("cart.restore-session") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                session_id: stored
            },
            success: function (res) {
                if (res.count !== undefined) updateCartBadge(res.count);
                if (callback) callback();
            },
            error: function () {
                localStorage.removeItem('cart_session_id');
                if (callback) callback();
            }
        });
    } else {
        if (callback) callback();
    }
}

function fetchCartCount() {
    $.ajax({
        url: '{{ route("cart.count") }}',
        method: 'GET',
        success: function (res) {
            if (res.count !== undefined) updateCartBadge(res.count);
        }
    });
}

// ==================== COMPARE HELPERS ====================
function getCompareList() {
    return JSON.parse(localStorage.getItem('compare_list') || '[]');
}

function setCompareList(list) {
    localStorage.setItem('compare_list', JSON.stringify(list));
}

function updateCompareCount() {
    var list = getCompareList();
    var count = list.length;
    $('#compareCount').text(count).toggleClass('d-none', count === 0);
}

$(function () {
    restoreCartSession(fetchCartCount);

    // ==================== SEARCH SUGGESTIONS ====================
    var searchTimer;
    var $searchInput = $('.search-input');

    $searchInput.on('input', function () {
        var $input = $(this);
        var $container = $input.closest('.input-group, .position-relative');
        var $suggestions = $container.find('.search-suggestions');
        var query = $input.val().trim();

        clearTimeout(searchTimer);

        if (query.length < 2) {
            $suggestions.hide();
            return;
        }

        searchTimer = setTimeout(function () {
            $.ajax({
                url: '{{ route("search.suggestions") }}',
                method: 'GET',
                data: { q: query },
                success: function (res) {
                    var html = '';
                    if (res.categories.length) {
                        html += '<h6 class="dropdown-header text-primary small">Categories</h6>';
                        res.categories.forEach(function (c) {
                            html += '<a class="dropdown-item small" href="' + c.url + '"><i class="fas fa-folder me-2 text-muted"></i>' + escapeHtml(c.name) + '</a>';
                        });
                    }
                    if (res.products.length) {
                        html += '<h6 class="dropdown-header text-primary small">Products</h6>';
                        res.products.forEach(function (p) {
                            html += '<a class="dropdown-item small d-flex align-items-center gap-2" href="' + p.url + '">' +
                                '<img src="' + p.image + '" style="width:32px;height:32px;object-fit:cover;" class="rounded">' +
                                '<div class="flex-grow-1"><div class="fw-semibold">' + escapeHtml(p.name) + '</div><small class="text-muted">$' + parseFloat(p.price).toFixed(2) + '</small></div>' +
                                '</a>';
                        });
                    }
                    if (!html) {
                        html = '<div class="dropdown-item small text-muted">No suggestions found</div>';
                    }
                    $suggestions.html(html).show();
                },
                error: function () {
                    $suggestions.hide();
                }
            });
        }, 300);
    });

    $searchInput.on('blur', function () {
        var $input = $(this);
        setTimeout(function () {
            $input.closest('.input-group, .position-relative').find('.search-suggestions').hide();
        }, 200);
    });

    $searchInput.on('focus', function () {
        var $input = $(this);
        var $container = $input.closest('.input-group, .position-relative');
        var $suggestions = $container.find('.search-suggestions');
        if ($input.val().trim().length >= 2 && $suggestions.children().length) {
            $suggestions.show();
        }
    });

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // ==================== WISHLIST ====================
    $(document).on('click', '.add-to-wishlist', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var btn = $(this);
        var productId = btn.data('product-id');
        var url = '{{ route("customer.wishlist.toggle", ":id") }}'.replace(':id', productId);

        $.ajax({
            url: url,
            method: 'POST',
            success: function (res) {
                if (res.status === 'added') {
                    btn.find('i').removeClass('far').addClass('fas');
                    toastSuccess(res.message || 'Added to wishlist');
                } else {
                    btn.find('i').removeClass('fas').addClass('far');
                    toastSuccess(res.message || 'Removed from wishlist');
                }
                if (res.wishlist_count !== undefined) {
                    $('#wishlistCount').text(res.wishlist_count);
                }
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    toastError('Please login to manage wishlist');
                    setTimeout(function () { window.location.href = '{{ route("login") }}'; }, 1500);
                } else {
                    toastError(xhr.responseJSON?.message || 'Something went wrong');
                }
            }
        });
    });

    // ==================== COMPARE ====================
    $(document).on('click', '.add-to-compare', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var btn = $(this);
        var productId = parseInt(btn.data('product-id'));

        var list = getCompareList();
        var index = list.indexOf(productId);

        if (index > -1) {
            list.splice(index, 1);
            toastSuccess('Removed from compare');
            btn.find('i').removeClass('text-success');
        } else {
            if (list.length >= 4) {
                toastError('You can compare up to 4 products at a time');
                return;
            }
            list.push(productId);
            toastSuccess('Added to compare');
            btn.find('i').addClass('text-success');
        }

        setCompareList(list);
        updateCompareCount();
    });

    $(document).on('click', '.compare-link', function (e) {
        var list = getCompareList();
        if (list.length > 0) {
            e.preventDefault();
            window.location.href = '{{ route("compare.index") }}?ids=' + list.join(',');
        }
    });

    updateCompareCount();

    // ==================== ADD TO CART ====================
    $(document).on('click', '.add-to-cart', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var btn = $(this);
        var productId = btn.data('product-id');

        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: productId,
                quantity: 1
            },
            success: function (res) {
                toastSuccess(res.message || 'Item added to cart');
                if (res.cart_count !== undefined) {
                    updateCartBadge(res.cart_count);
                }
                if (res.session_id) {
                    localStorage.setItem('cart_session_id', res.session_id);
                }
            },
            error: function (xhr) {
                toastError(xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });

    // ==================== QUICK VIEW ====================
    $(document).on('click', '.quick-view-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var productId = $(this).data('product-id');
        var url = '{{ route("products.quick-view", ":id") }}'.replace(':id', productId);

        $('#globalModalLabel').text('Quick View');
        $('#globalModal .modal-body').html(
            '<div class="text-center py-5">' +
            '<div class="spinner-border" style="color:#0d9488;" role="status"></div>' +
            '<p class="mt-2 text-muted">Loading...</p>' +
            '</div>'
        );
        $('#globalModal').modal('show');

        $.ajax({
            url: url,
            method: 'GET',
            success: function (res) {
                if (res.html) {
                    $('#globalModal .modal-body').html(res.html);
                } else {
                    $('#globalModal .modal-body').html('<p class="text-danger text-center py-5">Product not found.</p>');
                }
            },
            error: function () {
                $('#globalModal .modal-body').html('<p class="text-danger text-center py-5">Failed to load product details.</p>');
            }
        });
    });
});
</script>
