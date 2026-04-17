    /*
File Name: volo.js
Version: 1.0.0
Author: pixelonetry
Author URI: https://pixelonetry.com/
License: MIT
License URI: https://opensource.org/licenses/MIT
Description: Free version of JS for WordPress.org theme/plugin.
*/
  /* ==============================================
   Pixelonetry volo
  =============================================== */
(function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */
	/*global jQuery,setTimeout,setInterval,clearInterval,clearTimeout,WebKitCSSMatrix,pixelonetry */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peVolo = {	
		conf: {
			api: false,
			count: 1,
			transition: 500
		} 
	};
	
	$.extend($.easing,{
		easeOutQuad: function (x, t, b, c, d) {
			return c*((t=t/d-1)*t*t + 1) + b;
		}
	});
	
	var ua = navigator.userAgent.toLowerCase();
	var iDev = ua.match(/(iphone|ipod|ipad)/) !== null;
	var android = !iDev && ua.match(/android ([^;]+)/);
	if (android) {
		android = android[1].split(/\./);
		android = parseFloat(android.shift() + "." + android.join(""));
	} else {
		android = false;
	}
	var mobile = (iDev || android || ua.match(/(android|blackberry|webOS|opera mobi)/) !== null);
	
	var style = document.createElement("div").style;
	var prefix,prefixes = ["O","ms","Webkit","Moz"];
	var test, loop;
	var transform = false, transitionDuration = false, use3d = false;
	
	for (var i=0; i<prefixes.length;i++) {
		test = prefixes[i]+"Transform";
		if (test in style) {
			transform = test;
			prefix = prefixes[i];
			continue;
		}
	}
	
	if (transform) {
		use3d = ('WebKitCSSMatrix' in window && 'm11' in new WebKitCSSMatrix());
		test = prefix+"Transition";
		transitionDuration = (test in style) ? test : false;
	}
	
	if (!transitionDuration) {
		loop = window.requestAnimationFrame || 
			window.webkitRequestAnimationFrame || 
			window.mozRequestAnimationFrame || 
			window.oRequestAnimationFrame || 
			window.msRequestAnimationFrame ||
			function (callback) {
				setTimeout(callback,25);
			};		
	}
	
	function PeVolo(target, conf) {
		var w;
		var slides = [];
		var max;
		var wrapper;
		var current = 0;
		var from = 0;
		var to = 0;
		var begin = 0;
		var scroller;
		var isScrolling = false;
		var touchX,touchY,touchAmountX,touchAmountY,touchScrollX;
		var currentPos = 0;
		var delay = 0;
		var pausedFrom = 0;
		var mouseOver = false;
		var timer;
		var minH = 1;
		var maxH = Number.MAX_VALUE;
		var rH = "auto";
		var inited = false;
		var showAtOnce = conf.count;
		var slideWidth;
		var ptarget;
		
		// init function
		function start() {
			inited = true;
			
			target.addClass("peVolo peNeedResize");
			
			if (mobile) {
				target.addClass("peVoloMobile");
			}
			
			if (target.find("> div.peWrap:eq(0)").length === 0) {
				// no wrapper, add one
				target.wrapInner('<div class="peWrap"></div>');
			}
			
			var tokens = (target.attr("data-height") || "").split(/,| /);
			
			if (tokens[0]) {
				minH = parseInt(tokens[0],10);
			}
			
			if (tokens[1]) {
				rH = $.inArray(tokens[1],["auto","container"]) >= 0 ? tokens[1] : parseFloat(tokens[1],10);
			} 
			
			if (tokens[2]) {
				maxH = parseInt(tokens[2],10);
			}
			
			if (rH === "container") {
				ptarget = target.closest(".pe-full-page");
				ptarget = ptarget.length > 0 ? ptarget : target.parent();
				target.height(ptarget.height());
			} else if (rH === 0) {
				if (minH > 1) {
					target.height(minH);
				}
			} else if (rH === "auto") {
				var firstImg = target.find("img").not(".peCaption img").eq(0);
				if (firstImg.length > 0) {
					var iw = firstImg[0].naturalWidth || firstImg.attr("width") || firstImg.width();
					var ih = firstImg[0].naturalHeight || firstImg.attr("height") || firstImg.height();					
					rH = (iw / ih)*showAtOnce;
				} else {
					rH = 0;
				}
			}
			
			slideWidth = target.attr("data-slidewidth");
			if (slideWidth) {
				conf.slideWidth = parseInt(slideWidth,10);
			}
			
			wrapper = target.find("> div:eq(0)");
			var allSlides = wrapper.find("> div").each(addSlide);
			scroller = wrapper[0].style;
			max = slides.length;
			resize();
			wrapper.css("visibility","visible");
			allSlides.css("visibility","visible").show();
			
			if (!target.hasClass("pe-no-resize") && target.closest(".pe-no-resize").length === 0) {
				$(window).bind("resize",windowHandler);
			}
			
			target.bind("resize",windowHandler);
			
			/*
			if (target.parent().hasClass("scalable")) {
				target.parent().bind("resize",windowHandler);
			}
			*/
			
			target.bind("touchstart touchmove touchend",touchHandler);
			if (target.attr("data-autopause") !== "disabled") {
				target.bind("mouseenter mouseleave",mouseHandler);
			}
			
			if (transitionDuration) {
				target.bind(prefix.toLowerCase()+"TransitionEnd transitionend",setTimer);
			}
			setTimer();
			setTimeout(fireReady,100);
			//target.trigger("resize.pixelonetry");
			return true;

		}
		
		function fireReady() {
			target.trigger("ready.pixelonetry",{"slides":slides.length,markup:slides});
			target.triggerHandler("change.pixelonetry",{"slideIdx":1});
			$(window).trigger("pe-lazyloading-refresh");
		}

		
		function startTimer() {
			if (!inited || delay === 0) {
				return;
			}
			var pause = pausedFrom > 0 ? $.now() - pausedFrom : 0;
			pausedFrom = 0;
			pause = delay - pause;
			if (pause > 0) {
				stopTimer();
				timer = setTimeout(next,pause);				
			} else {
				next();
			}
		}
		
		function pauseTimer() {
			if (!inited) {
				return;
			}
			pausedFrom = $.now();
			stopTimer();
		}
		
		function stopTimer() {
			clearTimeout(timer);
		}
		
		function addSlide(idx,el) {
			slides.push($(el));
		}

		function resize(size) {
			if (!inited) {
				return;
			}
			size = typeof size === "undefined" ? target.width() : size;
			
			if (size === w && rH != "container") {
				return;
			}
			
			w = size;
			
			var slide,img,ratio;
			
			if (slideWidth > 0) {
				showAtOnce = Math.floor(w/slideWidth);
				showAtOnce = Math.max(1,showAtOnce);
			}
			
			if (showAtOnce > 1) {
				size = Math.floor(w/showAtOnce)*showAtOnce;
				target.css("margin-right",(w-size));
				w = size;
			}
			
			target.attr("data-show-navigation",showAtOnce < slides.length ? "yes" : "no");
			target.trigger("pe-carousel-navigation");
			
			var newH = false;
			
			if (rH > 0) {
				newH = (w/rH)/showAtOnce;
				newH = Math.max(minH,Math.min(maxH,newH));
			}
			
			if (rH === "container") {
				newH = ptarget.height();
				newH = Math.max(minH,Math.min(maxH,newH));
			}
			
			var scaler,iw,ih;
			
			for (var i = 0; i < max; i++) {
				slide = slides[i];
				slide.width(w/showAtOnce);
				if (newH) {
					// test this
					slide.height(newH);
				}
				if (slide.hasClass("scale")) {
					img = slide.find("img").not(".peCaption img").eq(0);
					if (img.length > 0) {
						img.css("max-width","none");
						if (true) {
							iw = img[0].naturalWidth || img.attr("width");
							ih = img[0].naturalHeight || img.attr("height");
							scaler = $.pixelonetry.Geom.getScaler("fillmax","center","top",w,newH,iw,ih);
							img.transform(scaler.ratio,scaler.offset.w,scaler.offset.h,iw,ih,true);
							//ratio = (w/img[0].naturalWidth)/showAtOnce;
							//console.log(scaler);
							//img[0].style[transform] = "scale("+ratio+","+ratio+")";
							//img.transform(0.5,0,0,w,h)
						} else {
							img.width(w/showAtOnce);
						}
					}
				}
			}
			wrapper.width(w*max/showAtOnce);
			
			if (newH) {
				target.height(newH);
				// test this
				wrapper.height(newH);
			}
			
			if (!isScrolling) {
				scroll(currentPos,0);
			}
			
			target.trigger("resize.pixelonetry");
		}
		
		function next() {
			if (!inited || max <= showAtOnce) {
				return;
			}
			current = (current + 1) % (max-showAtOnce+1);

			jumpTo(current);
		}
		
		function prev() {
			if (!inited || max <= showAtOnce) {
				return;
			}
			current--;
			if (current < 0) {
				current += (max-showAtOnce+1);
			}
			jumpTo(current);
		}

		
		function jumpTo(idx) {
			if (!inited) {
				return;
			}
			
			target.find(".peActiveWidget").trigger("disable.pixelonetry");
			
			current = idx;
			from = to;
			to = 100*(idx/max);
			begin = $.now();
			touchAmountX = 0;
			isScrolling = true;
			target.triggerHandler("change.pixelonetry",{"slideIdx":idx+1});
			if (transitionDuration) {
				currentPos = to;
				scroll(to,conf.transition);
			} else {
				tick();				
			}
		}
		
		function scroll(pos,duration) {
			pos =-pos;
			if (transform) {
				if (transitionDuration && typeof duration !== "undefined") {
					scroller[transitionDuration] = duration+"ms";
				}
				scroller[transform] = use3d ? "translate3d("+pos+"%,0,0)" : "translate("+pos+"%,0)";
			} else {
				wrapper.css("margin-left",parseInt(pos*(w*max/showAtOnce)/100,10));
			}
		}
		
		function tick() {
			if (touchAmountX !== 0) {
				return;
			}
			var elapsed = Math.min(conf.transition,$.now()-begin);
			var pos = $.easing.easeOutQuad(0,elapsed,from,to-from,conf.transition);
			currentPos = pos;
			scroll(pos,0);
			setTimer();
			if (elapsed < conf.transition) {
				loop(tick);
			} else {
				setTimer();
			}
		}
		
		function setTimer() {
			isScrolling = false;
			var sdelay = parseInt(slides[current].attr("data-delay"),10)*1000;
			if (sdelay > 0) {
				delay  = sdelay;
				if (mouseOver) {
					pauseTimer();
				} else {
					startTimer();					
				}
				
			}
		}

		
		function touchHandler(e) {
			var type = e.type;
			var te = e.originalEvent;
			
			
			switch (type) {
			case "touchstart":
				if(te.touches.length > 1 || te.scale && te.scale !== 1) {
					return;
				}
				touchX = te.touches[0].pageX;
				touchY = te.touches[0].pageY;
				touchAmountX = 0;
				break;
			case "touchmove":
				if(te.touches.length > 1 || te.scale && te.scale !== 1) {
					return;
				}
				stopTimer();
				touchAmountX = (te.touches[0].pageX - touchX);
				touchAmountY = Math.abs(te.touches[0].pageY - touchY);
				touchScrollX = currentPos-100*touchAmountX/(w*max);
				if (Math.abs(touchAmountX) > 2 /*|| Math.abs(touchAmountY) < 2*/) {
					e.preventDefault();
					e.stopPropagation();
				}
				scroll(touchScrollX,0);
				break;
			case "touchend":
				
				if (touchAmountX === 0) {
					return;
				}
				
				to = touchScrollX;
				
				var jumped = false;
				
				if (touchAmountX > 10 && current > 0) {
					jumped = true;
					prev();
				}
				
				if (touchAmountX < -10 && current < (max-showAtOnce)) {
					jumped = true;
					next();
				} 
				
				if (!jumped) {
					jumpTo(current);
				}
				
				touchAmountX = 0;
				
				break;
			}
		}

		function mouseHandler(e) {
			if (e.type === "mouseenter") {
				mouseOver = true;
				pauseTimer();
			} else {
				mouseOver = false;
				startTimer();
			}
		}
		
		function windowHandler(e) {
			resize();
		}

		
		function bind() {
			return target.bind.apply(target,arguments);
		}
		
		function getSlide(idx) {
			return slides[idx];
		}
		
		$.extend(this, {
			// plublic API
			bind: bind,
			show: function (idx) {
				jumpTo(idx-1);
			},
			next: next,
			prev: prev,
			pause: pauseTimer,
			resume: startTimer,
			resize: resize,
			getSlide: getSlide,
			current: function () {
				return current;
			},
			currentPos: function () {
				return currentPos;
			},
			destroy: function() {
				$(window).unbind("resize",windowHandler);
				
				target
					.unbind("touchstart touchmove touchend",touchHandler)
					.unbind("mouseenter mouseleave",mouseHandler)
					.unbind(prefix.toLowerCase()+"TransitionEnd transitionend",setTimer)
					.data("peVolo", null);
				
				target = undefined;
			}
		});
		
		// initialize
		$.pixelonetry.preloader.load(target,start);
	}
	
	// jQuery plugin implementation
	$.fn.peVolo = function(conf) {
		
		// return existing instance	
		var api = this.data("peVolo");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peVolo.conf, conf);
		
		// install the plugin for each entry in jQuery object
		this.each(function() {
			var el = $(this);
			api = new PeVolo(el, conf);
			el.data("peVolo", api); 
		});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));
   /* ==============================================
   Pixelonetry volo-skin (simpleskin)
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,location,setInterval,YT,clearInterval,clearTimeout,pixelonetry */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peVoloSimpleSkin = {	
		conf: {
			api: false
		} 
	};
	
	var ieOld = $.browser.msie && $.browser.version < 9;
	
	function PeVoloSimpleSkin(target, conf) {
		var slider;
		var slides;
		var prevC,nextC,bulletsC;
		var w,h;
		
		function resizeControls() {
			if (!w || !h || w<20 || h<20) {
				setTimeout(resize,100);
				return;
			}
			var offset = 0;
			if (nextC) {
				switch (target.attr("data-controls-arrows")) {
				case "edges":
					nextC.css({top: (h-nextC.height())/2,left: w-nextC.width()-6}).show();
					prevC.css({top: (h-prevC.height())/2,left: 6}).show();
					break;
				case "edges-full":
					nextC.css({top: 0,left: w-nextC.width()}).show();
					prevC.css({top: 0,left: 0}).show();
					nextC.height(h);
					prevC.height(h);
					// ie8
					if (ieOld) {
						prevC.find("a").height(h);
						nextC.find("a").height(h);
					}
					break;
				case "edges-buttons":
					var cw = nextC.width();
					var ch = nextC.height();
					nextC.addClass("pe-edges-buttons").css("top",(h-ch) >> 1).show();
					prevC.addClass("pe-edges-buttons").css("top",(h-ch) >> 1).show();
					
					// ie8
					if (ieOld) {
						//prevC.find("a").height(ch).width(cw);
						//nextC.find("a").height(ch).width(cw);
					}
					break;
				default:
					offset = w-nextC.width()-12;
					nextC.css({top: h-nextC.height()-8,left: offset}).show();
					offset -= (prevC.width()-2);
					prevC.css({top: h-prevC.height()-8,left: offset}).show();					
				}
				
			}
			
			if (bulletsC) {
				bulletsC.css({top: h-bulletsC.height()-12,left: 9}).show();
			}
		}
		
		function prev() {
			slider.prev();
			return false;
		}
		
		function next() {
			slider.next();
			return false;
		}
		
		function jump(el) {
			var idx = el.currentTarget.getAttribute("data-idx");
			slider.show(parseInt(idx,10)+1);
			return false;
		}
		
		function select(idx) {
			if (bulletsC) {
				bulletsC.find("a").removeClass("selected").eq(idx).addClass("selected");
			}			
		}

		
		function change(e,data) {
			select(data.slideIdx-1);
		}


		
		function buildUI() {
			if (target.attr("data-controls-arrows") != "disabled") {
				prevC = $(
					'<div class="peVoloPrev"><a href="#">%0</a></div>'
						.format(target.attr("data-icon-font")  == "enabled" ? '<i class="icon-left-open"></i>' : '')
				).find("a").click(prev).end().hide();
				
				nextC = $(
					'<div class="peVoloNext"><a href="#">%0</a></div>'
						.format(target.attr("data-icon-font") == "enabled" ? '<i class="icon-right-open"></i>' : '')
				).find("a").click(next).end().hide();
			}
			
			if (target.attr("data-controls-bullets") != "disabled") {
				bulletsC = $('<div class="peVoloBullets"></div>').hide();
				for (var i=0;i<slides;i++) {
					bulletsC.append('<a href="#" data-idx="'+i+'"></a>');
				}
				bulletsC.delegate("a","click",jump);
				select(0);	
			}
			
			if (prevC) target.prepend(prevC).prepend(nextC);
			if (bulletsC) target.prepend(bulletsC);
			resizeControls();
		}

		
		function ready(e,data) {
			slides = data.slides;
			if (slides > 1) {
				buildUI();
			}
		}
		
		function doResize() {
			w = target.width();
			h = target.height();
			resizeControls();
		}

		
		function resize() {
			doResize();
			// sometimes it's needed
			setTimeout(doResize,50);
		}

		
		
		// init function
		function start() {
			slider = target[target.attr("data-plugin") || "peVolo"]({api:true});
			
			var captions = target.peVoloCaptions({
					api:true,
					slider:slider,
					origH:parseInt(target.attr("data-orig-height"),10),
					origW:parseInt(target.attr("data-orig-width"),10),
					orig:target.attr("data-orig") 
				});
			
			slider.bind("ready.pixelonetry",ready);
			slider.bind("resize.pixelonetry",resize);
			slider.bind("change.pixelonetry",change);
		}
		
		function getSlider() {
			if (slider) {
				return slider;
			}
			return false;
		}

		
		$.extend(this, {
			// plublic API
			getSlider: getSlider,
			destroy: function() {
				target.data("peVoloSimpleSkin", null);
				target = undefined;
			}
		});
		
		// initial0ize
		start();
	}
	
	// jQuery plugin implementation
	$.fn.peVoloSimpleSkin = function(conf) {
		
		// return existing instance	
		var api = this.data("peVoloSimpleSkin");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peVoloSimpleSkin.conf, conf);
		
		// install the plugin for each entry in jQuery object
		this.each(function() {
			var el = $(this);
			api = new PeVoloSimpleSkin(el, conf);
			el.data("peVoloSimpleSkin", api); 
		});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));

 /* ==============================================
   Pixelonetry volo-captions
  =============================================== */
   (function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */
	/*global jQuery,setTimeout,setInterval,clearInterval,clearTimeout,WebKitCSSMatrix,pixelonetry */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peVoloCaptions = {	
		conf: {
			slider: false,
			origW: false,
			origH: false,
			orig: "default",
			api: false
		} 
	};
	
	
	// 0-480, 481-767, 768-980, 980 - anything
	var cssT = $.support.csstransitions;
	var cssA = $.support.cssanimation;
	var ieOld = $.browser.msie && $.browser.version < 9;
	var jwin = $(window);
		
	var properties = "";
	
	if (cssT) {
		//properties = "opacity, %0transform".format($.support.csstransitionsPrefix);
		properties = "opacity";
	}
		
	function PeVoloCaptions(target, conf) {
		var w,h,cw,ch;
		var slider;
		var slides;
		var active = {};
		var current = -1;
		var scaled = false;
		//var captionsLayer;
		
		function resizeCaption(c) {
			if (!w || !h || w<20 || h<20) {
				setTimeout(resize,100);
				return;
			}
			c = $(c);
			
			var scaler;
			
			if (c.find(".peCaptionLayer").length > 0) {
				c.css({
					"margin": 0,
					"padding": 0,
					"background": "none"
				});
				var r = 1,x = 0, y = 0;
				
				cw = parseInt(c.attr("data-orig-width"),10) || conf.origW;
				ch = parseInt(c.attr("data-orig-height"),10) || conf.origH;
				
				if (cw && ch) {
					scaler = $.pixelonetry.Geom.getScaler("fit","center","center",w,h,cw,ch);
					r = scaler.ratio;
					x = scaler.offset.w;
					y = scaler.offset.h;
				} else {
					r = h/conf.origH;
				}
				
				if (r != 1 || x !== 0 || y !== 0 || scaled) {
					c.transform(r,x,y,null,null,true);
					scaled = true;
				}
				
			} else {
				var align = (c.attr("data-align") || "bottom,left").split(",");
				scaler = $.pixelonetry.Geom.getScaler("none",align[1],align[0],w,h,c.outerWidth(),c.outerHeight());
				var co = (c.attr("data-offset") || "-20,40").split(",");
				c.css({
					"margin-top": scaler.offset.h+parseInt(co[0],10),
					"margin-left": scaler.offset.w+parseInt(co[1],10)
				});	
			}			
		}

		
		function resizeCaptions() {
			var i,j;
			for (i in active) {
				if (typeof i == "string" && active[i]) {
					for (j = 0; j<active[i].length;j++) {
						resizeCaption(active[i][j]);
					}
				}
			}
		}
		
		function removeAnimationClasses() {
			var layer = $(this);
			layer.removeClass(layer.data("transition-classes"));
		}
		
		function resize() {
			w = target.width();
			h = target.height();
			resizeCaptions();
		}
		
		/*
		function remove(el,idx) {
			slides[idx].append(active[idx]);
			delete active[idx];
		}
		*/
		
		function fadeIn(el) {
			var jel = $(el);
			
			var duration = parseFloat(jel.attr("data-duration") || 0.5);
			var delay = parseFloat(jel.attr("data-delay") || 0);
			var layers = jel.find(".peCaptionLayer");
			var i,layer,x,y,tClass,cmd;
			
			if (layers.length > 0) {
				
				jel.addClass("pe-has-layers");
								
				for (i=0;i<layers.length;i++) {
					layer = layers.eq(i);
					
					duration = parseFloat(layer.attr("data-duration"),10) || 1;
					delay = parseFloat(layer.attr("data-delay"),10) || 0;
					
					
					if ((cmd = layer.attr("data-command"))) {
						if (typeof slider[cmd] === "function") {
							if (delay) {
								setTimeout(function () {
									slider[cmd]();
								},delay*1000);
							} else {
								slider[cmd]();
							}
						}
						//continue;
					}
										
					x = parseInt(layer.attr("data-x"),10) || 0;
					y = parseInt(layer.attr("data-y"),10) || 0;
					
					//conf.orig = "center";
					
					if (conf.orig === "center" || layer.attr("data-origin") === "center") {
						
						if (h <= 400 && y < 0) {
							//alert("here");
							//y = 0;
						}
						
						x += (cw - layer.width()) >> 1; 
						y += (ch - layer.height()) >> 1;
					}
					
					layer.css({
						"left": x+"px",
						"top": y+"px"
					});
					
					if (cssA) {
						layer[0].style[cssA+"Delay"] = delay + "s";
						layer[0].style[cssA+"Duration"] = duration + "s";
						tClass = "animated ";
						tClass += layer.attr("data-transition") || "peZoom";
						// workaround for some chrome version which reach 100% cpu usage in a background tab
						// disabled for now, in case they fix
						//layer.one("webkitAnimationEnd",removeAnimationClasses);
						layer.addClass(tClass).data("transition-classes",tClass);
					} else {
						//layer.stop().css("opacity",0).delay(delay*1000).animate({opacity:ieOld ? 1 : 1},Math.min(duration,1)*1000);
						layer.stop().css("opacity",0).delay(delay*1000).animate({opacity:1},ieOld ? 0 : Math.min(duration,1)*1000);
					}
					
				}
				
				jel.css("opacity",1);
				
			} else {
				if (cssT) {
					el.style[cssT+"Property"] = properties;
					el.style[cssT+"Duration"] = duration + "s";
					el.style[cssT+"Delay"] = delay + "s";
					jel.css("opacity",1);
					jel.transform(1,0,0,w,h);
				} else {
					jel.stop().delay(delay*1000).animate({opacity:1,left:0,top:0},Math.min(duration,1)*1000);
				}
			}
			jel.find("img").addClass("pe-lazyloading-forceload");
			jwin.triggerHandler("pe-lazyloading-refresh");
		}
		
		function fadeOut(el) {
			var jel = $(el);
			if (cssT) {
				el.style[cssT+"Property"] = "opacity";
				el.style[cssT+"Delay"] = "0s";
				el.style[cssT+"Duration"] = "0.5s";	
				jel.css("opacity",0);	
			} else {
				jel.stop().animate({opacity:0},500);
			}
			//console.log(el);
		}
		
		function killCaption(i) {
			if (active[i].hasClass('pe-caption-persistent')) {
				return;
			}
			var j, layers;
			if (cssT) {
				layers = active[i].find("> div.peCaptionLayer");
				for (j=0;j<layers.length;j++) {
					layers.eq(j).removeClass(layers.eq(j).data("transition-classes"));
				}		
			}
			slides[i].append(active[i]);
			active[i] = false;
		}
		
		function clean(force) {
			var i,j,layers;
			for (i in active) {
				if (typeof i == "string" && i != current && active[i]) {
					killCaption(i);
				}
			}
		}
		
		function setTransition(el) {
			el = $(el);
			el.fadeTo(0,0);
			var left = 0, top = 0;
			switch (el.attr("data-transition")) {
			case "flyRight":
				left = 100;
				break;
			case "flyLeft":
				left = -100;
				break;
			case "flyTop":
				top = -100;
				break;
			case "flyBottom":
				top = 100;
				break;
			}
			if (cssT) {
				el.transform(1,left,top,w,h);
			} else {
				el.css({left:left,top:top});
			}

		}

		
		function change(e,data) {
			var i,j,idx = data.slideIdx-1;
			
			if (idx === current) {
				return;
			}
			
			// detect overlap: current slide was being remove when made active again (caused by fast prev/next)
			if (active[idx]) {
				current = -1;
				// destroy anything with no mercy
				clean(true);
			} 
			
			var c = slides[idx].find(".peCaption");
			
			for (i = 0; i<c.length;i++) {
				setTransition(c[i]);
			}
			
			c.fadeTo(0,0);
			target.prepend(c);
						
			current = idx;
			var persistent = false;
			
			if (!(active[idx] && active[idx].hasClass('pe-caption-persistent'))) {
				active[idx] = c;
			} else {
				persistent = true;
			}
			
			resize();
			
			for (i in active) {
				if (typeof i == "string" && i != idx && active[i]) {
					if (active[i].hasClass('pe-caption-persistent')) {
						continue;
					}
					for (j = 0; j<active[i].length;j++) {
						fadeOut(active[i][j]);
					}
				}
			}
			
			setTimeout(clean,500);
			
			for (i = 0; i<c.length;i++) {
				fadeIn(c[i]);
			}	
			
			if (!persistent) {
				active[idx] = c;
			}
		}
		
		function ready(e,data) {
			slides = data.markup;
		}
		
		// init function
		function start() {
			if (conf.slider) {
				link(conf.slider);
			}
		}
		
		function link(s) {
			slider = s;
			slider.bind("ready.pixelonetry",ready);
			slider.bind("resize.pixelonetry",resize);
			slider.bind("change.pixelonetry",change);
		}
		
		$.extend(this, {
			// plublic API
			link: link,
			destroy: function() {
				target.data("peVoloCaptions", null);
				target = undefined;
			}
		});
		
		// initialize
		start();
	}
	
	// jQuery plugin implementation
	$.fn.peVoloCaptions = function(conf) {
		
		// return existing instance	
		var api = this.data("peVoloCaptions");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peVoloCaptions.conf, conf);
		
		// install the plugin for each entry in jQuery object
		this.each(function() {
			var el = $(this);
			api = new PeVoloCaptions(el, conf);
			el.data("peVoloCaptions", api); 
		});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));