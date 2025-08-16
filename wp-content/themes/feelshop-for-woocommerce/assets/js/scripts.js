jQuery(document).ready(function($) {
    function createSwiper(element, name, options, pagination) {
        const slider = new Swiper(element, {
            watchSlidesProgress: true,
            observer: true,
            observeParents: true,
            navigation: {
                nextEl: '[data-slider-next][data-name="' + name + '"]',
                prevEl: '[data-slider-prev][data-name="' + name + '"]',
            },
            pagination: {
                el: pagination,
                clickable: true,
                renderBullet: function(index, className) {
                    return (
                        '<span class="' + className + '"></span>'
                    );
                },
            },
            on: {
                init(s) {
                    // Update the Swiper instance to recalculate its layout
                    // $(window).trigger('resize');
                    s.update();

                    if($(element).hasClass('w-package')) {
                        $('[data-swiper-current][data-name="'+ name +'"]').text(s.realIndex + 1);
                        $('[data-swiper-total][data-name="'+ name +'"]').text(s.slides.length);
                    }

                    if($(element).hasClass('w-pagination')) {

                        var space = $(element).find('.swiper-slide').eq(s.realIndex).find('[data-pagination-position-space]').height() + 20;
                        $('.swiper-pagination[data-name="' + name + '"]').css('margin-top', space);
                    }

                    setTimeout(function() {
                        if($(element).hasClass('w-pagination')) {

                            var space = $(element).find('.swiper-slide').eq(s.realIndex).find('[data-pagination-position-space]').height() + 20;
                            $('.swiper-pagination[data-name="' + name + '"]').css('margin-top', space);
                        }
                    }, 300)
                },
                realIndexChange(s) {
                  if($(element).hasClass('w-package')) {
                      $('[data-swiper-tab-content].w-package').eq(s.realIndex).addClass('on').siblings().removeClass('on');

                      $('[data-swiper-current][data-name="'+ name +'"]').text(s.realIndex + 1);
                      $('[data-swiper-total][data-name="'+ name +'"]').text(s.slides.length);
                      
                  }

                  if($(element).hasClass('w-video')) {
                      $(element).find('[data-video-element]').each(function(index, el) {
                          const prefix = $(el).find('[data-video-element]').data('prefix');
                          const videoPlayer = videoManager.players.find(player => player.key === prefix);

                          if (videoPlayer) {
                              const videoEleTampBg = videoPlayer.value;
                              if(s.realIndex == index) {
                                  
                                  videoPlayer.videoType === 'mp4' ? videoEleTampBg.play() : videoEleTampBg.playVideo();
                                  $(el).find('[data-video-element]').addClass('playing').addClass('on');
                              } else {
                                  videoPlayer.videoType === 'mp4' ? videoEleTampBg.pause() : videoEleTampBg.pauseVideo();
                                  $(el).find('[data-video-element]').removeClass('playing').removeClass('on');
                              }
                          }
                      });
                  }
                }
            },
            ...options,
        });

    }

    $("[data-slider]").each((index, element) => {
        const self = $(element);
        const name = self.data("name");
        const options = self.data("options");
        const pagination = self.data("pagination") ? '.swiper-pagination[data-name="' + name + '"]' : null;
      
        createSwiper(element, name, options, pagination);
    });   

    //popup
    var documentIcon = $('.icon-document');
    var popupElement = $('.block-popup');
    var popupClose = $('.popup-header__close');
    var modalLogout = $('.modal-logout');

    documentIcon.on('click', function (e) {
        e.stopPropagation();
        modalLogout.fadeOut(300);

        if (popupElement.is(':visible')) {
            popupElement.fadeOut(300);
        } else {
            popupElement.fadeIn(300);
        }
    });

    popupClose.on('click', function (e) {
        e.stopPropagation();
        popupElement.fadeOut(300);
    });

    $(document).on('click', function () {
        if (popupElement.is(':visible')) {
            popupElement.fadeOut(300);
        }
    });

    popupElement.on('click', function (e) {
        e.stopPropagation();
    });
    

    var iconLanguage = $('.icon-language');
    var boxLanguage = $('.block-language');
    var arrLanguage = $('.arr-language');

    iconLanguage.on('click', function (e) {
        e.stopPropagation();
        boxLanguage.toggleClass('show');
        arrLanguage.toggleClass('rotate');
    });

    $(document).on('click', function () {
        if (boxLanguage.hasClass('show')) {
            boxLanguage.removeClass('show');
            arrLanguage.removeClass('rotate');
        }
    });

    boxLanguage.on('click', function (e) {
        e.stopPropagation();
    });

    $('.menu-item-arrow').on('click', function (e) {
        e.preventDefault();

        const menuItem = $(this).closest('.menu-item');
        const subMenu = menuItem.find('.sub-menu');

        if (menuItem.hasClass('active')) {
            subMenu.slideUp(300, function () {
                menuItem.removeClass('active');
            });
        } else {
            $('.menu-item.active').removeClass('active').find('.sub-menu').slideUp(300);
            subMenu.slideDown(300, function () {
                menuItem.addClass('active');
            });
        }
    });


    $('.user .icon-user').on('click', function (event) {
        event.preventDefault();
    
        if ($(this).hasClass('user')) {
            $('.modal-logout').fadeIn();
            $('.ovelay-modal').fadeOut();
        } else if ($(this).hasClass('guest')) {
            $('.ovelay-modal').fadeIn();
            $('.modal-logout').fadeOut();
        }
    });
    
    $(document).on('click', function (event) {
        const target = $(event.target);
        if (!target.closest('.modal-logout').length && !target.closest('.icon-user').length && !target.closest('.ovelay-modal').length) {
            $('.modal-logout').fadeOut();
        }
    });
    
    $('.ovelay-logout').on('click', function () {
        $('.modal-logout').fadeOut();
    });
    
    $('.close-account').on('click', function () {
        $('.modal-logout').fadeOut();
    });

    $('.icon-search').click(function() {
        $('.search-form').fadeToggle();
    });

    $('.close-modal').on('click', function() {
        if (!$('.thankyou').hasClass('hidden')) {
            location.reload();
        } else {
            $('.ovelay-modal').fadeOut();
        }
    });

    $('.link-signup').on('click', function (event) {
        event.preventDefault();
        $('.modal-login').hide();
        $('.modal-register').show();
    });

    $('.link-signin').on('click', function (event) {
        event.preventDefault();
        $('.modal-register').hide();
        $('.modal-login').show();
    });

    $('.modal-register').hide();
    $('.modal-login').show();

    $('.menu-hamburger').click(function() {
        $('.menu-menu-1-container').fadeIn();
        $(this).hide();
        $('.menu-close').show();
    });

    $('.menu-close').click(function() {
        $('.menu-menu-1-container').fadeOut();
        $(this).hide();
        $('.menu-hamburger').show();
    });

    var inputs = $('.modal-form-item input');

    inputs.each(function () {
        var $input = $(this);
        if ($input.val().trim() !== '') {
        $input.addClass('has-value');
        }
        $input.on('input', function () {
            if ($input.val().trim() !== '') {
                $input.addClass('has-value');
            } else {
                $input.removeClass('has-value');
            }
        });
    });

    $('.close-label-info').on('click', function () {
        $('.label-info').addClass('hidden');
    });

    $('.sort-by-close').on('click', function () {
        var parent = $(this).closest('.sort-by');
        parent.find('.sort-by-content').slideUp();
        $(this).hide();
        parent.find('.sort-by-open').show();
    });

    $('.sort-by-open').on('click', function () {
        var parent = $(this).closest('.sort-by');
        parent.find('.sort-by-content').slideDown();
        $(this).hide();
        parent.find('.sort-by-close').show();
    });

    $(".button-shop-filter").click(function () {
        $(".shop-filter").slideToggle();
        $("body").css("overflow", "hidden");
    });

    $(".close-filter").click(function () {
        $(".shop-filter").slideUp();
        $("body").css("overflow", "auto");
    });
});




