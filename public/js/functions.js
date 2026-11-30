! function(o) {
	"use strict";

	function n() {
		o(".parallax").each(function() {
			var n = o(this),
				t = o(window).scrollTop(),
				a = t * e,
				a = +a.toFixed(2);
			n.hasClass("fs") ? n.css("transform", "translate3d(-50%,-" + (50 - .15 * a) + "%,0)") : n.css("transform", "translate3d(0," + a + "px,0)")
		})
	}

	function t() {
		var n = o(window).height(),
			t = o(window).scrollTop(),
			a = t + n;
		o.each(i, function() {
			var n = o(this),
				e = n.outerHeight(),
				i = n.offset().top - 100,
				r = i + e;
			r >= t && i <= a ? n.addClass("in-view") : n.removeClass("in-view")
		})
	}
	o("a[href!=#][data-toggle!=tab][target!=_blank][class!=anchor]").addClass("smooth"), o(".smooth-transition").animsition({
		linkElement: ".smooth",
		inDuration: 500,
		outDuration: 500
	});
	var a = o(".grid");
	a.masonry({
		itemSelector: ".grid-item",
		columnWidth: ".grid-sizer",
		percentPosition: !0,
		transitionDuration: 0
	}), o(window).on("resize", function() {
		setTimeout(function() {
			a.masonry("layout"), window.requestAnimationFrame(t)
		}, 1500)
	}), o(".mobile-nav").on("click", function(n) {
		o("body").toggleClass("menu-active")
	}), o(".menu").on("click", function(n) {
		n.stopPropagation(), o("body").addClass("active-menu"), o(".body-overlay").delay(100).fadeIn(400), o(".exit").hide(0).delay(1e3).fadeIn(400)
	}), o("html").on("click", function(n) {
		o("body").removeClass("active-menu"), o(".body-overlay").fadeOut(300)
	}), o(".nav-container").on("mouseover", function(o) {
		o.stopPropagation()
	}), o(".nav-container .exit").on("click", function(n) {
		n.preventDefault(), o("body").removeClass("active-menu"), o(".body-overlay").fadeOut(300)
	}), o(".nav-container .nav li").click(function(n) {
		n.stopPropagation();
		var t = o(this).has(".dropdown").length;
		t ? (n.preventDefault(), o(this).find(".dropdown").hasClass("active") ? o(".dropdown").removeClass("active") : (o(".dropdown").removeClass("active"), o(this).find(".dropdown").addClass("active"))) : (o("body").removeClass("active-menu"), o(".body-overlay").fadeOut(500))
	}), o("html").click(function() {
		o(".dropdown").removeClass("active")
	}), o("header").affix({
		offset: {
			top: 25
		}
	}), o(".anchor").on("click", function(n) {
		n.preventDefault(), n.stopPropagation(), o("body").removeClass("menu-active");
		var t = o(this).attr("href");
		o("html,body").animate({
			scrollTop: o(t).offset().top - 48 + "px"
		})
	});
	var e = .15;
	o(window).on("scroll", function() {
		window.requestAnimationFrame(n)
	});
	var i = o(".item");
	o(".cart-toggle").on("click", function() {
		o(".cart-container").fadeToggle()
	}), o(".add-to-cart").on("click", function(n) {
		n.stopPropagation(), o(".cart-container").fadeIn(), n.preventDefault()
	}), o(".cart").on("click", function(o) {
		o.stopPropagation()
	}), o("html").on("click", function() {
		o(".cart-container").fadeOut()
	}), o(window).on("scroll resize", function() {
		window.requestAnimationFrame(t), o(".anchor").each(function() {
			var n = "#" + o(".in-view").attr("id");
			n == o(this).attr("href") && (o(".anchor").removeClass("active"), o(this).addClass("active"))
		})
	}), o(window).load(function() {
		window.requestAnimationFrame(t)
	}), o(window).bind("pageshow", function(o) {
		o.originalEvent.persisted && window.location.reload()
	})
}(jQuery);