import $ from 'jquery';
// $('[data-toggle-sub-menu=""]').on("click", function (e) {
//     e.stopPropagation();
//     const self = $(this);
//     const parentMenu = self.closest("[data-parent-menu]");
//     parentMenu.find("[data-sub-menu-2]").slideUp();
//     self.closest("[data-parent-menu]").siblings().find("[data-sub-menu]").slideUp().prev().find('.icon-arr').removeClass('rotated');

//     const mainSubMenu = self.closest("[data-parent-menu]").find("[data-sub-menu]");
//     const isVisible = mainSubMenu.is(':visible');
//     mainSubMenu.stop().slideToggle();

//     const icon = self.find('.icon-arr');
//     icon.toggleClass('rotated', !isVisible);
// });

// $('[data-toggle-sub-menu-2=""]').on("click", function (e) {
//     e.stopPropagation();
//     const self = $(this);

//     self.closest("li").siblings().find("[data-sub-menu-2]").slideUp().prev().find('.icon-arrsub').removeClass('rotated1');

//     const subMenu2 = self.closest("li").find("[data-sub-menu-2]");
//     const isVisible = subMenu2.is(':visible');
//     subMenu2.stop().slideToggle();

//     const icon = self.find('.icon-arrsub');
//     icon.toggleClass('rotated1', !isVisible);
// });

// $('[data-parent-menu] a').on('click', function (e) {
//     const href = $(this).attr('href');
//     const hash = href.includes('#') ? href.split('#')[1] : '';

//     const header = $(this).closest('header');
//     const menu = header.find('[data-header-menu]');

//     if (menu) {
//         menuIsOpen = false;
//         menu.removeClass('opened');
//         const overlay = header.find('[data-overlay-fullscreen]');
//         overlay.fadeOut();
//     }

//     if (hash && $('#' + hash).length) {
//         e.preventDefault();
//         history.pushState(null, '', href);
//         $('html, body').animate({ scrollTop: $('#' + hash).offset().top }, 2000, function () {
//             $('html, body').removeClass('overflow-hidden');
//         });
//     } else {
//         window.location.href = href;
//     }
// });




// $(document).ready(function () {
//     // Biến để theo dõi trạng thái của menu
//     let menuIsOpen = false;

//     // Mở/đóng menu chính khi nhấn vào nút mở menu
//     $('.open-menu').on('click', function () {
//         const headerMenu = $('[data-header-menu]');
//         headerMenu.toggleClass('menu-open'); // Thêm/gỡ bỏ lớp 'menu-open' để tạo hiệu ứng trượt

//         // Thêm/gỡ bỏ lớp trên nút mở menu (nếu cần)
//         $(this).toggleClass('menu-opened');

//         // Cập nhật trạng thái của menu
//         menuIsOpen = !menuIsOpen;
//     });

//     // Đóng/mở submenu cấp 1
//     $('[data-toggle-sub-menu=""]').on("click", function (e) {
//         e.stopPropagation();
//         const self = $(this);
//         const parentMenu = self.closest("[data-parent-menu]");

//         // Đóng các submenu cấp 2
//         parentMenu.find("[data-sub-menu-2]").slideUp();
//         // Đóng các submenu khác và xoay biểu tượng
//         parentMenu.siblings().find("[data-sub-menu]").slideUp().prev().find('.icon-arr').removeClass('rotated');

//         // Đóng/mở submenu chính
//         const mainSubMenu = parentMenu.find("[data-sub-menu]");
//         const isVisible = mainSubMenu.is(':visible');
//         mainSubMenu.stop().slideToggle(); // Trượt submenu

//         // Xoay biểu tượng khi submenu mở
//         const icon = self.find('.icon-arr');
//         icon.toggleClass('rotated', !isVisible);
//         self.attr('aria-expanded', !isVisible); // Cập nhật thuộc tính truy cập
//     });

//     // Đóng/mở submenu cấp 2
//     $('[data-toggle-sub-menu-2=""]').on("click", function (e) {
//         e.stopPropagation();
//         const self = $(this);

//         // Đóng các submenu cấp 2 khác và xoay biểu tượng
//         self.closest("li").siblings().find("[data-sub-menu-2]").slideUp().prev().find('.icon-arrsub').removeClass('rotated1');

//         // Đóng/mở submenu cấp 2
//         const subMenu2 = self.closest("li").find("[data-sub-menu-2]");
//         const isVisible = subMenu2.is(':visible');
//         subMenu2.stop().slideToggle(); // Trượt submenu cấp 2

//         // Xoay biểu tượng khi submenu mở
//         const icon = self.find('.icon-arrsub');
//         icon.toggleClass('rotated1', !isVisible);
//         self.attr('aria-expanded', !isVisible); // Cập nhật thuộc tính truy cập
//     });

//     // Xử lý liên kết neo với hash (#)
//     $('[data-parent-menu] a').on('click', function (e) {
//         const href = $(this).attr('href');
//         const hash = href.includes('#') ? href.split('#')[1] : '';

//         const header = $(this).closest('header');
//         const menu = header.find('[data-header-menu]');

//         if (menu) {
//             menuIsOpen = false;
//             menu.removeClass('menu-open'); // Đóng menu với hiệu ứng trượt
//             $('.open-menu').removeClass('menu-opened'); // Reset trạng thái nút
//         }