document.addEventListener('DOMContentLoaded', function() {
    const formatTimeElement = document.querySelector('.format-time');
    const hotSalesBlock = document.querySelector('.feelshop-hotsales');

    if (formatTimeElement) {
        const dataLabelDay = formatTimeElement.getAttribute('data-label-day');
        const dataLabelHr = formatTimeElement.getAttribute('data-label-hr');
        const dataLabelMin = formatTimeElement.getAttribute('data-label-min');
        const dataLabelSec = formatTimeElement.getAttribute('data-label-sec');

        formatTimeElement.innerHTML = `
            <div class="format-label">
                <span>${dataLabelDay}</span>
                <span>${dataLabelHr}</span>
                <span>${dataLabelMin}</span>
                <span>${dataLabelSec}</span>
            </div>
        `;
    }

    const timeElement = document.querySelector('.time');

    if (timeElement) {
        const endDateStr = timeElement.getAttribute('data-date');
        const endTimeStr = timeElement.getAttribute('data-time');
        const endDate = new Date(`${endDateStr} ${endTimeStr}`);

        function updateCurrentTime() {
            const now = new Date();

            if (endDate > now) {
                const timeDiff = endDate - now;

                const days = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeDiff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeDiff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeDiff % (1000 * 60)) / 1000);

                // Hiển thị giá trị trong phần tử .time
                timeElement.innerHTML = `
                    <p class="end-title">Ends in:</p>
                    <span>${days} ngày</span>
                    <span>: </span>
                    <span>${hours} giờ</span>
                    <span>: </span>
                    <span class="minutes">${minutes} phút</span>
                    <span>: </span>
                    <span>${seconds} giây</span>
                `;
            } else {
                if (hotSalesBlock) {
                    hotSalesBlock.style.display = 'none';
                }
            }
        }

        updateCurrentTime();
        setInterval(updateCurrentTime, 1000);
    }
});


