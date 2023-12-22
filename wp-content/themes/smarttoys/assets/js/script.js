$(document).ready(function () {
// fix header on scroll

    const navOffset = $('#nav').offset().top

    $(window).scroll(function () {
        const scrolled = $(this).scrollTop()
        if (scrolled > navOffset) {
            $('header').addClass('nav-fixed')
            if (window.innerWidth > 707)
                $('main').css('padding-top', '94px')
            else
                $('main').css('padding-top', '153px')

        } else if (scrolled < navOffset) {
            $('header').removeClass('nav-fixed')
            $('main').css('padding-top', '0')

        }
    })


    //mobile menu
    $('.menu__mobile-close').click(function () {
        $('.header__mobile-menu').removeClass('header__mobile-menu--opened')
        $('body').css('overflow', 'auto')
    })
    $('.header__nav-catalog').click(function (e) {
        if ($(e.target).is('li')) {
            window.open($(e.target).find('a').attr('href'), '_self')
        }
        if ($(e.target).is('a.desktop__menu-link')) {
            window.open($(e.target).attr('href'), '_self')
        }
        e.stopPropagation()
        e.preventDefault()
        $('.shoppingcart__desktop-wrapper--opened').removeClass('shoppingcart__desktop-wrapper--opened')
        if (window.innerWidth <= 707) {
            $('.header__mobile-menu').addClass('header__mobile-menu--opened')
            $('body').css('overflow', 'hidden')
        } else {
            $('.header__desktop-menu').first().toggleClass('header__desktop-menu--opened')
            $('.bars-catalog').toggleClass('bars-catalog--hidden')
            $('.close-catalog').toggleClass('close-catalog--hidden')
        }
    })
    $('.has-sub-list').click(function () {
        $(this).toggleClass('has-sub-list--opened')
        if ($(this).hasClass('has-sub-list--opened')) {
            $(this).find('ul').css("max-height", $(this).find('ul').prop("scrollHeight"))
        } else {
            $(this).find('ul').css("max-height", 0)
        }
    })
    $('.has-sub-list--desktop').hover((e) => {
		$(e.currentTarget).find('.header__desktop-menu').addClass('header__desktop-menu--opened')
		if(e.type === 'mouseleave') {
			$(e.currentTarget).find('.header__desktop-menu').removeClass('header__desktop-menu--opened')
		}
	})
    $('.header__nav-shoppingcart-btn').click(function (e) {
        e.stopPropagation()
        e.preventDefault()
        $('.header__desktop-menu--opened').click()
        $('.shoppingcart__desktop-wrapper').toggleClass('shoppingcart__desktop-wrapper--opened')
    })
    $('.shoppingcart__sum-btn').click(function (e) {
        e.stopPropagation()
        e.preventDefault()
        const c = getCookie('shopping_cart') ? JSON.parse(getCookie('shopping_cart')) : [];
        if (c && c.length !== 0) {
            $('#popup1').toggleClass('overlay--opened')
            $('body').toggleClass('scoll-off is-compensate-for-scrollbar');
            if ($('header').hasClass('nav-fixed'))
                $('#nav').toggleClass('is-compensate-for-scrollbar')
        }
    })

    $('.overlay').click(function (e) {
        if ($(e.target).hasClass('overlay--opened')) {
            $('#popup1').removeClass('overlay--opened')
            $('#popup-success').removeClass('overlay--opened')
            $('body').toggleClass('scoll-off is-compensate-for-scrollbar');
            if ($('header').hasClass('nav-fixed'))
                $('#nav').toggleClass('is-compensate-for-scrollbar')
        }
    })

	$('.has-sublist').hover((e) => {
		$(e.currentTarget).find('.desktop__menu-list').fadeIn()
	})
//main slider
    $('.main__slider-block').slick({
        infinite: true,
        slidesToShow: 1,
        dots: true,
        autoplay: true,
        prevArrow: `<svg width="44" class="slick-prev main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_156)">
<rect x="37" y="35" width="29" height="27" transform="rotate(-180 37 35)" fill="white"/>
<path d="M44 22C44 17.6488 42.7097 13.3953 40.2923 9.77745C37.8749 6.15957 34.439 3.33977 30.419 1.67465C26.3991 0.00951995 21.9756 -0.426157 17.708 0.42272C13.4404 1.27159 9.52041 3.36689 6.44365 6.44365C3.3669 9.5204 1.2716 13.4404 0.422724 17.708C-0.426153 21.9756 0.00952302 26.3991 1.67465 30.419C3.33978 34.439 6.15957 37.8749 9.77745 40.2923C13.3953 42.7097 17.6488 44 22 44C27.8328 43.9937 33.4249 41.6738 37.5494 37.5494C41.6738 33.4249 43.9937 27.8328 44 22ZM12.0743 24.5923C11.3869 23.9047 11.0008 22.9723 11.0008 22C11.0008 21.0277 11.3869 20.0953 12.0743 19.4077L19.8532 11.6288L22.4455 14.2212L16.5 20.1667L33 20.1667L33 23.8333L16.5 23.8333L22.4455 29.7788L19.8532 32.3712L12.0743 24.5923Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_156">
<rect x="44" y="44" width="44" height="44" transform="rotate(-180 44 44)" fill="white"/>
</clipPath>
</defs>
</svg>`,
        nextArrow: `<svg width="44" class="slick-next main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_152)">
<rect x="7" y="9" width="29" height="27" fill="white"/>
<path d="M0 22C0 26.3512 1.29028 30.6047 3.70767 34.2225C6.12506 37.8404 9.56099 40.6602 13.581 42.3254C17.6009 43.9905 22.0244 44.4262 26.292 43.5773C30.5596 42.7284 34.4796 40.6331 37.5564 37.5564C40.6331 34.4796 42.7284 30.5596 43.5773 26.292C44.4262 22.0244 43.9905 17.6009 42.3254 13.581C40.6602 9.56099 37.8404 6.12506 34.2225 3.70767C30.6047 1.29028 26.3512 0 22 0C16.1672 0.00630865 10.5751 2.32619 6.45062 6.45062C2.32619 10.5751 0.00630865 16.1672 0 22ZM31.9257 19.4077C32.6131 20.0953 32.9992 21.0277 32.9992 22C32.9992 22.9723 32.6131 23.9047 31.9257 24.5923L24.1468 32.3712L21.5545 29.7788L27.5 23.8333H11V20.1667H27.5L21.5545 14.2212L24.1468 11.6288L31.9257 19.4077Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_152">
<rect width="44" height="44" fill="white"/>
</clipPath>
</defs>
</svg>`
    })

//  hits slider
    $('.hist__slider').slick({
        infinite: true,
        dots: false,
        autoplay: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        prevArrow: `<svg width="44" class="slick-prev main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_156)">
<rect x="37" y="35" width="29" height="27" transform="rotate(-180 37 35)" fill="white"/>
<path d="M44 22C44 17.6488 42.7097 13.3953 40.2923 9.77745C37.8749 6.15957 34.439 3.33977 30.419 1.67465C26.3991 0.00951995 21.9756 -0.426157 17.708 0.42272C13.4404 1.27159 9.52041 3.36689 6.44365 6.44365C3.3669 9.5204 1.2716 13.4404 0.422724 17.708C-0.426153 21.9756 0.00952302 26.3991 1.67465 30.419C3.33978 34.439 6.15957 37.8749 9.77745 40.2923C13.3953 42.7097 17.6488 44 22 44C27.8328 43.9937 33.4249 41.6738 37.5494 37.5494C41.6738 33.4249 43.9937 27.8328 44 22ZM12.0743 24.5923C11.3869 23.9047 11.0008 22.9723 11.0008 22C11.0008 21.0277 11.3869 20.0953 12.0743 19.4077L19.8532 11.6288L22.4455 14.2212L16.5 20.1667L33 20.1667L33 23.8333L16.5 23.8333L22.4455 29.7788L19.8532 32.3712L12.0743 24.5923Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_156">
<rect x="44" y="44" width="44" height="44" transform="rotate(-180 44 44)" fill="white"/>
</clipPath>
</defs>
</svg>`,
        nextArrow: `<svg width="44" class="slick-next main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_152)">
<rect x="7" y="9" width="29" height="27" fill="white"/>
<path d="M0 22C0 26.3512 1.29028 30.6047 3.70767 34.2225C6.12506 37.8404 9.56099 40.6602 13.581 42.3254C17.6009 43.9905 22.0244 44.4262 26.292 43.5773C30.5596 42.7284 34.4796 40.6331 37.5564 37.5564C40.6331 34.4796 42.7284 30.5596 43.5773 26.292C44.4262 22.0244 43.9905 17.6009 42.3254 13.581C40.6602 9.56099 37.8404 6.12506 34.2225 3.70767C30.6047 1.29028 26.3512 0 22 0C16.1672 0.00630865 10.5751 2.32619 6.45062 6.45062C2.32619 10.5751 0.00630865 16.1672 0 22ZM31.9257 19.4077C32.6131 20.0953 32.9992 21.0277 32.9992 22C32.9992 22.9723 32.6131 23.9047 31.9257 24.5923L24.1468 32.3712L21.5545 29.7788L27.5 23.8333H11V20.1667H27.5L21.5545 14.2212L24.1468 11.6288L31.9257 19.4077Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_152">
<rect width="44" height="44" fill="white"/>
</clipPath>
</defs>
</svg>`,
        responsive: [
            {
                breakpoint: 1230,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            {
                breakpoint: 676,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            // {
            //     breakpoint: 410,
            //     settings: {
            //         slidesToShow: 1,
            //         slidesToScroll: 1,
            //         infinite: true,
            //         autoplay: true,
            //         dots: false
            //     }
            // },
        ]
    })
//  offers slider
    $('.offers__slider').slick({
        infinite: true,
        dots: false,
        autoplay: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        prevArrow: `<svg width="44" class="slick-prev main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_156)">
<rect x="37" y="35" width="29" height="27" transform="rotate(-180 37 35)" fill="white"/>
<path d="M44 22C44 17.6488 42.7097 13.3953 40.2923 9.77745C37.8749 6.15957 34.439 3.33977 30.419 1.67465C26.3991 0.00951995 21.9756 -0.426157 17.708 0.42272C13.4404 1.27159 9.52041 3.36689 6.44365 6.44365C3.3669 9.5204 1.2716 13.4404 0.422724 17.708C-0.426153 21.9756 0.00952302 26.3991 1.67465 30.419C3.33978 34.439 6.15957 37.8749 9.77745 40.2923C13.3953 42.7097 17.6488 44 22 44C27.8328 43.9937 33.4249 41.6738 37.5494 37.5494C41.6738 33.4249 43.9937 27.8328 44 22ZM12.0743 24.5923C11.3869 23.9047 11.0008 22.9723 11.0008 22C11.0008 21.0277 11.3869 20.0953 12.0743 19.4077L19.8532 11.6288L22.4455 14.2212L16.5 20.1667L33 20.1667L33 23.8333L16.5 23.8333L22.4455 29.7788L19.8532 32.3712L12.0743 24.5923Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_156">
<rect x="44" y="44" width="44" height="44" transform="rotate(-180 44 44)" fill="white"/>
</clipPath>
</defs>
</svg>`,
        nextArrow: `<svg width="44" class="slick-next main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_152)">
<rect x="7" y="9" width="29" height="27" fill="white"/>
<path d="M0 22C0 26.3512 1.29028 30.6047 3.70767 34.2225C6.12506 37.8404 9.56099 40.6602 13.581 42.3254C17.6009 43.9905 22.0244 44.4262 26.292 43.5773C30.5596 42.7284 34.4796 40.6331 37.5564 37.5564C40.6331 34.4796 42.7284 30.5596 43.5773 26.292C44.4262 22.0244 43.9905 17.6009 42.3254 13.581C40.6602 9.56099 37.8404 6.12506 34.2225 3.70767C30.6047 1.29028 26.3512 0 22 0C16.1672 0.00630865 10.5751 2.32619 6.45062 6.45062C2.32619 10.5751 0.00630865 16.1672 0 22ZM31.9257 19.4077C32.6131 20.0953 32.9992 21.0277 32.9992 22C32.9992 22.9723 32.6131 23.9047 31.9257 24.5923L24.1468 32.3712L21.5545 29.7788L27.5 23.8333H11V20.1667H27.5L21.5545 14.2212L24.1468 11.6288L31.9257 19.4077Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_152">
<rect width="44" height="44" fill="white"/>
</clipPath>
</defs>
</svg>`,
        responsive: [
            {
                breakpoint: 1230,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            {
                breakpoint: 1000,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            {
                breakpoint: 676,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: false
                }
            },
            // {
            //     breakpoint: 410,
            //     settings: {
            //         slidesToShow: 1,
            //         slidesToScroll: 1,
            //         infinite: true,
            //         autoplay: true,
            //         dots: false
            //     }
            // },
        ]
    })

    //product slider

    $('.product__slider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        fade: true,
        autoplay: true,
        asNavFor: '.product__slider-nav',
        prevArrow: `<svg width="44" class="slick-prev main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_156)">
<rect x="37" y="35" width="29" height="27" transform="rotate(-180 37 35)" fill="white"/>
<path d="M44 22C44 17.6488 42.7097 13.3953 40.2923 9.77745C37.8749 6.15957 34.439 3.33977 30.419 1.67465C26.3991 0.00951995 21.9756 -0.426157 17.708 0.42272C13.4404 1.27159 9.52041 3.36689 6.44365 6.44365C3.3669 9.5204 1.2716 13.4404 0.422724 17.708C-0.426153 21.9756 0.00952302 26.3991 1.67465 30.419C3.33978 34.439 6.15957 37.8749 9.77745 40.2923C13.3953 42.7097 17.6488 44 22 44C27.8328 43.9937 33.4249 41.6738 37.5494 37.5494C41.6738 33.4249 43.9937 27.8328 44 22ZM12.0743 24.5923C11.3869 23.9047 11.0008 22.9723 11.0008 22C11.0008 21.0277 11.3869 20.0953 12.0743 19.4077L19.8532 11.6288L22.4455 14.2212L16.5 20.1667L33 20.1667L33 23.8333L16.5 23.8333L22.4455 29.7788L19.8532 32.3712L12.0743 24.5923Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_156">
<rect x="44" y="44" width="44" height="44" transform="rotate(-180 44 44)" fill="white"/>
</clipPath>
</defs>
</svg>`,
        nextArrow: `<svg width="44" class="slick-next main-slider-arrow" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_152)">
<rect x="7" y="9" width="29" height="27" fill="white"/>
<path d="M0 22C0 26.3512 1.29028 30.6047 3.70767 34.2225C6.12506 37.8404 9.56099 40.6602 13.581 42.3254C17.6009 43.9905 22.0244 44.4262 26.292 43.5773C30.5596 42.7284 34.4796 40.6331 37.5564 37.5564C40.6331 34.4796 42.7284 30.5596 43.5773 26.292C44.4262 22.0244 43.9905 17.6009 42.3254 13.581C40.6602 9.56099 37.8404 6.12506 34.2225 3.70767C30.6047 1.29028 26.3512 0 22 0C16.1672 0.00630865 10.5751 2.32619 6.45062 6.45062C2.32619 10.5751 0.00630865 16.1672 0 22ZM31.9257 19.4077C32.6131 20.0953 32.9992 21.0277 32.9992 22C32.9992 22.9723 32.6131 23.9047 31.9257 24.5923L24.1468 32.3712L21.5545 29.7788L27.5 23.8333H11V20.1667H27.5L21.5545 14.2212L24.1468 11.6288L31.9257 19.4077Z" fill="#4686D0"/>
</g>
<defs>
<clipPath id="clip0_92_152">
<rect width="44" height="44" fill="white"/>
</clipPath>
</defs>
</svg>`,
        responsive: [
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    autoplay: true,
                    dots: true,
                    arrows: false
                }
            }
        ]
    })
    $('.product__slider-nav').slick({
        asNavFor: '.product__slider',
        slidesToShow: 6,
        slidesToScroll: 1,
        dots: false,
        autoplay: true,
        centerMode: true,
        focusOnSelect: true,
        prevArrow: null,
        nextArrow: null
    })

    const favoriteCookie = getCookie('favorite_post_ids');
    let favoriteItems = favoriteCookie ? favoriteCookie.split(',').map((e) => Number(e)) : []

    const shoppingcartCookie = getCookie('shopping_cart');
    let shoppingcartItems = shoppingcartCookie ? JSON.parse(shoppingcartCookie) : []

    //count boxes logic
    $('body').on('click', '.number-minus, .number-plus', function (e) {
        e.preventDefault()
        var $row = $(this).closest('.number');
        var $input = $row.find('.number-text');
        var step = $row.data('step');
        var val = parseFloat($input.val());
        if ($(this).hasClass('number-minus')) {
            val -= step;
        } else {
            val += step;
        }
        $input.val(val);
        $input.change();
        return false;
    });

    $('body').on('change', '.number-text', function () {
        var $input = $(this);
        var $row = $input.closest('.number');
        var step = $row.data('step');
        var min = parseInt($row.data('min'));
        var max = parseInt($row.data('max'));
        var val = parseFloat($input.val());
        if (isNaN(val)) {
            val = step;
        } else if (min && val < min) {
            val = min;
        } else if (max && val > max) {
            val = max;
        }
        $input.val(val);

        if (val === min) {
            shoppingcartItems = shoppingcartItems.filter((e) => e.id != $(this).parent().parent().data('post_id'))
        } else {
            shoppingcartItems.find((e) => e.id == $(this).parent().parent().data('post_id')).count = val;
        }
        setCookie('shopping_cart', JSON.stringify(shoppingcartItems), {expires: 3600 * 24 * 365 * 1000 + (new Date()).getTime()})
        shoppingcartRender(shoppingcartItems)
    });


    const scrollWidth = window.innerWidth - document.documentElement.clientWidth;
    if (scrollWidth > 1) {
        $('<style type="text/css">')
            .html('.is-compensate-for-scrollbar { padding-right: ' + scrollWidth + 'px; }')
            .appendTo('head');
    }
    function truncateString(s, w) {
        return s.length > w ? s.slice(0, w).trim() + "..." : s;
    }

    function getCookie(name) {
        let matches = document.cookie.match(new RegExp(
            "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
        ));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }

    function setCookie(name, value, options = {}) {

        options = {
            path: '/',
            // при необходимости добавьте другие значения по умолчанию
            ...options
        };

        if (options.expires instanceof Date) {
            options.expires = options.expires.toUTCString();
        }

        let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

        for (let optionKey in options) {
            updatedCookie += "; " + optionKey;
            let optionValue = options[optionKey];
            if (optionValue !== true) {
                updatedCookie += "=" + optionValue;
            }
        }

        document.cookie = updatedCookie;
    }

    function deleteCookie(name) {
        setCookie(name, "", {
            'max-age': -1
        })
    }



    favoriteRender();
    shoppingcartRender(shoppingcartItems);

    //adding to favorite
    $('.favorite-btn, .card__favorite').on('click', function () {
        const post_id = $(this).parent().data('post_id');
        if ($(this).hasClass('in-favorite')) {
            $(this).removeClass('in-favorite')
                .find('span').text('В избранное')
            $(`.card[data-post_id="${post_id}"] > .favorite-btn, .card[data-post_id="${post_id}"] > .card__favorite`).removeClass('in-favorite')
            favoriteItems = favoriteItems.filter((e) => e != post_id)
        } else {
            $(this).addClass('in-favorite')
                .find('span').text('В избранном')
            $(`.card[data-post_id="${post_id}"] > .favorite-btn, .card[data-post_id="${post_id}"] > .card__favorite`).addClass('in-favorite')
            favoriteItems.push(post_id)
        }
        setCookie('favorite_post_ids', favoriteItems.join(','), {expires: 3600 * 24 * 365 * 1000 + (new Date()).getTime()})
        favoriteRender()
    });

    //add to shopping cart
    $('.card__cartbtn').on('click', function (e) {
        e.preventDefault()
        const post_id = $(this).parent().parent().data('post_id');
        const post_title_ru = $(this).parent().parent().data('product_title_ru');
        const post_title_uz = $(this).parent().parent().data('product_title_uz');
        const post_code = $(this).parent().parent().data('product_code');
        const post_price = $(this).parent().parent().data('product_price');
        const post_img = $(this).parent().parent().data('post_img');
        $(this).find('img').first().fadeOut(300, function () {
            $(this).next().fadeIn(200, function () {
                setTimeout(() => {
                    $(this).fadeOut(200, function () {
                        $(this).prev().fadeIn(300)
                    })
                }, 1000)
            })
        })
        const element = shoppingcartItems.find(({id}) => id === post_id)
        if (element) {
            element.count++;
        } else {
            shoppingcartItems.push({id: post_id, count: 1, price: post_price, code: post_code, ru: post_title_ru, img: post_img, uz: post_title_uz})
        }

        setCookie('shopping_cart', JSON.stringify(shoppingcartItems), {expires: 3600 * 24 * 365 * 1000 + (new Date()).getTime()})
        shoppingcartRender(shoppingcartItems)
    })

    $('.shoppingcart-btn').click(function () {
        $('.shoppingcart-btn-wrapper').css('opacity', 0).css('visibility', 'hidden')
        $('.shoppingcart-btn > img').css('opacity', 1).css('visibility', 'visible')

        setTimeout(() => {
            $('.shoppingcart-btn-wrapper').css('opacity', 1).css('visibility', 'visible')
            $('.shoppingcart-btn > img').css('opacity', 0).css('visibility', 'hidden')
        }, 1500)

        const element = shoppingcartItems.find(({id}) => id === product.id)
        const count = Number($('.product__buttons > .number > .number-text').val())

        if (element) {
            element.count += count;
        } else {
            shoppingcartItems.push({id: product.id, count: count, price: product.price, code: product.code, ru: product.title_ru, uz: product.title_uz, img: product.img})
        }

        setCookie('shopping_cart', JSON.stringify(shoppingcartItems), {expires: 3600 * 24 * 365 * 1000 + (new Date()).getTime()})
        shoppingcartRender(shoppingcartItems)
    })

    function favoriteRender() {
        if (favoriteItems.length === 0)
            $('.header__nav-favorite').removeClass('selected')
        else
            $('.header__nav-favorite').addClass('selected')

        if ($('#favorite_count').length !== 0)
            $('#favorite_count').html(`.header__nav-favorite.selected:after{content: '${favoriteItems.length}' !important;}`)
        else
            $('head').append(`<style id="favorite_count">.header__nav-favorite.selected:after{content: \'${favoriteItems.length}\' !important;}</style>`)
    }
    function shoppingcartRender(shoppingcartItems) {
        let sum = 0;
        let count = 0;

        if (shoppingcartItems.length === 0) {
            $('.header__nav-shoppingcart').removeClass('selected')
            $('ul.shoppingcart__desktop-list').html(`<li class="shoppingcart__desktop-item" style="margin-bottom: 0"><p style="font-size: 16px;color: black;opacity: 0.4">${translations.no_chose}</p></li>`)
        } else {
            $('.header__nav-shoppingcart').addClass('selected')
            let productsHtml = ''
            shoppingcartItems.forEach((product) => {
                productsHtml += `<li class="shoppingcart__desktop-item" data-post_id="${product.id}">
                                            <div class="shoppingcart__item-preview" style="background-image: url('${product.img}')"></div>
                                            <div class="shoppingcart__item-info">
                                                <div class="shoppingcart__item-code">
                                                    ${translations.code}: ${product.code}
                                                </div>
                                                <div class="shoppingcart__item-title">
                                                    ${truncateString(product[translations.current_lang], 19)}
                                                </div>
                                                <div class="shoppingcart__item-info-price shoppingcart__item-price">
                                                ${Number(product.price).toLocaleString("ru-RU")} ${translations.currency}
</div>
                                            </div>
                                            <div class="shoppingcart__item-price">
                                                ${Number(product.price).toLocaleString("ru-RU")} ${translations.currency}
                                            </div>
                                            <div class="number" data-step="1" data-min="0" data-max="1000000">
                                                <a href="#" class="number-minus">−</a>
                                                <input class="number-text" type="text" name="count" value="${product.count}">
                                                <a href="#" class="number-plus">+</a>
                                            </div>
                                        </li>`
                sum += product.price * product.count;
                count += product.count;
            })
            $('ul.shoppingcart__desktop-list').html(productsHtml)
        }

        $('.shoppingcart__sum-result').text(`${translations.summary}: ${sum.toLocaleString("ru-RU")} ${translations.currency}`)
        if ($('#shoppinhcart_count').length !== 0)
            $('#shoppinhcart_count').html(`.header__nav-shoppingcart.selected:after{content: '${count}' !important;}`)
        else
            $('head').append(`<style id="shoppinhcart_count">.header__nav-shoppingcart.selected:after{content: \'${shoppingcartItems.length}\' !important;}</style>`)

        $('.number-text').click((e) => {
            e.stopPropagation();
        })
    }


    //close menus on document click
    $(document).click(() => {
        $('.header__desktop-menu').removeClass('header__desktop-menu--opened')
        $('.bars-catalog').removeClass('bars-catalog--hidden')
        $('.close-catalog').addClass('close-catalog--hidden')
        $('.shoppingcart__desktop-wrapper').removeClass('shoppingcart__desktop-wrapper--opened')
    })

    $('.shoppingcart__desktop').click((e) => {
        if (!$(e.target).hasClass('number-plus') && !$(e.target).hasClass('number-minus') && !$(e.target).hasClass('number-text')) {
            e.stopPropagation()
        }
    })
    $('.shoppingcart__desktop-sum').click((e) => {
        if (!$(e.target).hasClass('shoppingcart__sum-btn') && $(e.target).hasClass('shoppingcart__sum-result')) {
            e.stopPropagation()
        }
    })
    const search_input = $(".header__nav-input");
    const search_results = $(".ajax-search");

    search_input.keyup(function () {
        let search_value = $(this).val();

        if (search_value.length > 2) { // кол-во символов
            $.ajax({
                url: "/wp-admin/admin-ajax.php",
                type: "POST",
                data: {
                    "action": "ajax_search", // functions.php
                    "term": search_value
                },
                success: function (results) {
                    search_results.fadeIn(200).html(results);
                }
            });
        } else {
            search_results.fadeOut(200);
        }
    });

    // Закрытие поиска при клике вне его
    $(document).mouseup(function (e) {
        if (
            (search_input.has(e.target).length === 0) &&
            (search_results.has(e.target).length === 0)
        ) {
            search_results.fadeOut(200);
        };
    });

    //success popup
    // $('.popup-form > button').click(function (e) {
    //     e.preventDefault()
    //     $('#popup-success').addClass('overlay--opened')
    //     $('#popup1').removeClass('overlay--opened')
    // })
    $('.tel').inputmask("+\\9\\98-99-999-99-99")


    $('#lead-form').submit(function (e) {
        e.preventDefault()

        const name = $(e.currentTarget).find('input').first().val()
        const phone = $(e.currentTarget).find('input').last().val()
        const shoppingcartCookie = getCookie('shopping_cart');
        let shoppingcartItems = shoppingcartCookie ? JSON.parse(shoppingcartCookie) : []
        const products = {};
        shoppingcartItems.forEach((e) => {
            products[e.id] = e.count;
        })
        $('#popup-success').addClass('overlay--opened')
        $('#popup1').removeClass('overlay--opened')

        $.post(`${translations.url}?action=ajax_order`, {
            phone: phone,
            name: name,
            products: products
        }).done((response) => {
            $(e.currentTarget).find('input').last().val('')
            $(e.currentTarget).find('input').first().val('')
            deleteCookie('shopping_cart')
            shoppingcartItems = [];
            shoppingcartRender(shoppingcartItems)
        }).fail((err) => {
        })
    })

    $('.footer__form > form').submit(function (e) {
        e.preventDefault()
        const name = $(e.currentTarget).find('input').first().val()
        const phone = $(e.currentTarget).find('input').last().val()
        const text = $(e.currentTarget).find('textarea').val()

        $.post(`${translations.url}?action=ajax_lead`, {
            phone: phone,
            name: name,
            comment: text,
            url: window.location.href
        })
        $('#popup-success').addClass('overlay--opened')
        $('body').toggleClass('scoll-off is-compensate-for-scrollbar');
        $(e.currentTarget).find('input').first().val('')
        $(e.currentTarget).find('input').last().val('')
        $(e.currentTarget).find('textarea').val('')
    })

    const anchors = document.querySelectorAll('a[href~="#about"], a[href~="#offers"], a[href~="#hits"], a[href~="#footer"]')

    for (let anchor of anchors) {
        anchor.addEventListener('click', function (e) {
            e.preventDefault()

            const blockID = anchor.getAttribute('href').substring(1)

            document.getElementById(blockID).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            })
        })
    }
})
