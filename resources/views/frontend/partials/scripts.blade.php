<script>
$(function () {
    // ==================== WISHLIST ====================
    $(document).on('click', '.add-to-wishlist', function (e) {
        e.preventDefault();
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
        var btn = $(this);
        var productId = btn.data('product-id');
        var url = '{{ route("compare.add", ":id") }}'.replace(':id', productId);

        $.ajax({
            url: url,
            method: 'POST',
            success: function (res) {
                toastSuccess(res.message || 'Added to compare');
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    toastError('Please login to compare products');
                } else {
                    toastError(xhr.responseJSON?.message || 'Something went wrong');
                }
            }
        });
    });
});
</script>