document.addEventListener('DOMContentLoaded', () => {
    const COLOR_TRACK = "#CBD5E1";
    const COLOR_RANGE = "#3449B7";
    const fromSlider = document.querySelector('#fromSlider');
    const toSlider = document.querySelector('#toSlider');
    const fromTooltip = document.querySelector('#fromSliderTooltip');
    const toTooltip = document.querySelector('#toSliderTooltip');
    const scale = document.getElementById('scale');
    const minValueInput = document.querySelector('#minValue');
    const maxValueInput = document.querySelector('#maxValue');

    const MIN = parseInt(fromSlider.getAttribute('min'));
    const MAX = parseInt(fromSlider.getAttribute('max'));
    const STEPS = parseInt(scale.dataset.steps);

    function controlFromSlider() {
        const [from, to] = getParsed(fromSlider, toSlider);
        fillSlider();
        if (from > to) {
            fromSlider.value = to;
        }
        updateInputs();
        setTooltip(fromSlider, fromTooltip);
    }

    function controlToSlider() {
        const [from, to] = getParsed(fromSlider, toSlider);
        fillSlider();
        if (from > to) {
            toSlider.value = from;
        }
        updateInputs();
        setTooltip(toSlider, toTooltip);
    }

    function getParsed(currentFrom, currentTo) {
        return [parseInt(currentFrom.value, 10), parseInt(currentTo.value, 10)];
    }

    function fillSlider() {
        const [from, to] = getParsed(fromSlider, toSlider);
        const rangeDistance = toSlider.max - toSlider.min;
        const fromPosition = (from - toSlider.min) / rangeDistance * 100;
        const toPosition = (to - toSlider.min) / rangeDistance * 100;

        fromSlider.style.background = toSlider.style.background = `linear-gradient(
          to right,
          ${COLOR_TRACK} 0%,
          ${COLOR_TRACK} ${fromPosition}%,
          ${COLOR_RANGE} ${fromPosition}%,
          ${COLOR_RANGE} ${toPosition}%,
          ${COLOR_TRACK} ${toPosition}%,
          ${COLOR_TRACK} 100%)`;
    }

    function setTooltip(slider, tooltip) {
        const value = slider.value;
        tooltip.textContent = `$${value}`;
        const percent = (value - slider.min) / (slider.max - slider.min) * 100;
        const markerWidth = 20;
        const offset = (((percent - 50) / 50) * markerWidth) / 2;
        tooltip.style.left = `calc(${percent}% - ${offset}px)`;
    }

    function updateInputs() {
        minValueInput.value = fromSlider.value;
        maxValueInput.value = toSlider.value;
    }

    function createScale(min, max, step) {
        const range = max - min;
        const steps = range / step;
        for (let i = 0; i <= steps; i++) {
            const value = min + (i * step);
            const percent = (value - min) / range * 100;
            const marker = document.createElement('div');
            marker.style.left = `${percent}%`;
            marker.textContent = `$${value}`;
            scale.appendChild(marker);
        }
    }

    fromSlider.oninput = controlFromSlider;
    toSlider.oninput = controlToSlider;

    fillSlider();
    setTooltip(fromSlider, fromTooltip);
    setTooltip(toSlider, toTooltip);
    updateInputs();
    createScale(MIN, MAX, STEPS);
});