//         if (hash && $('#' + hash).length) {
//             e.preventDefault(); // Ngăn chặn chuyển trang
//             history.pushState(null, '', href);
//             $('html, body').animate({ scrollTop: $('#' + hash).offset().top }, 1000); // Cuộn mượt đến phần tử có id tương ứng
//         } else {
//             window.location.href = href;
//         }
//     });

//     // Đóng menu khi click bên ngoài
//     $(document).on('click', function (e) {
//         const target = $(e.target);
//         if (!target.closest('[data-header-menu]').length && !target.closest('.open-menu').length) {
//             if (menuIsOpen) {
//                 $('[data-header-menu]').removeClass('menu-open'); // Đóng menu với hiệu ứng trượt
//                 $('.open-menu').removeClass('menu-opened'); // Reset trạng thái nút
//                 menuIsOpen = false;
//             }
//         }
//     });
// });



$(document).ready(function () {
    // Biến để theo dõi trạng thái của menu
    let menuIsOpen = false;

    // Mở/đóng menu chính khi nhấn vào nút mở menu
    $('.open-menu').on('click', function () {
        const headerMenu = $('[data-header-menu]');
        headerMenu.toggleClass('menu-open'); // Thêm/gỡ bỏ lớp 'menu-open' để tạo hiệu ứng trượt

        // Hiển thị nút "close-menu", ẩn nút "open-menu"
        $(this).addClass('hidden');
        $('.close-menu').removeClass('hidden');

        // Cập nhật trạng thái của menu
        menuIsOpen = true;
    });

    // Đóng menu khi nhấn vào nút "close-menu"
    $('.close-menu').on('click', function () {
        const headerMenu = $('[data-header-menu]');
        headerMenu.removeClass('menu-open'); // Đóng menu

        // Hiển thị lại nút "open-menu", ẩn nút "close-menu"
        $(this).addClass('hidden');
        $('.open-menu').removeClass('hidden');

        // Cập nhật trạng thái của menu
        menuIsOpen = false;
    });

    // Đóng/mở submenu cấp 1
    $('[data-toggle-sub-menu=""]').on("click", function (e) {
        e.stopPropagation();
        const self = $(this);
        const parentMenu = self.closest("[data-parent-menu]");

        // Đóng các submenu cấp 2
        parentMenu.find("[data-sub-menu-2]").slideUp();
        // Đóng các submenu khác và xoay biểu tượng
        parentMenu.siblings().find("[data-sub-menu]").slideUp().prev().find('.icon-arr').removeClass('rotated');

        // Đóng/mở submenu chính
        const mainSubMenu = parentMenu.find("[data-sub-menu]");
        const isVisible = mainSubMenu.is(':visible');
        mainSubMenu.stop().slideToggle(); // Trượt submenu

        // Xoay biểu tượng khi submenu mở
        const icon = self.find('.icon-arr');
        icon.toggleClass('rotated', !isVisible);
        self.attr('aria-expanded', !isVisible); // Cập nhật thuộc tính truy cập
    });

    // Đóng/mở submenu cấp 2
    $('[data-toggle-sub-menu-2=""]').on("click", function (e) {
        e.stopPropagation();
        const self = $(this);

        // Đóng các submenu cấp 2 khác và xoay biểu tượng
        self.closest("li").siblings().find("[data-sub-menu-2]").slideUp().prev().find('.icon-arrsub').removeClass('rotated1');

        // Đóng/mở submenu cấp 2
        const subMenu2 = self.closest("li").find("[data-sub-menu-2]");
        const isVisible = subMenu2.is(':visible');
        subMenu2.stop().slideToggle(); // Trượt submenu cấp 2

        // Xoay biểu tượng khi submenu mở
        const icon = self.find('.icon-arrsub');
        icon.toggleClass('rotated1', !isVisible);
        self.attr('aria-expanded', !isVisible); // Cập nhật thuộc tính truy cập
    });

    // Xử lý liên kết neo với hash (#)
    $('[data-parent-menu] a').on('click', function (e) {
        const href = $(this).attr('href');
        const hash = href.includes('#') ? href.split('#')[1] : '';

        const header = $(this).closest('header');
        const menu = header.find('[data-header-menu]');

        if (menu) {
            menuIsOpen = false;
            menu.removeClass('menu-open'); // Đóng menu với hiệu ứng trượt
            $('.open-menu').removeClass('hidden'); // Reset trạng thái nút
            $('.close-menu').addClass('hidden'); // Ẩn nút close
        }

        if (hash && $('#' + hash).length) {
            e.preventDefault(); // Ngăn chặn chuyển trang
            history.pushState(null, '', href);
            $('html, body').animate({ scrollTop: $('#' + hash).offset().top }, 1000); // Cuộn mượt đến phần tử có id tương ứng
        } else {
            window.location.href = href;
        }
    });

    // Đóng menu khi click bên ngoài
    $(document).on('click', function (e) {
        const target = $(e.target);
        if (!target.closest('[data-header-menu]').length && !target.closest('.open-menu').length) {
            if (menuIsOpen) {
                $('[data-header-menu]').removeClass('menu-open'); // Đóng menu với hiệu ứng trượt
                $('.open-menu').removeClass('hidden'); // Hiển thị lại nút "open-menu"
                $('.close-menu').addClass('hidden'); // Ẩn nút "close-menu"
                menuIsOpen = false;
            }
        }
    });
});

