/* ==========================================================================
   Hàm Global (Giữ lại nếu HTML có gọi trực tiếp onclick="...")
   ========================================================================== */
function click_show_menu (el) {
    $(el).parent().find('ul').stop().slideToggle()
    return false
}

/* ==========================================================================
   MAIN SCRIPT - CHẠY KHI WEBSITE TẢI XONG
   ========================================================================== */
$(document).ready(function () {

    /* ----------------------------------------------------------------------
       1. MENU & NAVIGATION
       ---------------------------------------------------------------------- */
    // Menu Mobile - Show/Hide
    $('.show_menu').click(function (event) {
        $(this).
            parents('#menu_mobile').
            find('.menu_hidden').
            stop().
            slideToggle('slow')
        return false
    })

    // Icon Show Submenu
    $('.icon_show').click(function (event) {
        var $child = $(this).parent().find('>ul')
        var $hide = $child.css('display')
        if ($hide == 'none') {
            $(this).addClass('icon_show2')
            $child.stop().slideDown()
        } else {
            $(this).removeClass('icon_show2')
            $child.stop().slideUp()
        }
        return false
    })

    // Menu Right Portfolio (Xử lý ẩn bớt nếu menu con quá dài)
    $('#menu_top ul li .menu_duan ul li ul').each(function () {
        var max = 5
        // Kiểm tra biến read_more có tồn tại không để tránh lỗi
        var txtReadMore = (typeof read_more !== 'undefined')
            ? read_more
            : 'Xem thêm'

        if ($(this).find('li.mn_custom_sub').length > max) {
            $(this).find('li:gt(' + max + ')').hide().end().append(
                $('<li class="mn_custom_sub"><a href="javascript:void(0);">' +
                    txtReadMore + '...</a></li>').mouseover(function () {
                    $(this).siblings(':hidden').show().end().remove()
                }),
            )
        }
    })

    /* ----------------------------------------------------------------------
       4. TABS LOGIC (TRANG TỔNG QUAN / GIỚI THIỆU)
       ---------------------------------------------------------------------- */
    // Xử lý click Tab
    $('.responsive-tabs__list__item').click(function () {
        // Reset
        $('.responsive-tabs__list__item').
            removeClass('responsive-tabs__list__item--active')
        $('.responsive-tabs__panel').
            removeClass('responsive-tabs__panel--active').
            hide()

        // Active
        $(this).addClass('responsive-tabs__list__item--active')
        var contentId = $(this).attr('aria-controls')
        $('#' + contentId).addClass('responsive-tabs__panel--active').fadeIn()
    })

    // Xử lý Accordion Mobile
    $('.responsive-tabs__heading').click(function () {
        var contentPanel = $(this).next('.responsive-tabs__panel')
        $('.responsive-tabs__heading').
            removeClass('responsive-tabs__heading--active')
        $(this).addClass('responsive-tabs__heading--active')
        $('.responsive-tabs__panel').not(contentPanel).slideUp()
        contentPanel.slideDown()
    })

})
