import $ from 'jquery';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

$(function () {
    function createSwiper(element, name, options, pagination) {
        const slider = new Swiper(element, {
            watchSlidesProgress: true,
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
                    if($(element).hasClass('w-hotels')) {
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
                    if($(element).hasClass('w-hotels')) {
                        $('[data-swiper-tab-content].w-hotels').eq(s.realIndex).addClass('on').siblings().removeClass('on');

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

                    if($(element).hasClass('w-pagination')) {
                        var space = s.slides[s.realIndex].querySelector('[data-pagination-position-space]').clientHeight + 20;
                        $('.swiper-pagination[data-name="' + name + '"]').css('margin-top', space);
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

});