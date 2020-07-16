$(function () {
	'use strict';

	var windo = $(window);

	/* pre-load js */
	windo.on('load', function () {
		$("#preloader").delay(1000).fadeOut(800);
	});

	/* Scroll spy */
	$('body').scrollspy({
		target: ".my_nav",
		offset: 81
	});

	/* back to top button*/
	var HtmlBody = $('html, body'),
		backtotop = $("#backtotop");

	backtotop.on('click', function () {
		HtmlBody.animate({
			scrollTop: 0
		}, 2000);
	});

	/* Navbar Scroll js */
	var my_nav = $(".my_nav"),
		ofset = my_nav.offset().top;

	windo.on('scroll', function () {
		var scrltop = windo.scrollTop();
		// Back to top button

		if (scrltop > 200) {
			backtotop.fadeIn();
		} else {
			backtotop.fadeOut();
		}

		$('[data-parallax="image"]').each(function() {
            var actualHeight = $(this).position().top;
            var speed = $(this).data('parallax-speed');
            var reSize = actualHeight - $(window).scrollTop();
            var makeParallax = -(reSize / 2);
            var posValue = makeParallax + "px";
            $(this).css({
                backgroundPosition: '50% ' + posValue,
            });
        });
	});


    $('[data-parallax="image"]').each(function() {
        $(this).css({
            backgroundSize: 'cover',
            backgroundRepeat: 'no-repeat',
        });
    });
	/* background images*/
	$('[data-bg-image]').each(function() {
        var img = $(this).data('bg-image');
        $(this).css({
            background: 'url(' + img + ')',
        });
    });

	/* smooth Scroll */
	$('a[href*=\\#]:not([href=\\#])').on('click', function () {
		if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && location.hostname === this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {
				HtmlBody.animate({
					scrollTop: target.offset().top - 70
				}, 1000);
				return false;
			}
		}
	});
});