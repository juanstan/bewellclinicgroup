/*
File Name: main.js
Version: 1.0.0
Author: pixelonetry
Author URI: https://pixelonetry.com/
License: MIT
License URI: https://opensource.org/licenses/MIT
Description: Free version of JS for WordPress.org theme/plugin.
*/

 /* ==============================================
  Main Elements Boot
  =============================================== */
/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval */
var pixelonetry = window.pixelonetry || {
	classes: {},
	targets: {}
};

 /* ==============================================
   Pixelonetry Utils browser
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,Image */
	
	// jquery 1.9.x fix start 
	var browser,matched;
	
	function uaMatch(ua) {
		ua = ua.toLowerCase();

		var match = /(chrome)[ \/]([\w.]+)/.exec( ua ) ||
			/(webkit)[ \/]([\w.]+)/.exec( ua ) ||
			/(opera)(?:.*version|)[ \/]([\w.]+)/.exec( ua ) ||
			/(msie) ([\w.]+)/.exec( ua ) ||
		  ua.indexOf("compatible") < 0 && /(mozilla)(?:.*? rv:([\w.]+)|)/.exec( ua ) ||
		  [];

		return {
			browser: match[ 1 ] || "",
			version: match[ 2 ] || "0"
		};
	}
	

	if ( !jQuery.browser ) {
		matched = uaMatch( navigator.userAgent );
		browser = {};

		if ( matched.browser ) {
			browser[ matched.browser ] = true;
			browser.version = matched.version;
		}

		// Chrome is Webkit, but Webkit is also Safari.
		if ( browser.chrome ) {
			browser.webkit = true;
		} else if ( browser.webkit ) {
			browser.safari = true;
		}

		jQuery.browser = browser;
	}
	// fix end
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	var ua = navigator.userAgent.toLowerCase();
	var iDev = ua.match(/(iphone|ipod|ipad)/) !== null;
	var android = !iDev && ua.match(/android ([^;]+)/);
	var webkit = ua.match("webkit") !== null;
	if (android) {
		android = android[1].split(/\./);
		android = parseFloat(android.shift() + "." + android.join(""));
	} else {
		android = false;
	}
	var mobile = (iDev || android || ua.match(/(android|blackberry|webOS|opera mobi)/) !== null);

	
	$.pixelonetry.browser = {
		iDev: iDev,
		android: android,
		mobile: mobile,
		webkit: webkit
	};
	
	
}(jQuery));

/* ==============================================
   Pixelonetry MENU
  =============================================== */
		
  

/* ==============================================
   Pixelonetry LAZY LOAD
  =============================================== */
  (function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */
	/*global jQuery,setTimeout,location,setInterval,YT,clearInterval,clearTimeout,pixelonetry */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peLazyLoading = {	
		conf: {
			api: false
		} 
	};
	
	var jwin = $(window);
	var scroller = false;
	var hires = window.devicePixelRatio >= 1.5;
	
	$(function () {
		scroller = $(".scroller > .scroll-content");
		scroller = scroller.length === 0 ? false : scroller;
	});
	
	function PeLazyLoading(target, conf) {
		
		var top, bottom, refresh = true,counter = 0;
		
		function checkIfLoaded(idx,el) {
			if (el.peLoading || el._peLoaded) {
				return;
			}
			
			el = target.eq(el.peIDX);
			
			if (!el.hasClass("pe-lazyloading-forceload")) {
				var y = (refresh || !el.data("pe-lazyload-top")) ?  (el.data("pe-lazyload-forced-top") ? el.data("pe-lazyload-forced-top") : el.offset().top) : el.data("pe-lazyload-top");
				el.data("pe-lazyload-top",y);
			
				var h = (refresh || !el.data("pe-lazyload-height")) ? el.height() : el.data("pe-lazyload-height");
				el.data("pe-lazyload-height",h);
									
				if ((y+h) < top || y > bottom) {
					return;
				}
			}
			
			el.triggerHandler("pe-lazyload-load");
		}
		
		function loaded() {
			var el = target.eq(this.idx);
			el.attr("src",this.src);
			el.addClass("pe-lazyload-loaded").triggerHandler("pe-lazyload-loaded");
			el.fadeTo($.pixelonetry.browser.mobile ? 0 : 200,1);
			//el.fadeTo(200,1);
			el[0].peLoaded = true;
			this.src = "";
			counter--;
			//el.addClass("animated fadeIn");
		}

		
		function load() {
			var idx = this.peIDX;
			var el = target.eq(idx);
			this.peLoading = true;
			var img = $("<img />");
			img[0].idx = this.peIDX;
			var src = hires ? el.attr("data-original-hires") : el.attr("data-original");
			// fallback if no hires image is defined
			src = src || el.attr("data-original");
			img.one("load",loaded).attr("src",src);
		}
		
		function init(idx) {
			this.peLoading = false;
			this.peLoaded = false;
			this.peIDX = idx;
			counter++;
			target.eq(idx).css("opacity",0).addClass("pe-lazyload-inited");
		}

		
		function update() {
			if (counter === 0) {
				destroy();
				return true;
			} 
			top = scroller ? scroller.scrollTop() : 0;
			top += jwin.scrollTop();
			bottom = top + (window.innerHeight ? window.innerHeight : jwin.height());
			refresh = true;
			target.each(checkIfLoaded);
			return true;
		}
		
		function destroy() {
			jwin.off("scroll pe-lazyloading-refresh", update);
			if (scroller) {
				scroller.off("scroll",update);
			}
			
			if (target) {
				target.off("pe-lazyload-load");
				target.data("peLazyLoading", null);
				target = undefined;
			}
		}

		
		// init function
		function start() {
			target.each(init);
			target.on("pe-lazyload-load",load);
			$(update);
			jwin.on("scroll pe-lazyloading-refresh", update);
			if (scroller) {
				scroller.on("scroll",update);
			}
		}
		
		$.extend(this, {
			// plublic API
			destroy: destroy
		});
		
		// initialize
		start();
	}
	
	// jQuery plugin implementation
	$.fn.peLazyLoading = function(conf) {
		
		// return existing instance	
		var api = this.data("peLazyLoading");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peLazyLoading.conf, conf);
		
		//this.each(function() {
			var el = $(this);
			api = new PeLazyLoading(el, conf);
			el.data("peLazyLoading", api); 
		//});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));

/* ==============================================
   Pixelonetry Theme Utils
  =============================================== */
  /*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
/*global jQuery,setTimeout,location,setInterval,YT,clearInterval,clearTimeout,pixelonetry,ajaxurl */

String.prototype.format = function() {
    var formatted = this;
    for (var i = 0; i < arguments.length; i++) {
        var regexp = new RegExp('%'+i, 'gi');
        formatted = formatted.replace(regexp, arguments[i]);
    }
    return formatted;
};
  /* ==============================================
   Pixelonetry Utils geom
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};

	$.pixelonetry.Geom = {
		getScaler: function (scaleMode,halign,valign,w,h,tw,th) {
			
			var info = {};
			
			var rw = w/tw;
			var rh = h/th;
			var r;
			
			// get scale ratio
			if (typeof scaleMode  == 'string') {
				switch (scaleMode) {
					case "fill":
					case "fillmax":
						r = rw > rh ? rw : rh;
						if (scaleMode == "fill") {r = Math.min(1,r);}
					break;
					case "fit":
					case "fitmax":
						r = rw < rh ? rw : rh;
						if (scaleMode == "fit") {r = Math.min(1,r);}
					break;
					case "none":
						r = 1;
					break;
				}
			} else {
				r = scaleMode;
			}
			
			// scale ration
			info.ratio = r;
			
			info.diff = {};
			info.offset = {};
			info.align = {w:halign,h:valign};
			
			// now compute offset with requested alignment
			//with (info) {
			
			var diff = info.diff;
			var offset = info.offset;
			
			diff.w = offset.w = Math.round((w-tw*r)*10000)/10000;
			diff.h = offset.h = Math.round((h-th*r)*10000)/10000;
			
			switch (halign) {
				case "center":
				offset.w = diff.w / 2;
				break;
				case "left":
					offset.w = 0;
				break;
			}
		
			switch (valign) {
				case "center":
					offset.h = diff.h / 2;
				break;
				case "top":
					offset.h = 0;
				break;
			}
				
			//}
			
			
			// return the scaler object
			return info;
		},
		
		// split a string in object
		splitProps : function(comma,numeric) {
			var token = comma.split(/,/);
			
			return numeric ? { h:parseFloat(token[0]), w:parseFloat(token[1])} : { h:token[0], w:token[1]};
		}
	};
		
}(jQuery));

  /* ==============================================
   Pixelonetry Utils Preloader
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	if ($.pixelonetry.preloader) {
		return;
	}
	
	function loaded(e) {
		var image = $(e.currentTarget);
		//var loaderInfo = image.data("peUtilsLoader");
		var loaderInfo;
		
		while (image.data("peUtilsLoader") && (loaderInfo = image.data("peUtilsLoader").shift())) {
			if (--loaderInfo.total <= 0) {
				var cb = loaderInfo.callback;
				var target = loaderInfo.target;
				image.unbind("load error",loaded);
				if (typeof cb === "function") {
					cb(target);					
				}
			}
		}
	}
	
	var preloader = $.pixelonetry.preloader = {
			load: function (el,callback,noreplace) {
				el = (el instanceof jQuery) ? el : $(el);
				var images = (el[0].tagName.toLowerCase() == "img") ? [el[0]] : el.find("img").get();
			
				var image;
				var list = [];
				var complete;
			
				while ((image = images.shift())) {
					complete = image.complete;
					try {
						if (!(image.src && complete && !(image.src.match(/blank.png$/i) !== null && image.getAttribute("data-src")))) {
							list.push(image);
						}
					} catch (x) {
					}					
				}
				
				if (list.length > 0) {
					var loaderInfo = {
							target: el,
							callback: callback,
							total: list.length
						};
					
					while ((image = list.shift())) {
					
						image = $(image);
					
						if (!noreplace && $.browser.msie && image[0].src.match(/blank.png$/i) !== null) {
							image.removeAttr("src");
							image.replaceWith(image.clone());
							if (!image.attr("data-src")) {
								// nothing to be loaded here
								loaderInfo.total--;
								//continue;
							}
						}
				
						if (image.data("peUtilsLoader")) {
							image.data("peUtilsLoader").push(loaderInfo);
						} else {
							image.data("peUtilsLoader",[loaderInfo]);
						}
						
						image
							.one("load error",loaded);
						 
						if (image.attr("data-src")) {
							image.attr("src",image.attr("data-src"));
							image.removeAttr("data-src");
						} else if ($.browser.msie) {
							image.attr("src",image.attr("src"));
						}
						
						image = undefined;
						
					}
				} else {
					callback(el);
				}		
			},
			clear: function(el,callback) {
				el = (el instanceof jQuery) ? el : $(el);
				var images = (el[0].tagName.toLowerCase() == "img") ? [el[0]] : el.find("img").get();
				var image,loaderInfo,cb;
				while ((image = images.shift())) {
					image = $(image);
					while (image.data("peUtilsLoader") && (loaderInfo = image.data("peUtilsLoader").shift())) {
						cb = loaderInfo.callback;
						if (cb === callback) {
							loaderInfo.callback = false;
							break;
						}
					}
				}

			}
		};
		
}(jQuery));
		
  /* ==============================================
   Pixelonetry Utils Transition
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,Image */
	
	
	var a = (new Image()).style,b = 'ransition',c,e,d='nimation',t; 

	t = $.support.csstransitions = 
		(c = 't' + b) in a && c ||
		(c = 'webkitT' + b) in a && c || 
		(c = 'MozT' + b) in a && c || 
		(c = 'OT' + b) in a && c ||
		(c = 'MST' + b) in a && c || 
		false;
	
	$.support.cssanimation = 
		(e = 'a' + d) in a && e ||
		(e = 'webkitA' + d) in a && e || 
		(e = 'MozA' + d) in a && e || 
		(e = 'OA' + d) in a && e ||
		(e = 'MSA' + d) in a && e || 
		false;
	
	$.support.csstransitionsEnd = (t == "MozTransition" && "transitionend") || (t == "OTransition" && (parseInt(jQuery.browser.version,10) >= 12 ? "otransitionend" : "oTransitionEnd")) || (t == "transition" && "transitionend") || (t && t+"End");
	$.support.csstransitionsPrefix = {
		"MozTransition" : "-moz-",
		"webkitTransition" : "-webkit-",
		"OTransition" : "-o-",
		"MSTransition" : "-ms-"
	}[t] || "";
	var an = $.support.cssanimation;
	$.support.cssanimationEnd = an ? (an === "animation" ? "animationend" : an+'End') : false;
		
	//(t == "MozTransition" && "-moz-") || (t == "OTransition" && "-o-") || (t && t+"End");
		
	
}(jQuery));

  /* ==============================================
   Pixelonetry Transform
  =============================================== */

  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout,WebKitCSSMatrix */

	var origin = "0px 0px";
	// nearest
	var scalingMode = "bilinear";

	/*
		very stripped down version of 
		https://github.com/heygrady/transform/blob/master/README.md
	*/
	
	var rmatrix = /progid:DXImageTransform\.Microsoft\.Matrix\(.*?\)/;
	
	// Steal some code from Modernizr
	var m = document.createElement( 'modernizr' ),
		m_style = m.style;
		
	/**
	 * Find the prefix that this browser uses
	 */	
	function getVendorPrefix() {
		var property = {
			transformProperty : '',
			MozTransform : '-moz-',
			WebkitTransform : '-webkit-',
			OTransform : '-o-',
			msTransform : '-ms-'
		};
		for (var p in property) {
			if (typeof m_style[p] != 'undefined') {
				return property[p];
			}
		}
		return null;
	}
	
	function supportCssTransforms() {
		var props = [ 'transformProperty', 'WebkitTransform', 'MozTransform', 'OTransform', 'msTransform' ];
		for ( var i in props ) {
			if ( m_style[ props[i] ] !== undefined  ) {
				return true;
			}
		}
		return false;
	}
		
	// Capture some basic properties
	var vendorPrefix			= getVendorPrefix(),
		transformProperty		= vendorPrefix !== null ? vendorPrefix + 'transform' : false,
		transformOriginProperty	= vendorPrefix !== null ? vendorPrefix + 'transform-origin' : false;
	
	// store support in the jQuery Support object
	$.support.csstransforms = supportCssTransforms();
	
	$.support.hw3dTransform = ('WebKitCSSMatrix' in window && 'm11' in new WebKitCSSMatrix());

	// IE9 public preview 6 requires the DOM names
	if (vendorPrefix == '-ms-') {
		transformProperty = 'msTransform';
		transformOriginProperty = 'msTransformOrigin';
	}

	function transform(el,ratio,dx,dy,w,h,noFilter,forceCompat) {
		if ($.support.csstransforms && !forceCompat) {
			var offs;
			var unit="px";
			
			if (typeof dx === "string" && dx.indexOf("%") > 0) {
				unit = "%";
			} else if (w && h && (parseInt(dx,10) != dx || parseInt(dy,10) != dy)) {
				dx=100*dx/w;
				dy=100*dy/h;
				
				dx=parseInt(dx*1000,10)/1000;
				dy=parseInt(dy*1000,10)/1000;
				
				unit="%";
			} else {
				dx = parseInt(dx,10);
				dy = parseInt(dy,10);
			}
			
			if ($.support.hw3dTransform) {
				offs = (dx !== undefined ) ? "translate3d("+dx+unit+","+dy+unit+",0) " : "translateZ(0) ";
			} else {
				offs = (dx !== undefined ) ? "translate("+dx+unit+","+dy+unit+") " : "";
			}
			
			$(el).css(transformOriginProperty,origin).css(transformProperty,offs+"scale("+ratio+")");
			
		} else if (!noFilter && !forceCompat && $.browser.msie) {
			var style = el.style;
			var matrixFilter = 'progid:DXImageTransform.Microsoft.Matrix(FilterType="'+scalingMode+'",M11='+ratio+',M12=0,M21=0,M22='+ratio+',Dx='+dx+',Dy='+dy+')';
			var filter = style.filter || $.curCSS( el, "filter" ) || "";
			style.filter = rmatrix.test(filter) ? filter.replace(rmatrix, matrixFilter) : filter ? filter + ' ' + matrixFilter : matrixFilter;
		} else {
			$(el)
				.width(w*ratio)
				.height(h*ratio)
				.css({
					"margin-left": dx+"px",
					"margin-top": dy+"px"
				});
		}
	}

	$.fn.transform = function(ratio,dx,dy,w,h,noFilter,forceCompat) {
		
		this.each(function() {
			transform(this,ratio,dx,dy,w,h,noFilter,forceCompat);
		});
		
		return this;		 
	};	
		
}(jQuery));

  /* ==============================================
   pixelonetry utils youtube
  =============================================== */
(function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout,YT */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	if ($.pixelonetry.youtube) {
		return;
	}
	
	var loading = false;
	var player = window.YT && window.YT.Player;
	var list = []; 
	
	function externallyLoaded() {
		player = YT.Player;
	}
	
	function callbacks() {
		for (var i=0;i<list.length;i++) {
			list[i](player);
		}
	}
	
	function loadPlayer() {
		if (loading) {
			return;
		}
		loading = true;
		var tag = document.createElement('script');
		tag.src = "https://www.youtube.com/player_api";
		var firstScriptTag = document.getElementsByTagName('script')[0];
		firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
		window.onYouTubePlayerAPIReady = function() {
			player = YT.Player;
			callbacks();
		};
		
	}
	
	$.pixelonetry.youtube = function(callback) {
		if (player) {
			callback(player);
		} else {
			list.push(callback);
			loadPlayer();
		}
	};
	
	jQuery(document).one("YTAPIReady",externallyLoaded);
	
}(jQuery));

/* ==============================================
   froogaloop
  =============================================== */

 var Froogaloop = function() {
    function e(a) {
        return new e.fn.init(a)
    }

    function g(a, c, b) {
        if (!b.contentWindow.postMessage) return !1;
        a = JSON.stringify({
            method: a,
            value: c
        });
        b.contentWindow.postMessage(a, h)
    }

    function l(a) {
        var c, b;
        try {
            c = JSON.parse(a.data), b = c.event || c.method
        } catch (e) {}
        "ready" != b || k || (k = !0);
        if (!/^https?:\/\/player.vimeo.com/.test(a.origin)) return !1;
        "*" === h && (h = a.origin);
        a = c.value;
        var m = c.data,
            f = "" === f ? null : c.player_id;
        c = f ? d[f][b] : d[b];
        b = [];
        if (!c) return !1;
        void 0 !== a && b.push(a);
        m && b.push(m);
        f && b.push(f);
        return 0 < b.length ? c.apply(null, b) : c.call()
    }

    function n(a, c, b) {
        b ? (d[b] || (d[b] = {}), d[b][a] = c) : d[a] = c
    }
    var d = {},
        k = !1,
        h = "*";
    e.fn = e.prototype = {
        element: null,
        init: function(a) {
            "string" === typeof a && (a = document.getElementById(a));
            this.element = a;
            return this
        },
        api: function(a, c) {
            if (!this.element || !a) return !1;
            var b = this.element,
                d = "" !== b.id ? b.id : null,
                e = c && c.constructor && c.call && c.apply ? null : c,
                f = c && c.constructor && c.call && c.apply ? c : null;
            f && n(a, f, d);
            g(a, e, b);
            return this
        },
        addEvent: function(a, c) {
            if (!this.element) return !1;
            var b = this.element,
                d = "" !== b.id ? b.id : null;
            n(a, c, d);
            "ready" != a ? g("addEventListener", a, b) : "ready" == a && k && c.call(null, d);
            return this
        },
        removeEvent: function(a) {
            if (!this.element) return !1;
            var c = this.element,
                b = "" !== c.id ? c.id : null;
            a: {
                if (b && d[b]) {
                    if (!d[b][a]) {
                        b = !1;
                        break a
                    }
                    d[b][a] = null
                } else {
                    if (!d[a]) {
                        b = !1;
                        break a
                    }
                    d[a] = null
                }
                b = !0
            }
            "ready" != a && b && g("removeEventListener", a, c)
        }
    };
    e.fn.init.prototype = e.fn;
    window.addEventListener ? window.addEventListener("message", l, !1) : window.attachEvent("onmessage", l);
    return window.Froogaloop =
        window.$f = e
}();

   /* ==============================================
   pixelonetry.utils.vimeo
  =============================================== */
(function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout,location,Froogaloop */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	if ($.pixelonetry.vimeo) {
		return;
	}
	
	var playerID=0;
	
	function VimeoPlayer(target,conf) {
		
		var self = this;
		var player;

		function start() {
			playerID++;
			
			var iframe = $('<iframe id="pe_vimeo_player'+playerID+'" src="https://player.vimeo.com/video/'+conf.videoId+'?autoplay='+(conf.playerVars.autoplay ? 1 : 0)+'&loop='+(conf.playerVars.loop ? 1 : 0)+'&api=1&player_id=pe_vimeo_player'+playerID+'&origin='+location.href.match(/:\/\/(.[^\/]+)/)[1]+'" width="'+conf.width+'" height="'+conf.height+'" frameborder="0"></iframe>')[0];
			$(target).append(iframe);
			player = new Froogaloop(iframe);
			player.addEvent("ready",ready);
			setTimeout(ready,4000);
		}
		
		
		function ready() {
			if (player) {
				player.removeEvent("ready",ready);
				$(self).trigger("video_ready.pixelonetry");
				player.addEvent("finish",ended);
			}
		}
		
		function ended() {
			$(self).trigger("video_ended.pixelonetry");
		}
		
		$.extend(self, {
			destroy: function() {
				if (player) {
					player.removeEvent("ready",ready);
					player.removeEvent("finish",ended);
					$(player.element).remove();
					delete player.element;
					player = undefined;
				}
				self = undefined;
			}
		});
		
		start();
	}
	
	$.pixelonetry.vimeo = function(callback) {
		callback(VimeoPlayer);
	};
	
}(jQuery));
  /* ==============================================
   Pixelonetry Video
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	function SimplePlayer(target,w,h,sources,poster) {
		
		var video;
		
		
		function play() {
			video[0].play();
		}
		
		video = $('<video autoplay controls="controls" preload="none" autobuffer height="'+h+'" width="'+w+'" poster="'+(poster ? poster : "")+'"></video>');
		for (var i in sources) {
			if (typeof i === "string") {
				video.append('<source src="'+sources[i].src+'" type="'+sources[i].type+'">');
			}
		}
		video.bind("click",play);
		
		target.append(video);
		setTimeout(ready,100);
		
		function ready() {
			video.triggerHandler("ready");
			video.triggerHandler("buffer");
		}

		
		function destroy() {
			video
				.unbind("click",play)
				.detach()
				.empty();
			video = undefined;
		}
		
		function addListener(type,listener) {
			video.bind(type,listener);
		}
		
		function removeListener(type,listener) {
			video.unbind(type,listener);
		}
		
		$.extend(this, {
			destroy: destroy,
			addListener: addListener,
			removeListener: removeListener
		});
		
	}

	
	$.pixelonetry.video = {	
		conf: { 
			disableFade: false,
			useVideoTag: false
		},
		getType: function(src) {
			return 'video/'+src.match(/(\w+)$/)[1].replace("ogv","ogg");
		},
		fallbackPlayer: "js/template/video/jarisplayer.swf",
		SimplePlayer: SimplePlayer
	};
	
	var iDev = navigator.userAgent.toLowerCase().match(/(iphone|ipod|ipad|android)/);
	var instances = 0;
	
	function PeVideo(t, conf) {
		var jthis = $(this);
		var target = t;
		var player;
		var checkTimer;
		var ready = false;
		
		function start() {
			switch (conf.type) {
				case "youtube":
					$.pixelonetry.youtube(youtubePlayerReady);
				break;
				case "vimeo":
					$.pixelonetry.vimeo(vimeoPlayerReady);
				break;
				case "vidly":
					localVideo([
						"http://vid.ly/"+conf.videoId+"?content=video&format=mp4",
						"http://vid.ly/"+conf.videoId+"?content=video&format=webm",
						"http://vid.ly/"+conf.videoId+"?content=video&format=ogv"
					],conf.poster);
				break;
				case "local":
					localVideo(conf.videoId,conf.poster);
				break;
			}
		} 
		
		function localVideo(srcs,poster) {
			
			var video = {};
			
			for (var i=0;i<srcs.length;i++) {
				video[i] = {
					src: srcs[i],
					type: $.pixelonetry.video.getType(srcs[i])
				};
			}
			
			if (conf.useVideoTag) {
				player = new $.pixelonetry.video.SimplePlayer(target,conf.width,conf.height,video,poster);
			} else {
				
				instances++;
				var id = 'pe_local_player_'+(instances);
				var vid = $('<div id="'+(id)+'"/>').css({
						"background-color": "black",
						"width": conf.width,
						"height": conf.height
					});
				target.html(vid[0]);	

				player = new projekktor("#"+id, {
					disableFade: conf.disableFade,
					controls: true,
					volume: 0.9,
					_width: conf.width,
					_height: conf.height,
					_autoplay: true,
					enableFullscreen: false,
					imageScaling: "fill",
					videoScaling: "aspectratio",
					//_plugins: ['Display', 'Controlbar'],
					poster: poster,
					playerFlashMP4: $.pixelonetry.video.fallbackPlayer,
					playerFlashMP3: $.pixelonetry.video.fallbackPlayer,
					playlist: [video]
				});
				
	
			}
			
			player.addListener(iDev ? 'ready' : 'buffer',localVideoBuffer);
			
		}
		
		function localVideoBuffer(value) {
			if (iDev) {
				setTimeout(fireReadyEvent,100);
				player.removeListener('ready',localVideoBuffer);
			} else if (value == "FULL" || conf.useVideoTag) {
				player.removeListener('buffer',localVideoBuffer);
				fireReadyEvent();
			}
		}
		
		function youtubePlayerReady(ytplayer) {
			var div=$("<div/>");
            target.append(div);
			player = new ytplayer(div[0], {
				height: conf.height,
				width: conf.width,
				videoId: conf.videoId,
				playerVars: {
					theme: "dark",
					wmode: "opaque",
					autohide: 1,
					enablejsapi: 1,
					origin: location.href.match(/:\/\/(.[^\/]+)/)[1],
					loop: conf.loop ? 1 : 0,
					hd: conf.hd ? 1 : 0,
					autoplay: conf.autoPlay ? 1 : 0,
					showinfo:0,
					iv_load_policy:3,
					modestbranding:1,
					showsearch:0,
					fs:0
				},
				events: {
				  'onStateChange': ytStateChange,
				  'onReady': fireReadyEvent
				}
			});
			player.peUseHD = conf.hd;
			checkTimer = setInterval(ytStateChange,250);
			if ($.browser.msie && $.browser.version < 8) {
				setTimeout(fireReadyEvent,1000);
			}
		}
		
		function fireReadyEvent() {
			if (!ready) {
				jthis.trigger("video_ready.pixelonetry");
				ready = true;
			}
		}
		
		function vimeoPlayerReady(vimeoplayer) {
			player = new vimeoplayer(target[0], {
				height: conf.height,
				width: conf.width,
				videoId: conf.videoId,
				playerVars: {
					autohide: 0,
					origin: location.href.match(/:\/\/(.[^\/]+)/)[1],
					loop: conf.loop ? 1 : 0,
					autoplay: conf.autoPlay ? 1 : 0
				}
			});
			$(player)
				.one("video_ready.pixelonetry",fireReadyEvent)
				.one("video_ended.pixelonetry",vimeoVideoEnded);
		}
		
		function vimeoVideoEnded() {
			jthis.trigger("video_ended.pixelonetry");
		}
		
		function ytStateChange() {
			if (!player) {return;}
			if (player.getPlayerState) {
				if (player.peUseHD && player.getPlaybackQuality) {
					if (player.getPlaybackQuality() != "hd720") {
						player.setPlaybackQuality("hd720");					
					}
				}				
				switch (player.getPlayerState()) {
				case YT.PlayerState.ENDED:
					jthis.trigger("video_ended.pixelonetry");
					break;
				case YT.PlayerState.PLAYING:
					if ((player.getDuration()-player.getCurrentTime()) < 0.4) {
						jthis.trigger("video_ended.pixelonetry");
					}
					break;
				}
			}
		}
		
		function resize(w,h) {
			if (player && player.setSize) {
				player.setSize({width:w, height: h});
			}
		}

		
		$.extend(this, {
			resize: resize,
			bind: function(ev,handler) {
				jthis.bind(ev,handler);
			},
			unbind: function(ev,handler) {
				jthis.unbind(ev,handler);
			},
			one: function(ev,handler) {
				jthis.one(ev,handler);
			},
			destroy: function() {
				clearInterval(checkTimer);
				if (jthis) {
					jthis.remove();
				}
				jthis = undefined;
				if (player) {
					$(player).unbind("video_ended.pixelonetry");
					
					switch (conf.type) {
						case "vidly":
						case "local":
						if (player.removeListener) {
							player.removeListener(iDev ? 'ready' : 'buffer',localVideoBuffer);
						}
						if (conf.useVideoTag) {
							if (player.destroy) {
								player.destroy();
							}	
						} else {
							if (player.selfDestruct) {
								player.selfDestruct();
							}	
						}
						break;
						default:
							if (player.destroy) {
								player.destroy();
							}
					}
				}
				player = undefined;
				target.data("peVideo", null);
				target = undefined;
				
			}
		});
		
		start();
		
		
	}
	
	// jQuery plugin implementation
	$.fn.peVideo = function(conf) {
		// return existing instance
		var api = this.data("peVideo");
		
		if (api) { 
			return api; 
		}

		conf = $.extend(true, {}, $.pixelonetry.video.conf, conf);
		
		// install kb for each entry in jQuery object
		this.each(function() {
			api = new PeVideo($(this), conf);
			$(this).data("peVideo", api); 
		});
		
		return conf.api ? api: this;		 
	};
		
}(jQuery));

   /* ==============================================
   Pixelonetry videoPlayer
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	function getInfo(url,formats,poster,size) {
		var result, type, id, i,w = false,h = false;
		
		url = url ? url : "";
		
		for (var filter in types) {
			if (typeof filter === "string" ) {
				result = url.match(types[filter]);
				if (result && result.length > 0) {
					type = filter;
					id = result[2];
					if (!poster) {
						poster = posters[type] ? posters[type].replace("$ID",id) : "";						
					}
					break;
				}	
				
			}
		}
		
		// no know source found, see if local video
		if (!id) {
			var src = url.match(local);
			if (src) {
				type = "local";
				id = [src[0]];
				if (formats) {
					formats = formats.split(",");
					for (i=0;i<formats.length;i++) {
						id.push(src[1]+formats[i]);
					}
				}
			} else {
				id = false;
			}
		}
		
		if (size) {
			var token = size.split(/x| |,/);
			w = parseInt(token[0],10) || 0;
			h = parseInt(token[1],10) || 0;
		}
		
		return {
			video: id,
			videoType: type,
			videoPoster: poster,
			videoW : w,
			videoH : h
			
		};
	}

	
	$.pixelonetry.videoplayer = {	
		conf: { 
			autoPlay: false,
			responsive: false,
			api: false
		},
		getInfo: getInfo
	};
	
	var instances = [];
	
	var types = {
			vidly: /https?:\/\/(vid.ly)\/([\w|\-]+)/i,
			youtube: /https?:\/\/(www.youtube.com\/watch\?v=|youtube.com\/watch\?v=|youtu.be\/)([\w|\-]+)/i,
			vimeo: /https?:\/\/(vimeo\.com|www\.vimeo\.com)\/([\w|\-]+)/i
		};
	
	var posters = {
			vidly: "https://cf.cdn.vid.ly/$ID/poster.jpg",
			youtube: "https://img.youtube.com/vi/$ID/0.jpg",
			vimeo: "https://vimeo.com/api/v2/video/$ID.json?callback=?"
		};
	
	var local = /(.+[^w])(mp4|webm|ogv)$/i;
	
	function PeVideoPlayer(target, conf) {
		var preview,w,h,type,id,poster;
		var container;
		var player = false;
		var instanceID;
		
		
		
		function start() {
			var info = getInfo(target[0].href,target.attr("data-formats"),target.attr("data-poster"),target.attr("data-size"));
			
			if (info.video) {
				id = info.video;
				type = info.videoType;
				poster = info.videoPoster;
			} else {
				return;
			}
			
			if (info.videoW !== false) {
				target.css({
					width: info.videoW,
					height: info.videoH
				});
			}
			
			/*
			for (var filter in types) {
				if (typeof filter === "string" ) {
					result = url.match(types[filter]);
					if (result && result.length > 0) {
						type = filter;
						id = result[2];
						poster = posters[type] ? posters[type].replace("$ID",id) : "";
						break;
					}	
					
				}
			}
			
			// no know source found, see if local video
			if (!id) {
				var src = url.match(local);
				if (src) {
					type = "local";
					id = [src[0]];
					var formats = target.attr("data-formats");
					if (formats) {
						formats = formats.split(",");
						for (i=0;i<formats.length;i++) {
							id.push(src[1]+formats[i]);
						}
					}
				} else {
					return;
				}
			}
			
			if (target.attr("data-size")) {
				var token = target.attr("data-size").split(/x| |,/);
				w = parseInt(token[0],10) || 0;
				h = parseInt(token[1],10) || 0;
				target.css({
					width: w,
					height: h
				});
			}*/
			
			
			w = info.videoW || target.width();
			h = info.videoH || target.height();
			
			var icon = $('<span class="largePlay"></span>');
			
			if (conf.responsive) {
				
				container = $("<div/>").fadeTo(0,0);
				
				target
					.append(icon)
					.removeAttr("href")
					.append(container)
					.wrap('<div class="videoWrapper sixteenBYnine '+info.videoType+'"></div>');
				
				if (target.attr("data-target") != "flare") {
					target
						.addClass("peActiveWidget")
						.bind("enable.pixelonetry ",enable)
						.bind("disable.pixelonetry ",disable)
						.bind("click",play);
				}
				
			} else {
				target
					.append(icon)
					.wrap('<div style="position: relative; overflow: hidden"></div>')
					.addClass("peActiveWidget")
					.bind("enable.pixelonetry ",enable)
					.bind("disable.pixelonetry ",disable)
					.bind("click",play);
				
				icon.css({
					left: (w-icon.width()) >> 1,
					top: (h-icon.height()) >> 1
				});
				
				container = $("<div/>").css({
					"position": "absolute",
					"z-index": 2,
					"display": "none",
					"width": w+"px",
					"height": h+"px"
				});
				
				target.parent().prepend(container);
				
			}
			
			
			
			var img = target.children("img:eq(0)");
			
			if (img.length > 0) {
				preview = img;
				poster = img.attr("src");
				posterLoaded();
			} else if (target.attr("data-poster")) {
				poster = target.attr("data-poster");
				if (conf.responsive) {
					target.parent().addClass("customCover");
				}
				getPoster();
			} else if (poster) {
				if (type == "vimeo") {
					$.getJSON(poster,vimeoPosterUrlLoaded);
				} else {
					getPoster();
				}
			} 
			
			if (($.pixelonetry.browser.mobile && target.attr("data-autoplay") != "disabled") || conf.autoPlay) {
				enable();
			}
			
		} 
		
		function vimeoPosterUrlLoaded(data) {
			poster = (data && data[0] && data[0].thumbnail_large) || false;
			if (poster) {
				getPoster();
			}
		}
		
		function getPoster() {
			preview = $("<img/>");
			preview.fadeTo(0,0).css("opacity",0).attr("data-src",poster);
			target.append(preview);
			$.pixelonetry.preloader.load(preview,posterLoaded);
		}
		
		function posterLoaded() {
			
			if (conf.responsive) {
				//preview.width("100%").height("100%").fadeTo(300,1);
				preview.width("100%").fadeTo(300,1);
				/*
				if (preview.closest("bw-images")) {
					preview.peBlackAndWhite();
				}
				*/
				return;
			}
			
			var iw = preview[0].width || preview.width();
			var ih = preview[0].height || preview.height();
		
			var scaler = $.pixelonetry.Geom.getScaler(
				"fillmax",
				"center",
				"center",
				w,
				h,
				iw,
				ih
				
			);
			
			preview.transform(scaler.ratio,scaler.offset.w,scaler.offset.h,w,h,true);
			preview.fadeTo(300,1);
		}
		
		function play(e) {
			if (player) {
				return false;
			}
			
			if (!$.pixelonetry.browser.mobile) {
				for (var i=0;i<instances.length;i++) {
					if (i != instanceID) {
						instances[i].disable();
					}
				}
			}
			
			container.show().fadeTo(0,0);
			player = container.peVideo({
				api: true,
				useVideoTag: conf.responsive && $.pixelonetry.browser.mobile,
				//useVideoTag: true,
				width: conf.responsive ? "100%" : w,
				height: conf.responsive ? "100%" : h,
				type    : type,
				videoId : id,
				poster:poster,
				hd: true,
				autoPlay:true,
				loop:true
			});
			player.one("video_ready.pixelonetry",show);
			
			target.trigger("play");
			// for testing
			//setTimeout(disable,3000);
			
			return false;
		}
		
		function show() {
			container.fadeTo(500,1);
		}
		
		function stop() {
		}
		
		function enable() {
			if (!player && ($.pixelonetry.browser.mobile || conf.autoPlay)) {
				play();
			}
		}
		
		function disable() {
			if (player) {
				if (player.destroy) {
					player.destroy();
				}
				player = false;
				container.empty().fadeTo(0,0).hide();
			}
		}
		
		
		$.extend(this, {
			enable: enable,
			disable: disable,
			destroy: function() {
				if (player && player.destroy) {
					player.destroy();
				}
				player = undefined;
				instances.splice(instanceID,1);
				target.data("peVideoPlayer", null);
				target = undefined;
				
			}
		});
		
		instanceID = instances.length;
		instances.push(this);
				
		start();
		
		
	}
	
	// jQuery plugin implementation
	$.fn.peVideoPlayer = function(conf) {
		// return existing instance
		
		var api = this.data("peVideoPlayer");
		
		if (api) { 
			return api; 
		}

		conf = $.extend(true, {}, $.pixelonetry.videoplayer.conf, conf);
		
		// install kb for each entry in jQuery object
		this.each(function() {
			api = new PeVideoPlayer($(this), conf);
			$(this).data("peVideoPlayer", api); 
		});
		
		return conf.api ? api: this;		 
	};
	
		
}(jQuery));

  /* ==============================================
   Pixelonetry Utils Ticker
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false */ 
	/*global jQuery,setTimeout,setInterval,clearInterval */

	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	if ($.pixelonetry.ticker) {
		return;
	}

	var queue = [];
	var active = 0;
	
	function now() {
		return (new Date()).getTime();
	}
		
	var tim1,tim2,tim3;
	
	var loop = window.requestAnimationFrame || 
		 window.webkitRequestAnimationFrame || 
		 window.mozRequestAnimationFrame || 
		 window.oRequestAnimationFrame || 
		 window.msRequestAnimationFrame ||
		 false;
	
	
	function tick() {
		
		var n,entry;
		if (active > 0) {
			n= now();
		
			for (var i in queue) {
				entry = queue[i];
				if (entry.paused) {
					continue;
				}
				if (n-entry.last >= entry.each) {
					entry.callback(entry.last,n);
					entry.last = n;
				}
			}
			
			if (loop) {
				loop(tick);
			}
			
		}
	}
		
	var ticker = $.pixelonetry.ticker = {
			register: function (callback,fps) {
				active++;
				
				fps = (typeof fps == "undefined") ? 33 : fps;
			
				if (fps > 0) {
					fps = parseInt(1000/fps,10);
				} else if ($.browser.mozilla) {
					fps = parseInt(1000/50,10);
				}
			
			
				//alert(fps);
			
				queue.push({"callback":callback,"last":now(),"each": fps,"delay":0});
				if (active == 1) {
					if (loop) {
						loop(tick);
					} else {
						tim1 = setInterval(tick, 16);
						tim2 = setInterval(tick, 20);
						tim3 = setInterval(tick, 30);
					}
				}
			},
			pause: function(callback) {
				for (var i in queue) {
					if (queue[i].callback == callback) {
						queue[i].paused = true;
					}
				}
			},
			resume: function(callback) {
				for (var i in queue) {
					if (queue[i].callback == callback) {
						queue[i].paused = false;
					}
				}
			},
			unregister: function (callback) {
				for (var i in queue) {
					if (queue[i].callback == callback) {
						delete queue[i];
						active--;
					}
				}
				if (active <= 0) {
					clearInterval(tim1);
					clearInterval(tim2);
					clearInterval(tim3);
				}
			}
		};
		
}(jQuery));

 /* ==============================================
  pixelonetry Background Slider
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,location,setInterval,YT,clearInterval,clearTimeout,pixelonetry,JSON */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peBackgroundSlider = {	
		conf: {
			api: false,
			wait: false
		},
		paused: false
	};
	
	function PeBackgroundSlider(target, conf) {
		
		var useTransition = $.support.csstransitionsEnd;
		var prevColor,currentColor,currentBW,jwindow;
		var jthis = $(this);
		var loading = 0;
		var align = "center,center".split(/,/);
		var scale = "fillmax";
		var w,h;
		var lock = false;
		var transitioning = false;
		var go = false;
		var images,delay,zoom;
		var idx = 0;
		var mobile = false;
		
		// init function
		function start() {
			jwindow = $(window);
			
			var attr = "data-slideshow";
			
			if (target.attr("data-mobile") === "true") {
				attr = "data-mobile-slideshow";
				mobile = true;
				zoom = 1;
			} else {
				zoom = parseFloat(target.attr("data-zoom") || 1.02); 
			}
			
			
			if ((images = target.attr(attr))) {
				try {
					images = JSON.parse(images);
				} catch (x) {
					images = images.split(",");
				}
				if (typeof images == "object") {
					delay = parseInt(target.attr("data-delay") || 7,10)*1000;
					slideshow();
				} else {
					images = false;
				}
			}

		}
		
		function slideshow() {
			if ($.pixelonetry.peBackgroundSlider.paused || ($.pixelonetry.peFlareLightbox && $.pixelonetry.peFlareLightbox.active)) {
				setTimeout(slideshow,1000);
				return;
			}
			load(images[idx],zoom != 1 ? images[idx] : null);
			idx = (idx + 1) % images.length;
		}
		
		function load(color,bw) {
			
			if ($.pixelonetry.browser.android) {
				bw = false;
			}
			
			if (transitioning) {
				if (currentColor) {
					$.pixelonetry.preloader.clear(currentColor,imageLoaded);
				}
				if (currentBW) {
					$.pixelonetry.preloader.clear(currentBW,imageLoaded);
				}				
				complete();
			}
			
			go = lock = false;
			transitioning = true;
			
			if (currentColor) {
				prevColor = currentColor.removeClass("peCurrentColor").addClass("pePrevColor");
			}
			
			loading = color ? 1 : 0;
			loading += bw ? 1 : 0;

			jthis.triggerHandler("loading.pixelonetry");

			var firefox = $.browser.mozilla;
			
			if (color) {
				currentColor = $("<img/>").addClass("peCurrentColor").attr("data-src",color);
				if (firefox) {
					currentColor.css("background-color","rgba(255,255,255,.01)");
				}
				target.append(currentColor.fadeTo(0,0)[0]);
				$.pixelonetry.preloader.load(currentColor,imageLoaded);
			} else {
				currentColor = false;
			}

			if (bw) {
				currentBW = $("<img/>").addClass("peCurrentBW").attr("data-src",bw);
				if (firefox) {
					currentBW.css("background-color","rgba(255,255,255,.01)");
				}
				target.append(currentBW.fadeTo(0,0)[0]);
				$.pixelonetry.preloader.load(currentBW,imageLoaded);
			} else {
				currentBW = false;
			}
			
			if (!loading) {
				loaded();
			}

		}
		
		function imageLoaded(c) {
			loading--;
			if (loading === 0) {
				loaded();
			}
		}

		function loaded() {
			if (lock) {
				return;
			}
			lock = true;
			jthis.triggerHandler("loaded.pixelonetry");
			if (go || !conf.wait) {
				begin();
			}
		}
		
		function gogo() {
			go = true;
			if (loading === 0) {
				begin();
			}
		}

		
		function begin() {
			getSize(currentColor);
			getSize(currentBW);
			resize();
			if (prevColor) {
				if (currentColor) {
					if (useTransition) {
						prevColor.css("opacity",0);						
					} else {
						prevColor.fadeTo(400,0);
					}
					fadeIn();
				} else {
					if (useTransition) {
						prevColor.css("opacity",0);
					} else {
						setTimeout(fadeIn,400);						
					}
				}
			} else {
				fadeIn();
			}
		}
 

		function resize() {
			w = jwindow.width();
			h = window.innerHeight ? window.innerHeight: jwindow.height();
			resizeImage(currentColor,zoom);
			//resizeImage(currentColor,1);
			resizeImage(currentBW,1);
		}
		
		function resizeImage(current,ratio) {
			if (current) {
				var iw = current.data("w");
				var ih = current.data("h");
				var scaler = $.pixelonetry.Geom.getScaler(scale,align[1],align[0],w,h,iw,ih);
				current.transform(scaler.ratio*ratio,
								  parseInt(scaler.offset.w+iw*(scaler.ratio-scaler.ratio*ratio)*0.5,10),
								  parseInt(scaler.offset.h+ih*(scaler.ratio-scaler.ratio*ratio)*0.5,10),
								  iw,
								  ih,
								  true,
								  $.pixelonetry.browser.android && $.pixelonetry.browser.android < 3);
			}
		}
		
		function getSize(current) {
			if (current) {
				current.data("w",current[0].width || current.width() || current[0].naturalWidth);
				current.data("h",current[0].height || current.height() || current[0].naturalHeight);				
			}
		}
		
		function fadeInBWImg() {
			currentBW.css("opacity",1);
		}
		
		function fadeInColorImg() {
			currentColor.css("opacity",1);
		}
		
		function fadeIn() {
			if (currentBW) {
				if (useTransition) {					
					setTimeout(fadeInBWImg,200);
				} else {
					currentBW.delay(200).fadeTo(800,1);
				}
            }
			if (currentColor) {
				if (useTransition) {
					setTimeout(fadeInColorImg,600);
					setTimeout(complete,1800);					
				} else {
					currentColor.delay(600).fadeTo(1200,1,complete);
				}
			} else {
				complete();
			}
		}
		
		function complete() {
			transitioning = false;
			
			if (prevColor) {
				prevColor.remove();
				prevColor = false;
			}
			if (currentBW) {
				currentBW.remove();
				currentBW = false;
			}
			if (jthis) {
				jthis.triggerHandler("complete.pixelonetry");				
			}
			
			if (images && images.length > 1) {
				setTimeout(slideshow,delay);
			}
		}

		function bind() {
			jthis.bind.apply(jthis,arguments);
		}
		
		function unbind() {
			jthis.unbind.apply(jthis,arguments);
		}
		
		function configure(s,a) {
			scale = s;
			align = a.split(/,/);
		}
		
		function destroy() {
			prevColor = currentColor = currentBW = jwindow = jthis = undefined;
			target.data("peBackgroundSlider", null);
			target = undefined;
		}
		
		function isMobile() {
			return mobile;
		}

		
		$.extend(this, {
			// plublic API
			load:load,
			resize:resize,
			gogo:gogo,
			bind:bind,
			unbind:unbind,
			configure:configure,
			isMobile: isMobile,
			destroy: destroy
		});
		
		// initialize
		start();
	}
	
	// jQuery plugin implementation
	$.fn.peBackgroundSlider = function(conf) {
		
		// return existing instance	
		var api = this.data("peBackgroundSlider");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peBackgroundSlider.conf, conf);
		
		// install the plugin for each entry in jQuery object
		this.each(function() {
			var el = $(this);
			api = new PeBackgroundSlider(el, conf);
			el.data("peBackgroundSlider", api);
		});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));
  /* ==============================================
   Pixelonetry flare-common (Lightbox)
  =============================================== */
  /* ==============================================
   Pixelonetry flare-simplethumb 
  =============================================== */
  /* ==============================================
   Pixelonetry flare-gallery (Lightbox Render gallery)
  =============================================== */
  /* ==============================================
   Pixelonetry flare (Lightbox Render Image)
  =============================================== */
  /* ==============================================
   Pixelonetry volo
  =============================================== */
   /* ==============================================
   Pixelonetry volo-skin (simpleskin)
  =============================================== */
   /* ==============================================
   Pixelonetry volo-captions
  =============================================== */
   /* ==============================================
   Pixelonetry Vario
  =============================================== */
   /* ==============================================
   Pixelonetry vista
  =============================================== */
   /* ==============================================
   Pixelonetry Widgets
  =============================================== */
  (function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */ 
	/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry,$ */
	$.pixelonetry = $.pixelonetry || {};

	var items = [];
	var active = [];
	
	function Factory() {
		function add(cond,widget) {
			items.push({
				check:cond,
				widget:widget
			});
		}
		
		function build(target,controller) {
			if (target.data("peWidgets")) {
				return false;
			}
			var applied = false;
			target.data("peWidgets",true);
			var n = items.length;
			var item;
			var elem;
			for (var i=0;i<n;i++) {
				item = items[i];
				elem = item.check(target,controller);
				if (elem) {
					applied = true;
					if (item.widget) {
						active.push(new item.widget(elem));
					}
				}
			}
			return applied;
		}
		
		$.extend(this, {
			"add":add,
			"build":build
		});
	}
	
	$.pixelonetry.widgets = new Factory();
}(jQuery));
   /* ==============================================
   Pixelonetry Widgets bslinks
  =============================================== */
  
   /* ==============================================
   Pixelonetry contactForm
  =============================================== */
   /* ==============================================
   Pixelonetry widgets.contact
  =============================================== */
  /* ==============================================
   Pixelonetry widgets.bootstrap
  =============================================== */
   /* ==============================================
   jquery isotope Min
  =============================================== */
 /**
 * Isotope v1.5.25
 * An exquisite jQuery plugin for magical layouts
 * http://isotope.metafizzy.co
 *
 * Commercial use requires one-time license fee
 * http://metafizzy.co/#licenses
 *
 * Copyright 2012 David DeSandro / Metafizzy
 */

 (function(a, b, c) {
    "use strict";
    var d = a.document,
        e = a.Modernizr,
        f = function(a) {
            return a.charAt(0).toUpperCase() + a.slice(1)
        },
        g = "Moz Webkit O Ms".split(" "),
        h = function(a) {
            var b = d.documentElement.style,
                c;
            if (typeof b[a] == "string") return a;
            a = f(a);
            for (var e = 0, h = g.length; e < h; e++) {
                c = g[e] + a;
                if (typeof b[c] == "string") return c
            }
        },
        i = h("transform"),
        j = h("transitionProperty"),
        k = {
            csstransforms: function() {
                return !!i
            },
            csstransforms3d: function() {
                var a = !!h("perspective");
                if (a) {
                    var c = " -o- -moz- -ms- -webkit- -khtml- ".split(" "),
                        d = "@media (" + c.join("transform-3d),(") + "modernizr)",
                        e = b("<style>" + d + "{#modernizr{height:3px}}" + "</style>").appendTo("head"),
                        f = b('<div id="modernizr" />').appendTo("html");
                    a = f.height() === 3, f.remove(), e.remove()
                }
                return a
            },
            csstransitions: function() {
                return !!j
            }
        },
        l;
    if (e)
        for (l in k) e.hasOwnProperty(l) || e.addTest(l, k[l]);
    else {
        e = a.Modernizr = {
            _version: "1.6ish: miniModernizr for Isotope"
        };
        var m = " ",
            n;
        for (l in k) n = k[l](), e[l] = n, m += " " + (n ? "" : "no-") + l;
        b("html").addClass(m)
    }
    if (e.csstransforms) {
        var o = e.csstransforms3d ? {
                translate: function(a) {
                    return "translate3d(" + a[0] + "px, " + a[1] + "px, 0) "
                },
                scale: function(a) {
                    return "scale3d(" + a + ", " + a + ", 1) "
                }
            } : {
                translate: function(a) {
                    return "translate(" + a[0] + "px, " + a[1] + "px) "
                },
                scale: function(a) {
                    return "scale(" + a + ") "
                }
            },
            p = function(a, c, d) {
                var e = b.data(a, "isoTransform") || {},
                    f = {},
                    g, h = {},
                    j;
                f[c] = d, b.extend(e, f);
                for (g in e) j = e[g], h[g] = o[g](j);
                var k = h.translate || "",
                    l = h.scale || "",
                    m = k + l;
                b.data(a, "isoTransform", e), a.style[i] = m
            };
        b.cssNumber.scale = !0, b.cssHooks.scale = {
            set: function(a, b) {
                p(a, "scale", b)
            },
            get: function(a, c) {
                var d = b.data(a, "isoTransform");
                return d && d.scale ? d.scale : 1
            }
        }, b.fx.step.scale = function(a) {
            b.cssHooks.scale.set(a.elem, a.now + a.unit)
        }, b.cssNumber.translate = !0, b.cssHooks.translate = {
            set: function(a, b) {
                p(a, "translate", b)
            },
            get: function(a, c) {
                var d = b.data(a, "isoTransform");
                return d && d.translate ? d.translate : [0, 0]
            }
        }
    }
    var q, r;
    e.csstransitions && (q = {
        WebkitTransitionProperty: "webkitTransitionEnd",
        MozTransitionProperty: "transitionend",
        OTransitionProperty: "oTransitionEnd otransitionend",
        transitionProperty: "transitionend"
    } [j], r = h("transitionDuration"));
    var s = b.event,
        t = b.event.handle ? "handle" : "dispatch",
        u;
    s.special.smartresize = {
        setup: function() {
            b(this).bind("resize", s.special.smartresize.handler)
        },
        teardown: function() {
            b(this).unbind("resize", s.special.smartresize.handler)
        },
        handler: function(a, b) {
            var c = this,
                d = arguments;
            a.type = "smartresize", u && clearTimeout(u), u = setTimeout(function() {
                s[t].apply(c, d)
            }, b === "execAsap" ? 0 : 100)
        }
    }, b.fn.smartresize = function(a) {
        return a ? this.bind("smartresize", a) : this.trigger("smartresize", ["execAsap"])
    }, b.Isotope = function(a, c, d) {
        this.element = b(c), this._create(a), this._init(d)
    };
    var v = ["width", "height"],
        w = b(a);
    b.Isotope.settings = {
        resizable: !0,
        layoutMode: "masonry",
        containerClass: "isotope",
        itemClass: "isotope-item",
        hiddenClass: "isotope-hidden",
        hiddenStyle: {
            opacity: 0,
            scale: .001
        },
        visibleStyle: {
            opacity: 1,
            scale: 1
        },
        containerStyle: {
            position: "relative",
            overflow: "hidden"
        },
        animationEngine: "best-available",
        animationOptions: {
            queue: !1,
            duration: 800
        },
        sortBy: "original-order",
        sortAscending: !0,
        resizesContainer: !0,
        transformsEnabled: !0,
        itemPositionDataEnabled: !1
    }, b.Isotope.prototype = {
        _create: function(a) {
            this.options = b.extend({}, b.Isotope.settings, a), this.styleQueue = [], this.elemCount = 0;
            var c = this.element[0].style;
            this.originalStyle = {};
            var d = v.slice(0);
            for (var e in this.options.containerStyle) d.push(e);
            for (var f = 0, g = d.length; f < g; f++) e = d[f], this.originalStyle[e] = c[e] || "";
            this.element.css(this.options.containerStyle), this._updateAnimationEngine(), this._updateUsingTransforms();
            var h = {
                "original-order": function(a, b) {
                    return b.elemCount++, b.elemCount
                },
                random: function() {
                    return Math.random()
                }
            };
            this.options.getSortData = b.extend(this.options.getSortData, h), this.reloadItems(), this.offset = {
                left: parseInt(this.element.css("padding-left") || 0, 10),
                top: parseInt(this.element.css("padding-top") || 0, 10)
            };
            var i = this;
            setTimeout(function() {
                i.element.addClass(i.options.containerClass)
            }, 0), this.options.resizable && w.bind("smartresize.isotope", function() {
                i.resize()
            }), this.element.delegate("." + this.options.hiddenClass, "click", function() {
                return !1
            })
        },
        _getAtoms: function(a) {
            var b = this.options.itemSelector,
                c = b ? a.filter(b).add(a.find(b)) : a,
                d = {
                    position: "absolute"
                };
            return c = c.filter(function(a, b) {
                return b.nodeType === 1
            }), this.usingTransforms && (d.left = 0, d.top = 0), c.css(d).addClass(this.options.itemClass), this.updateSortData(c, !0), c
        },
        _init: function(a) {
            this.$filteredAtoms = this._filter(this.$allAtoms), this._sort(), this.reLayout(a)
        },
        option: function(a) {
            if (b.isPlainObject(a)) {
                this.options = b.extend(!0, this.options, a);
                var c;
                for (var d in a) c = "_update" + f(d), this[c] && this[c]()
            }
        },
        _updateAnimationEngine: function() {
            var a = this.options.animationEngine.toLowerCase().replace(/[ _\-]/g, ""),
                b;
            switch (a) {
                case "css":
                case "none":
                    b = !1;
                    break;
                case "jquery":
                    b = !0;
                    break;
                default:
                    b = !e.csstransitions
            }
            this.isUsingJQueryAnimation = b, this._updateUsingTransforms()
        },
        _updateTransformsEnabled: function() {
            this._updateUsingTransforms()
        },
        _updateUsingTransforms: function() {
            var a = this.usingTransforms = this.options.transformsEnabled && e.csstransforms && e.csstransitions && !this.isUsingJQueryAnimation;
            a || (delete this.options.hiddenStyle.scale, delete this.options.visibleStyle.scale), this.getPositionStyles = a ? this._translate : this._positionAbs
        },
        _filter: function(a) {
            var b = this.options.filter === "" ? "*" : this.options.filter;
            if (!b) return a;
            var c = this.options.hiddenClass,
                d = "." + c,
                e = a.filter(d),
                f = e;
            if (b !== "*") {
                f = e.filter(b);
                var g = a.not(d).not(b).addClass(c);
                this.styleQueue.push({
                    $el: g,
                    style: this.options.hiddenStyle
                })
            }
            return this.styleQueue.push({
                $el: f,
                style: this.options.visibleStyle
            }), f.removeClass(c), a.filter(b)
        },
        updateSortData: function(a, c) {
            var d = this,
                e = this.options.getSortData,
                f, g;
            a.each(function() {
                f = b(this), g = {};
                for (var a in e) !c && a === "original-order" ? g[a] = b.data(this, "isotope-sort-data")[a] : g[a] = e[a](f, d);
                b.data(this, "isotope-sort-data", g)
            })
        },
        _sort: function() {
            var a = this.options.sortBy,
                b = this._getSorter,
                c = this.options.sortAscending ? 1 : -1,
                d = function(d, e) {
                    var f = b(d, a),
                        g = b(e, a);
                    return f === g && a !== "original-order" && (f = b(d, "original-order"), g = b(e, "original-order")), (f > g ? 1 : f < g ? -1 : 0) * c
                };
            this.$filteredAtoms.sort(d)
        },
        _getSorter: function(a, c) {
            return b.data(a, "isotope-sort-data")[c]
        },
        _translate: function(a, b) {
            return {
                translate: [a, b]
            }
        },
        _positionAbs: function(a, b) {
            return {
                left: a,
                top: b
            }
        },
        _pushPosition: function(a, b, c) {
            b = Math.round(b + this.offset.left), c = Math.round(c + this.offset.top);
            var d = this.getPositionStyles(b, c);
            this.styleQueue.push({
                $el: a,
                style: d
            }), this.options.itemPositionDataEnabled && a.data("isotope-item-position", {
                x: b,
                y: c
            })
        },
        layout: function(a, b) {
            var c = this.options.layoutMode;
            this["_" + c + "Layout"](a);
            if (this.options.resizesContainer) {
                var d = this["_" + c + "GetContainerSize"]();
                this.styleQueue.push({
                    $el: this.element,
                    style: d
                })
            }
            this._processStyleQueue(a, b), this.isLaidOut = !0
        },
        _processStyleQueue: function(a, c) {
            var d = this.isLaidOut ? this.isUsingJQueryAnimation ? "animate" : "css" : "css",
                f = this.options.animationOptions,
                g = this.options.onLayout,
                h, i, j, k;
            i = function(a, b) {
                b.$el[d](b.style, f)
            };
            if (this._isInserting && this.isUsingJQueryAnimation) i = function(a, b) {
                h = b.$el.hasClass("no-transition") ? "css" : d, b.$el[h](b.style, f)
            };
            else if (c || g || f.complete) {
                var l = !1,
                    m = [c, g, f.complete],
                    n = this;
                j = !0, k = function() {
                    if (l) return;
                    var b;
                    for (var c = 0, d = m.length; c < d; c++) b = m[c], typeof b == "function" && b.call(n.element, a, n);
                    l = !0
                };
                if (this.isUsingJQueryAnimation && d === "animate") f.complete = k, j = !1;
                else if (e.csstransitions) {
                    var o = 0,
                        p = this.styleQueue[0],
                        s = p && p.$el,
                        t;
                    while (!s || !s.length) {
                        t = this.styleQueue[o++];
                        if (!t) return;
                        s = t.$el
                    }
                    var u = parseFloat(getComputedStyle(s[0])[r]);
                    u > 0 && (i = function(a, b) {
                        b.$el[d](b.style, f).one(q, k)
                    }, j = !1)
                }
            }
            b.each(this.styleQueue, i), j && k(), this.styleQueue = []
        },
        resize: function() {
            this["_" + this.options.layoutMode + "ResizeChanged"]() && this.reLayout()
        },
        reLayout: function(a) {
            this["_" + this.options.layoutMode + "Reset"](), this.layout(this.$filteredAtoms, a)
        },
        addItems: function(a, b) {
            var c = this._getAtoms(a);
            this.$allAtoms = this.$allAtoms.add(c), b && b(c)
        },
        insert: function(a, b) {
            this.element.append(a);
            var c = this;
            this.addItems(a, function(a) {
                var d = c._filter(a);
                c._addHideAppended(d), c._sort(), c.reLayout(), c._revealAppended(d, b)
            })
        },
        appended: function(a, b) {
            var c = this;
            this.addItems(a, function(a) {
                c._addHideAppended(a), c.layout(a), c._revealAppended(a, b)
            })
        },
        _addHideAppended: function(a) {
            this.$filteredAtoms = this.$filteredAtoms.add(a), a.addClass("no-transition"), this._isInserting = !0, this.styleQueue.push({
                $el: a,
                style: this.options.hiddenStyle
            })
        },
        _revealAppended: function(a, b) {
            var c = this;
            setTimeout(function() {
                a.removeClass("no-transition"), c.styleQueue.push({
                    $el: a,
                    style: c.options.visibleStyle
                }), c._isInserting = !1, c._processStyleQueue(a, b)
            }, 10)
        },
        reloadItems: function() {
            this.$allAtoms = this._getAtoms(this.element.children())
        },
        remove: function(a, b) {
            this.$allAtoms = this.$allAtoms.not(a), this.$filteredAtoms = this.$filteredAtoms.not(a);
            var c = this,
                d = function() {
                    a.remove(), b && b.call(c.element)
                };
            a.filter(":not(." + this.options.hiddenClass + ")").length ? (this.styleQueue.push({
                $el: a,
                style: this.options.hiddenStyle
            }), this._sort(), this.reLayout(d)) : d()
        },
        shuffle: function(a) {
            this.updateSortData(this.$allAtoms), this.options.sortBy = "random", this._sort(), this.reLayout(a)
        },
        destroy: function() {
            var a = this.usingTransforms,
                b = this.options;
            this.$allAtoms.removeClass(b.hiddenClass + " " + b.itemClass).each(function() {
                var b = this.style;
                b.position = "", b.top = "", b.left = "", b.opacity = "", a && (b[i] = "")
            });
            var c = this.element[0].style;
            for (var d in this.originalStyle) c[d] = this.originalStyle[d];
            this.element.unbind(".isotope").undelegate("." + b.hiddenClass, "click").removeClass(b.containerClass).removeData("isotope"), w.unbind(".isotope")
        },
        _getSegments: function(a) {
            var b = this.options.layoutMode,
                c = a ? "rowHeight" : "columnWidth",
                d = a ? "height" : "width",
                e = a ? "rows" : "cols",
                g = this.element[d](),
                h, i = this.options[b] && this.options[b][c] || this.$filteredAtoms["outer" + f(d)](!0) || g;
            h = Math.floor(g / i), h = Math.max(h, 1), this[b][e] = h, this[b][c] = i
        },
        _checkIfSegmentsChanged: function(a) {
            var b = this.options.layoutMode,
                c = a ? "rows" : "cols",
                d = this[b][c];
            return this._getSegments(a), this[b][c] !== d
        },
        _masonryReset: function() {
            this.masonry = {}, this._getSegments();
            var a = this.masonry.cols;
            this.masonry.colYs = [];
            while (a--) this.masonry.colYs.push(0)
        },
        _masonryLayout: function(a) {
            var c = this,
                d = c.masonry;
            a.each(function() {
                var a = b(this),
                    e = Math.ceil(a.outerWidth(!0) / d.columnWidth);
                e = Math.min(e, d.cols);
                if (e === 1) c._masonryPlaceBrick(a, d.colYs);
                else {
                    var f = d.cols + 1 - e,
                        g = [],
                        h, i;
                    for (i = 0; i < f; i++) h = d.colYs.slice(i, i + e), g[i] = Math.max.apply(Math, h);
                    c._masonryPlaceBrick(a, g)
                }
            })
        },
        _masonryPlaceBrick: function(a, b) {
            var c = Math.min.apply(Math, b),
                d = 0;
            for (var e = 0, f = b.length; e < f; e++)
                if (b[e] === c) {
                    d = e;
                    break
                } var g = this.masonry.columnWidth * d,
                h = c;
            this._pushPosition(a, g, h);
            var i = c + a.outerHeight(!0),
                j = this.masonry.cols + 1 - f;
            for (e = 0; e < j; e++) this.masonry.colYs[d + e] = i
        },
        _masonryGetContainerSize: function() {
            var a = Math.max.apply(Math, this.masonry.colYs);
            return {
                height: a
            }
        },
        _masonryResizeChanged: function() {
            return this._checkIfSegmentsChanged()
        },
        _fitRowsReset: function() {
            this.fitRows = {
                x: 0,
                y: 0,
                height: 0
            }
        },
        _fitRowsLayout: function(a) {
            var c = this,
                d = this.element.width(),
                e = this.fitRows;
            a.each(function() {
                var a = b(this),
                    f = a.outerWidth(!0),
                    g = a.outerHeight(!0);
                e.x !== 0 && f + e.x > d && (e.x = 0, e.y = e.height), c._pushPosition(a, e.x, e.y), e.height = Math.max(e.y + g, e.height), e.x += f
            })
        },
        _fitRowsGetContainerSize: function() {
            return {
                height: this.fitRows.height
            }
        },
        _fitRowsResizeChanged: function() {
            return !0
        },
        _cellsByRowReset: function() {
            this.cellsByRow = {
                index: 0
            }, this._getSegments(), this._getSegments(!0)
        },
        _cellsByRowLayout: function(a) {
            var c = this,
                d = this.cellsByRow;
            a.each(function() {
                var a = b(this),
                    e = d.index % d.cols,
                    f = Math.floor(d.index / d.cols),
                    g = (e + .5) * d.columnWidth - a.outerWidth(!0) / 2,
                    h = (f + .5) * d.rowHeight - a.outerHeight(!0) / 2;
                c._pushPosition(a, g, h), d.index++
            })
        },
        _cellsByRowGetContainerSize: function() {
            return {
                height: Math.ceil(this.$filteredAtoms.length / this.cellsByRow.cols) * this.cellsByRow.rowHeight + this.offset.top
            }
        },
        _cellsByRowResizeChanged: function() {
            return this._checkIfSegmentsChanged()
        },
        _straightDownReset: function() {
            this.straightDown = {
                y: 0
            }
        },
        _straightDownLayout: function(a) {
            var c = this;
            a.each(function(a) {
                var d = b(this);
                c._pushPosition(d, 0, c.straightDown.y), c.straightDown.y += d.outerHeight(!0)
            })
        },
        _straightDownGetContainerSize: function() {
            return {
                height: this.straightDown.y
            }
        },
        _straightDownResizeChanged: function() {
            return !0
        },
        _masonryHorizontalReset: function() {
            this.masonryHorizontal = {}, this._getSegments(!0);
            var a = this.masonryHorizontal.rows;
            this.masonryHorizontal.rowXs = [];
            while (a--) this.masonryHorizontal.rowXs.push(0)
        },
        _masonryHorizontalLayout: function(a) {
            var c = this,
                d = c.masonryHorizontal;
            a.each(function() {
                var a = b(this),
                    e = Math.ceil(a.outerHeight(!0) / d.rowHeight);
                e = Math.min(e, d.rows);
                if (e === 1) c._masonryHorizontalPlaceBrick(a, d.rowXs);
                else {
                    var f = d.rows + 1 - e,
                        g = [],
                        h, i;
                    for (i = 0; i < f; i++) h = d.rowXs.slice(i, i + e), g[i] = Math.max.apply(Math, h);
                    c._masonryHorizontalPlaceBrick(a, g)
                }
            })
        },
        _masonryHorizontalPlaceBrick: function(a, b) {
            var c = Math.min.apply(Math, b),
                d = 0;
            for (var e = 0, f = b.length; e < f; e++)
                if (b[e] === c) {
                    d = e;
                    break
                } var g = c,
                h = this.masonryHorizontal.rowHeight * d;
            this._pushPosition(a, g, h);
            var i = c + a.outerWidth(!0),
                j = this.masonryHorizontal.rows + 1 - f;
            for (e = 0; e < j; e++) this.masonryHorizontal.rowXs[d + e] = i
        },
        _masonryHorizontalGetContainerSize: function() {
            var a = Math.max.apply(Math, this.masonryHorizontal.rowXs);
            return {
                width: a
            }
        },
        _masonryHorizontalResizeChanged: function() {
            return this._checkIfSegmentsChanged(!0)
        },
        _fitColumnsReset: function() {
            this.fitColumns = {
                x: 0,
                y: 0,
                width: 0
            }
        },
        _fitColumnsLayout: function(a) {
            var c = this,
                d = this.element.height(),
                e = this.fitColumns;
            a.each(function() {
                var a = b(this),
                    f = a.outerWidth(!0),
                    g = a.outerHeight(!0);
                e.y !== 0 && g + e.y > d && (e.x = e.width, e.y = 0), c._pushPosition(a, e.x, e.y), e.width = Math.max(e.x + f, e.width), e.y += g
            })
        },
        _fitColumnsGetContainerSize: function() {
            return {
                width: this.fitColumns.width
            }
        },
        _fitColumnsResizeChanged: function() {
            return !0
        },
        _cellsByColumnReset: function() {
            this.cellsByColumn = {
                index: 0
            }, this._getSegments(), this._getSegments(!0)
        },
        _cellsByColumnLayout: function(a) {
            var c = this,
                d = this.cellsByColumn;
            a.each(function() {
                var a = b(this),
                    e = Math.floor(d.index / d.rows),
                    f = d.index % d.rows,
                    g = (e + .5) * d.columnWidth - a.outerWidth(!0) / 2,
                    h = (f + .5) * d.rowHeight - a.outerHeight(!0) / 2;
                c._pushPosition(a, g, h), d.index++
            })
        },
        _cellsByColumnGetContainerSize: function() {
            return {
                width: Math.ceil(this.$filteredAtoms.length / this.cellsByColumn.rows) * this.cellsByColumn.columnWidth
            }
        },
        _cellsByColumnResizeChanged: function() {
            return this._checkIfSegmentsChanged(!0)
        },
        _straightAcrossReset: function() {
            this.straightAcross = {
                x: 0
            }
        },
        _straightAcrossLayout: function(a) {
            var c = this;
            a.each(function(a) {
                var d = b(this);
                c._pushPosition(d, c.straightAcross.x, 0), c.straightAcross.x += d.outerWidth(!0)
            })
        },
        _straightAcrossGetContainerSize: function() {
            return {
                width: this.straightAcross.x
            }
        },
        _straightAcrossResizeChanged: function() {
            return !0
        }
    }, b.fn.imagesLoaded = function(a) {
        function h() {
            a.call(c, d)
        }

        function i(a) {
            var c = a.target;
            c.src !== f && b.inArray(c, g) === -1 && (g.push(c), --e <= 0 && (setTimeout(h), d.unbind(".imagesLoaded", i)))
        }
        var c = this,
            d = c.find("img").add(c.filter("img")),
            e = d.length,
            f = "data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==",
            g = [];
        return e || h(), d.bind("load.imagesLoaded error.imagesLoaded", i).each(function() {
            var a = this.src;
            this.src = f, this.src = a
        }), c
    };
    var x = function(b) {
        a.console && a.console.error(b)
    };
    b.fn.isotope = function(a, c) {
        if (typeof a == "string") {
            var d = Array.prototype.slice.call(arguments, 1);
            this.each(function() {
                var c = b.data(this, "isotope");
                if (!c) {
                    x("cannot call methods on isotope prior to initialization; attempted to call method '" + a + "'");
                    return
                }
                if (!b.isFunction(c[a]) || a.charAt(0) === "_") {
                    x("no such method '" + a + "' for isotope instance");
                    return
                }
                c[a].apply(c, d)
            })
        } else this.each(function() {
            var d = b.data(this, "isotope");
            d ? (d.option(a), d._init(c)) : b.data(this, "isotope", new b.Isotope(a, this, c))
        });
        return this
    }
})(window, jQuery);

/* ==============================================
   jquery Pixelonetry isotope 
  =============================================== */
(function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */ 
	/*global jQuery,setTimeout,location,setInterval,YT,clearInterval,clearTimeout,pixelonetry,window */
	
	$.pixelonetry = $.pixelonetry || {version: '1.0.0'};
	
	$.pixelonetry.peIsotope = {	
		conf: {
			api: false
		} 
	};
	
	var jwin = $(window);
	
	function triggerLazyloadingCheck () {
		jwin.triggerHandler("pe-lazyloading-refresh");
	}
	
	function ressort(a,b) {
		return b.w - a.w;
	}


	var sorter = {
			sort: {
				
				random  : function (a,b) { return Math.random() - 0.5; },
				grid    : function (a,b) { return a.fit.y - b.fit.y; },
				w       : function (a,b) { return b.w - a.w; },
				h       : function (a,b) { return b.h - a.h; },
				a       : function (a,b) { return b.w*b.h - a.w*a.h; },
				max     : function (a,b) { return Math.max(b.w, b.h) - Math.max(a.w, a.h); },
				min     : function (a,b) { return Math.min(b.w, b.h) - Math.min(a.w, a.h); },

				height  : function (a,b) { return sorter.sort.msort(a, b, ['h', 'w']);               },
				width   : function (a,b) { return sorter.sort.msort(a, b, ['w', 'h']);               },
				area    : function (a,b) { return sorter.sort.msort(a, b, ['a', 'h', 'w']);          },
				maxside : function (a,b) { return sorter.sort.msort(a, b, ['max', 'min', 'h', 'w']); },

				msort: function(a, b, criteria) { /* sort by multiple criteria */
					var diff, n;
					for (n = 0 ; n < criteria.length ; n++) {
						diff = sorter.sort[criteria[n]](a,b);
						if (diff !== 0) {
							return diff;
						}
					}
					return 0;
				}
			}
		
		};
	
	
	function Binpack(w) { 
		this.w = w; 
	}
	
	Binpack.prototype = {
		
		
		
		fit: function(blocks) {
			var n, node, block, len = blocks.length;
			var h = len > 0 ? blocks[0].h : 0;
			this.root = { x: 0, y: 0, w: this.w, h: h };
			
			for (n = 0; n < len ; n++) {
				block = blocks[n];
				if ((node = this.findNode(this.root, block.w, block.h))) {
					block.fit = this.splitNode(node, block.w, block.h);					
				} else {
					block.fit = this.growNode(block.w, block.h);					
				}
			}
		},

		findNode: function(node, w, h) {
			if (node.used) {				
				return (node.right && this.findNode(node.right, w, h)) || (node.down && this.findNode(node.down, w, h));
			} else if ((w <= node.w) && (h <= node.h)) {
				return node;				
			} else {
				return null;				
			}
		},

		splitNode: function(node, w, h) {
			node.used = true;
			if (node.w - w > 0) {
				node.right = { x: node.x + w, y: node.y,     w: node.w - w, h: h          };
			}
			if (node.h - h > 0) {
				node.down  = { x: node.x,     y: node.y + h, w: node.w,     h: node.h - h };
			}
			return node;
		},

		growNode: function(w, h) {
			if (w <= this.root.w) {
				return this.growDown(w, h);
			} else {
				return null;
			}
		},

		growDown: function(w, h) {
			var node;
			this.root = {
				used: true,
				x: 0,
				y: 0,
				w: this.root.w,
				h: this.root.h + h,
				down:  { x: 0, y: this.root.h, w: this.root.w, h: h },
				right: this.root
			};
			if ((node = this.findNode(this.root, w, h))) {
				return this.splitNode(node, w, h);
			} else {
				return null;
			}
		}

	};
	
	$.Isotope.prototype._binpackGetContainerSize =  function() {
		return { height: this.binpack.h };
    };

    $.Isotope.prototype._binpackResizeChanged = function() {
		//return false;
		return this._checkIfSegmentsChanged();
    };
	
	$.Isotope.prototype._binpackReset = function() {
		
		var w,h;
		var options = this.options.binpack;
		var masonry = options.masonry;
		
		if (options.fullscreen) {
			w = jwin.width();
			//this.element.width(jwin.width());
		} else {
			w = this.element.width();
		}
		
		var $elems = this.$allAtoms;
		var instance = this;
		
		var gx = options.gx;
		var gy = options.gy;
		var horiz = options.w === "auto";
		
		if (horiz) {
			this.binpack = {w:w,h:1000};
			
			return;
		}
		
		var dcw = options.w;
		
		var i,res = options.res,r;
		if (res) {
			for (i=0;i<res.length;i++) {
				r = res[i];
				if (w<=r.w) {
					dcw = r.cw;
					break;
				}
			}
		}
		
		var n = Math.ceil((w)/dcw);
		
		var cw = Math.floor((w)/n);
		var ch = Math.floor(options.h*cw/options.w);
		
		if (gx > 0) {
			cw = Math.floor((w-(gx*(n-1)))/n);
		}
		
		if (gy > 0) {
			ch = Math.floor(options.h*cw/options.w);
		}
		
		var count = 0,tw,th,img,iw,ih,scaler,dr,dc,layout;
		var maxH = -1;
		
		var cols;
		
		if (masonry) {
			i = n;
			cols = [];
			while (i--) {
				cols.push(0);
			}
		}
		
		var cell,el;
		
		for (i=0;i<$elems.length;i++) {
			
			cell = $elems.eq(i);
			el = cell.find(".scalable");
			
			if (el.length > 0) {
				layout = el.attr("data-layout-col"+n) ? el.attr("data-layout-col"+n) : el.attr("data-layout");
				layout = (layout || "1x1").split("x");
				
				dc = el.attr("data-cols");
				dc = dc ? dc : layout[0];
				
				if (dc === "ALL"){
					dc = n;
				}
			
				dc = parseInt(dc,10) || 1;
				
				dr = el.attr("data-rows");
				dr = parseInt(dr ? dr : layout[1],10) || 1;
				
				tw = cw*dc;
				th = ch*dr;
				
				if (gx > 0) {
					tw += gx*(dc-1);
				}
				
				if (gy > 0) {
					th += gy*(dr-1);
				}
				
				var auto = false;
				cell.data("w",tw);
				cell.data("h",false);
				cell.data("cols",dc);
				cell.data("fullwidth",false);
				
				if (tw >= cw*n) {
					tw = w;
					el.width(tw);
					el.height("auto");
					cell.data("fullwidth",true);
					auto = true;
				} else {
					el.width(tw);
					
					if (th > 0) {
						el.height(th);
						cell.data("h",th);
					} else {
						el.height("auto");
						cell.data("h",el.height());
						maxH = Math.max(maxH,cell.data("h"));
						auto = true;
					}
				}				
				
				if (!auto) {
					img = el.find("> img:first, > a > img:first");
					
					if (img.lenght > 0) {
						iw = img.width();
						ih = img.height();
						
						if (ih < th) {
							el.height(ih);
							cell.data("h",ih);
						}
					}
				}
				
				if (masonry || maxH < 0) {
					el.find(".peNeedResize").triggerHandler("resize");
				}
				
			}
			
		}//);
		
		
		
		
		if (!masonry && maxH > 0) {
			
			for (i=0;i<$elems.length;i++) {
				cell = $elems.eq(i);
				if (cell.data("fullwidth")) {
					continue;
				}
				el = cell.find(".scalable");
				el.height(maxH);
				cell.data("h",maxH);
				el.find(".peNeedResize").triggerHandler("resize");
			}
			
		}
		
		this.binpack = {w:w,cols:cols,cw:cw,ch:ch,n:n,gx:gx,gy:gy};
	};
	
	
	$.Isotope.prototype._binpackLayout = function($elems) {
		var i,el,img;
		var blocks = [],bl;
		var options = this.options.binpack;
		var horiz = options.w === "auto";
		var gx = options.gx;
		var gy = options.gy;
		var w = this.binpack.w;
		var ch = options.h;
		var j,els;
		var ctop = this.element.offset().top;	
		
		if (horiz) {
			var x = 0,y = 0,ew;
			var rows = [];
			var row = 0;
			var fimg;
			
			for (i=0;i<$elems.length;i++) {
				if (!rows[row]) {
					rows[row] = {
						els: [],
						w: 0
					};
				}
				el = $elems.eq(i);
				
				if (el.data("w")) {
					ew = el.data("w");
				} else {
					fimg = el.find("img:first");
					ew = parseInt(fimg.attr("width"),10);
					if (!ew) {
						fimg.css("max-width","none");
						ew = fimg.width();
						fimg.find("img").css("max-width","100%");
					}
					el.data("w",ew);
				}
				
				rows[row].els.push(el);
				rows[row].w += ew;
				x += ew+gx;
				if (x >= w) {
					x = 0;
					row++;
				}
			}
			
			var r = 0,chr;
			var single = this.element.hasClass("pe-single-row");
			
			for (i=0;i<rows.length;i++) {
				row = rows[i];
				els = row.els;
				r = Math.min(1,(w-gx*(row.els.length-1))/row.w);
				chr = Math.floor(ch*r);
				
				// test this
				chr--;
				
				x = 0;
				for (j=0;j<els.length;j++) {
					el = els[j];
					ew = Math.ceil(el.data("w")*r);
					el.attr("data-row",i);
					el.width(ew);
					el.height(chr);
					el.css("overflow","hidden");
					if (single) {
						this._pushPosition(el, x+i*w,0);
					} else {
						this._pushPosition(el, x, y);
					}
					
					img = el.find("img.peLazyLoading");
					if (img.length > 0) {
						img.data("pe-lazyload-forced-top",ctop+y);
					}
					el.find(".peNeedResize").triggerHandler("resize");
					x += ew+gx;
				}
				if (single) {
					y = Math.max(y,chr+gy);
				} else {
					y += chr+gy;
				}
			}
			this.binpack.h = y-gy;
			
		} else {
			var cols = this.binpack.cols,cw = this.binpack.cw;
			var minY,bm,rm = this.binpack.cw*this.binpack.n,dc;
			
			for (i=0;i<$elems.length;i++) {
				el = $elems.eq(i);
				el.removeClass("grid-first-row grid-first-col grid-last-row grid-last-col");
				
				/*
				 * DOUBLE CHECK THE FOLLOWING LINE
				 * 
				 * Added 07/09/2013
				 * Modified 12/10/2013 handle multi column
				 * 
				 * 
				 * 
				 */
				
				dc = el.data("cols") || 1;
				el.width(dc === 1 ? cw : el.data("ew"));
				bl = {w:el.width(),h:el.height()+gy,el:el};
				
				if (cols) {
					j = $.inArray(Math.min.apply(Math,cols),cols);
					bl.fit = {x:j*cw,y:cols[j]};
					cols[j] += bl.h;
				}
				
				blocks[i] = bl;
				
			}
			
			var masonry = this.options.binpack.masonry;
			
			if (cols) {
				bm = this.binpack.h = Math.max.apply(Math,cols);
				
				// masonry here
			} else {
				var packer,sortM = this.options.binpack.sort;
				
				if (sortM && sortM != "order" && sortM != "none") {
					if (sortM === "auto") {
						var s,autos = ["maxside","area","height","width","max","min","w","h","a"];
						var minH = 100000000,minS;
						
						for (i=0;i<autos.length;i++) {
							s = autos[i];
							packer = new Binpack(w);
							blocks.sort(sorter.sort[s]);
							packer.fit(blocks);
							
							if (packer.root.h < minH) {
								minS = s;
								minH = packer.root.h;
							}
							
						}
						
						blocks.sort(sorter.sort[minS]);
						
					} else {
						if (sorter.sort[this.options.binpack.sort]) {
							blocks.sort(sorter.sort[this.options.binpack.sort]);
						}
					}
				}
				
				packer = new Binpack(w);
				packer.fit(blocks);		
				this.binpack.h = packer.root.h;
				
				bm = packer.root.h;
			}
			
			var blk,pos;
			
			var off = 0;
			var reset = 0;
			var maxH = 0;
			
			blocks.sort(sorter.sort.grid);
			for(i=0;i<blocks.length;i++) {
				blk = blocks[i];
				pos = blk.fit;
				el = blk.el;
				if (pos) {
					if (pos.x === 0) {
						el.addClass("grid-first-col");
					} else if (gx > 0) {
						off = (pos.x-cw)/(cw+gx);
						off = Math.round((Math.ceil(off)-off)*(cw+gx));
						pos.x += off+gx;
					}
					
					if (pos.x + blk.w === rm) {
						el.addClass("grid-last-col");
					}
					
					if (pos.y === 0) {
						el.addClass("grid-first-row");
					} 
					
					if (pos.y + blk.h === bm) {
						el.addClass("grid-last-row");
					}
					
					img = el.find("img.peLazyLoading");
					if (img.length > 0) {
						img.data("pe-lazyload-forced-top",ctop+pos.y);
					}
					
					if (gy > 0) {
						off = pos.y+blk.h;
						maxH = Math.max(off,maxH);
					}
					
					this._pushPosition(el, pos.x, pos.y);
				}
				blk.el = null;
				blk.fit = null;
			}
			
			if (maxH > 0) {
				this.binpack.h = maxH-gy;
			}
		}
		
		triggerLazyloadingCheck();
		// needed on mobile
		setTimeout(triggerLazyloadingCheck,1000);
	};
	
	$.Isotope.prototype._fitRowsLayout = function( $elems ) {
		var instance = this,containerWidth = this.element.width(),props = this.fitRows,margin = 0,additional = 0;
		
		$elems.each(function () {
			var $this = $(this);
			var mleft = parseInt($this.css("margin-left").replace(/px/,""),10);
			margin = Math.max(margin,mleft);
		});
		
		var ctop = this.element.offset().top;
		var img;
		
		$elems.each( function() {
			var $this = $(this),atomW = $this.outerWidth(true),atomH = $this.outerHeight(true);
			
			if (atomW*1.1 > containerWidth) {
				$this.width(containerWidth).data("resized",true).addClass("no-transition");
				atomW = $this.width();
				atomH = $this.height();
			} else if ($this.data("resized")) {
				$this.css("width","").data("resized",false).removeClass("no-transition");
				atomW = $this.width();
				atomH = $this.height();
			}
			
			if ( props.x !== 0 && atomW + props.x > containerWidth ) {
				// if this element cannot fit in the current row
				props.x = 0;
				props.y = props.height;
			}
			
			var mleft = parseInt($this.css("margin-left").replace(/px/,""),10);
			margin = Math.max(margin,mleft);

			if (props.x === 0 && mleft > 0) {
				props.x = -mleft;
			} 
			
			if (props.x > 0 && mleft === 0) {
				props.x += margin;
			}
			
			// position the atom
			instance._pushPosition( $this, props.x, props.y );

			props.height = Math.max( props.y + atomH, props.height );
			props.x += atomW;
			
			img = $this.find("img.peLazyLoading");
			if (img.length > 0) {
				img.data("pe-lazyload-forced-top",ctop+props.y);
			}
			
			
		});
		
		triggerLazyloadingCheck();
		// needed on mobile
		setTimeout(triggerLazyloadingCheck,1000);
		
    };
	
	function PeIsotope(target, conf) {
		
		var container;
		var filters;
		var isotope;
		var images;
		var menu;
		var timer;
		
		// init function
		function start() {
			container = target.find(".peIsotopeContainer");
			images = container.find("img[data-original]");
			var img,i = images.length;
			while (i--) {
				img = images.eq(i);
				img.attr("data-delayed-original",img.attr("data-original"));
				img.removeAttr("data-original");
			}
			$.pixelonetry.preloader.load(container,loaded);
		}
		
		function filter(e) {
			var search = e.currentTarget.getAttribute("data-category");
			filters.removeClass("active").filter(e.currentTarget).addClass("active");
			search = search ? ".filter-"+search : "";
			if (container.hasClass('pe-no-transition')) {
				container.removeClass('no-transition');
				clearTimeout(timer);
				timer = setTimeout(function () {
					container.addClass('no-transition');
				},1000);
			}
			container.isotope({filter: search});
			target.trigger("filter.pixelonetry",{filter: search});
			if (menu) {
				var ul = menu.find("> .pe-menu-mobile-active"); 
				if (ul.length > 0) {
					//menu.find(".menu-toggle").trigger("click");
					target.find("> .isotope").css("min-height",ul.height());
				} else {
					target.find("> .isotope").css("min-height",0);
				}
			}
			return false;
		}
		
		function onLayout() {
			target.trigger("pe-isotope-layout",[this]);
		}

		
		function loaded() {
			
			var i,conf;
			
			conf = {
				hiddenStyle: {opacity : 0 },
				visibleStyle: {opacity : 1 }, 
				itemSelector : '.peIsotopeItem',
				layoutMode: "fitRows",
				onLayout: onLayout,
				resizable: false
			};
			
			if (container.hasClass("peIsotopeGrid")) {
				
				conf.layoutMode = "binpack";
				
				var dcw = container.attr("data-cell-width").split(",");
				var dch = container.attr("data-cell-height");
				var masonry = false;
				
				if (dch === "auto") {
					dch = -1;
					masonry = true;
				}
				
				dch = dch === "same" ? -1 : dch;
				
				conf.binpack = {
					w: dcw[0] === "auto" ? "auto" : parseInt(dcw[0],10) || 188,
					h: parseInt(dch,10) || 120,
					sort: container.attr("data-sort") || "maxside",
					fullscreen: container.hasClass("peIsotopeFullscreen"),
					masonry: masonry,
					gx: parseInt(container.attr("data-cell-gx"),10) || 0,
					gy: parseInt(container.attr("data-cell-gy"),10) || 0,
					res: false
				};
				
				if (dcw.length > 1) {
					var res = [],rcw;
					for (i=1;i<dcw.length;i++) {
						rcw = dcw[i].split(":");
						res.push({w:parseInt(rcw[0],10),cw:parseInt(rcw[1],10) || conf.binpack.w});
					}
					res.sort(ressort);
					conf.binpack.res = res;
				}
				
				/*
				container.find(".peIsotopeItem").prepend('<span class="border left"></span>');
				container.find(".peIsotopeItem").prepend('<span class="border left overlay"></span>');
				container.find(".peIsotopeItem").prepend('<span class="border top"></span>');				
				container.find(".peIsotopeItem").prepend('<span class="border top overlay"></span>');
				*/
			}
			
			isotope = container.isotope(conf).data("isotope");
			filters = target.find(".peIsotopeFilter a").click(filter);
			if (filters.length > 0) {
				menu = filters.eq(0).closest(".pe-menu-main");
				menu = menu.length > 0 ? menu : false;
			}
			setTimeout(resizable,500);
			
			var img;
			i = images.length;
			
			while (i--) {
				img = images.eq(i);
				img.attr("data-original",img.attr("data-delayed-original"));
				img.removeAttr("data-delayed-original","");
			}
			images.peLazyLoading();
			
			target.addClass("pe-isotope-ready").trigger("loaded");
		}
		
		function reLayout() {
			isotope.reLayout();
		}
		
		function resize() {
			isotope.resize();
			setTimeout(reLayout,1000);
		}
				
		function resizable() {
			if (!target.hasClass("pe-no-resize") && target.closest(".pe-no-resize").length === 0) {
				$(window).bind('smartresize.isotope',resize);
			}
			isotope.reLayout();
		}
		
		$.extend(this, {
			// plublic API
			isotope: function() {
				return isotope;
			},
			destroy: function() {
				target.data("peIsotope", null);
				target = undefined;
			}
		});
		
		// initialize
		start();
	}
	
	// jQuery plugin implementation
	$.fn.peIsotope = function(conf) {
		
		// return existing instance	
		var api = this.data("peIsotope");
		
		if (api) { 
			return api; 
		}
		
		conf = $.extend(true, {}, $.pixelonetry.peIsotope.conf, conf);
		
		// install the plugin for each entry in jQuery object
		this.each(function() {
			var el = $(this);
			api = new PeIsotope(el, conf);
			el.data("peIsotope", api); 
		});
		
		return conf.api ? api: this;		 
	};
	
}(jQuery));
   /* ==============================================
   Pixelonetry widgets.isotope
  =============================================== */
(function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry */
	
	function check(target) {
		var t = target.find(".peIsotope");
		if (t.length > 0) {
			t.peIsotope(); // Initialize the peIsotope plugin
			return true;
		}
		return false;
	}
	
	// Add the check function to the widgets collection
	$.pixelonetry.widgets.add(check);
}(jQuery));
   /* ==============================================
   Pixelonetry widgets-volo
  =============================================== */
  (function ($) {
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
	/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry */
	
	function create(idx,t) {
		t = $(t);
		var slider = t.peVoloSimpleSkin({api:true});
		
		if (!$.pixelonetry.themeSlider) {
			$.pixelonetry.themeSlider = slider;
		}
	}

	function check(target) {
		var t = target.find(".peVolo");
		if (t.length > 0) {
			t.each(create);
			return true;
		}
		return false;
	}
	
	$.pixelonetry.widgets.add(check);
}(jQuery));
  
   /* ==============================================
   Pixelonetry widgets.carousel
  =============================================== */

  (function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */
	/*global jQuery,setTimeout,clearTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry,prettyPrint */
                
    
	function clickHandler(e) {
		var slider = e.data.slider;
		var target = e.data.target;
		var el = target.find(e.currentTarget);
		if (el.hasClass("prev-btn")) {
			slider.prev();
		} else {
			slider.next();
		}
		return false;
	}

	
	function addTarget() {
		var target = $(this);
		var slider = target.parent().next(".carouselBox");
		if (slider.length === 0) {
			slider = target.parent().prev(".carouselBox");			
		}
		if (slider.length > 0) {
			slider.addClass("peVolo").wrapInner('<div class="peWrap"></div>');
		}
		slider = slider.peVolo({api:true});
		target.on("click","a",{"slider":slider,"target":target},clickHandler);
	}
	
	
	function check(target,controller) {
		var t = target.find(".carousel-nav");
		if (t.length > 0) {
			t.each(addTarget);
			return true;
		}
		return false;
	}
	
	$.pixelonetry.widgets.add(check);
	
}(jQuery));

   /* ==============================================
   Pixelonetry controller
  =============================================== */
  (function ($) {
	"use strict";
	/*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */
	/*jshint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false, validthis: true */
	/*global jQuery,setTimeout,clearTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry,prettyPrint */
	
	var jwin = $(window),sc;
	var jhtml = $("html");
	var body;
	var container;
	var containerH = 0,h = 0;
	var scroller;
	var filterable = false,isotope = false;
	var layoutSwitcher = false;
	var cells;
	var overs;
	var containerHeightTimer = 0;
	var header,arrows,mobile,background;
	var fullpage;
	var headerY = 0,stickyH = 0;
	var isSticky = false;
	var headlines;
	var sections;
	var sliderBG;
	var stickyMode = "sticky";
	var scrolling = false;
	var changedActive = false;
	var staff;
	var footer,sitebody;
	var openProject = false;
	var stickyFooter = false;
	var overlay;
	var ie8 = ($.browser.msie && $.browser.version < 9);
	var cssA = $.support.cssanimation;
	var topt;
	
	window.peGmapStyle = [
        {
            stylers: [
                { saturation: -100 }
            ]
        },{
            featureType: "road",
            elementType: "geometry",
            stylers: [
                { lightness: 100 },
                { visibility: "simplified" }
            ]
        },{
            featureType: "road",
            elementType: "labels",
            stylers: [
                { visibility: "off" }
            ]
        }
    ];
	
	function imgfilter() {
		return this.href.match(/\.(jpg|jpeg|png|gif)$/i);
	}
	
	pixelonetry.classes.Controller = function() {
		
		var w,h,nw,nh;
		var active;
		var nav;
		var useAnimations = false;
		
		function fullPageResize() {
			fullpage.find(".peNeedResize").triggerHandler("resize");
		}

		function resize() {
			nw = jwin.width();
			nh = window.innerHeight ? window.innerHeight: jwin.height();
			
			if (nw === w && nh === h) {
				return;
			}
			
			w = nw;
			h = nh;
			
			// test this
			if (mobile && jwin.scrollTop() > 0) {
				return;
			}
			
			if (fullpage.length > 0) {
				var fh = Math.max(300,h-body.find("section.pe-main-section:first").offset().top);
				var mh = parseInt(fullpage.attr("data-maxheight"),10);
				if (mh > 0) {
					fh = Math.min(fh,mh);
				}
				
				mh = parseInt(fullpage.attr("data-minheight"),10);
				
				if (mh > 0) {
					fh = Math.max(fh,mh);
				}
				
				fullpage.height(fh);
				fullPageResize();
				setTimeout(fullPageResize,500);
				if ($.browser.msie && $.browser.version < 10) {
					setTimeout(fullPageResize,1500);
					setTimeout(fullPageResize,2000);
					setTimeout(fullPageResize,2000);
				}
			}
			
		}
		
		function makeAnimated(e) {
			cells.filter(e.currentTarget).find("div.scalable img").addClass("animated");			
		}
		
		function sticky(e) {
			var wsp = jwin.scrollTop();
			if (sliderBG && !mobile && $.support.csstransforms) {
				sliderBG.transform(1,0,-wsp >> 1);
			}
			body[wsp > 30 ? "addClass" : "removeClass"]("pe-header-scrolled");
			if (stickyFooter && wsp > Math.max(h,1000)) {
				if (!body.hasClass("pe-sticky")) {
					sitebody.css("margin-bottom",footer.outerHeight());
					body.addClass("pe-sticky");
				}
			} else {
				if (body.hasClass('pe-sticky')) {
					//if (wsp < h-footer.outerHeight()) {
						sitebody.css("margin-bottom",0);
						body.removeClass("pe-sticky");
					//}
				}
			}
		}
		
		function widgets(el,controller) {
			el = el || body;
			
			if (el.hasClass("pe-controller-widgets")) {
				return;
			}
			
			el.addClass("pe-controller-widgets");
			
			el.find('.peSlider.peVolo').attr({
				"data-controls-arrows": "edges-buttons",
				"data-controls-bullets": "enabled",
				"data-icon-font": "enabled"
			});
			
			el.find('.carouselBox').attr({
				"data-height": "0,0"
			});
			
			el.find('a.peVideo').attr({
				"data-autoplay": "disabled"
			});
			
			el.find('.peBackground').attr({
				"data-mobile": mobile ? "true" : ""
			});
			
			el.find('.peSlider[data-height]').not('.peGallerySlider').find('> div').addClass("scale");
			
			if (useAnimations) {
				el.find('.pe-animation-maybe').removeClass('pe-animation-maybe').addClass('pe-animation-wants');
			}
			
			if (el === body) {
				resize();
			}
			
			var parallax = $('.pe-main-section.pe-parallax');
			
			if (ie8) {
				el.find('div:last-child').addClass('pe-last-child');
			}
			
			parallax.each(function (idx) {
				var ps = parallax.eq(idx);
				var xpos = "50%";
				if (ps.hasClass("pe-bg-left")) {
					xpos = '0%';
				} else if (ps.hasClass("pe-bg-right")) {
					xpos = '100%';
				}
				if (!mobile && !ie8) {
					ps.parallax(xpos,0.5);
				}
			});
			
			//el.find(".post-pagination.pe-load-more").peLoadMore();
			
			$.pixelonetry.widgets.build(el,controller);
			
			if (el !== body) {
				var sec = el.closest("section.pe-main-section");
				if (sec.length > 0) {
					sec.data("processed",false);
					animate(sec);
				}
			}
			
		}
		
		function fixHeaderHeight() {
			var logo = header.find("img:first");
			var lh = logo.height() || parseInt(logo.attr("height"),10);
			header.find("header").height(lh).find("> div").height(lh);
			header.find(".pe-menu-main").css("padding-top",lh-37);
			if (!body.hasClass("pe-header-transparent")) {
				body.css("padding-top",header.css("position") === "relative" ? 0 : lh);
			} 
			stickyH = header.height();
			jhtml.data('header-height',stickyH);
			setTimeout(function () {
				stickyH = header.height();
				jhtml.data('header-height',stickyH);
			},100);
		}
		
		function noop(e) {
			e.preventDefault();
			return false;
		}

		
		function makeActive(hash) {
			var url = window.location.href.replace(/#.*/,'') + (hash ? '#'+hash : '');
			var active = header.find("a[href='%0']".format(url));
			
			if (active.length > 0) {
				changedActive = true;
			}
			
			if (changedActive > 0) {
				header.find("li.active").removeClass("active");
				active.parent().addClass("active");
			}	
		}
			
		function sectionHandler(direction) {
			
			if (scrolling) {
				return;
			}
			
			var hash = this.id === 'section-0' ? '' : this.id.replace(/section\-/,'');
			
			/*
			if (!$.browser.msie) {
				window.location.hash = hash;
			}
			*/
			
			makeActive(hash);
		}
		
		function cleanAnimation() {
			var jthis = $(this);
			var cl = jthis.data("removeclass") || "";
			cl += " pe-animation-has pe-animation-wants pe-animation-maybe";
			jthis.removeClass(cl);
			//jthis.removeClass(cl).addClass('pe-animation-maybe pe-animation-wants');
		}

		
		function animate(sec) {
			/*
			if (sec.data("processed")) {
				return;
			}
			*/
			var items = sec.find('.pe-animation-wants').not('.pe-animation-has');
			var delay = 0;
			var incr = 0.3;
			if (items.length > 0) {
				var i,item,cl;
				incr = items.length <= 4 ? 0.3 : 0.1;
				sec.css("overflow","hidden");
				//items.addClass('animated pe-animation-has');
				var clean = [];
				for (i=0;i<items.length;i++) {
					item = items.eq(i);
					if (item.hasClass('pe-animation-has')) {
						continue;
					}
					cl = "animated pe-animation-has "+item.attr('data-animation') || 'fadeIn';
					item.data("removeclass",cl);
					item.one($.support.cssanimationEnd,cleanAnimation);
					item[0].style[cssA+"Delay"] = delay +"s";
					item.addClass(cl);
					delay += incr;
				}

				//items.removeClass('pe-animation-wants');
			}
			sec.data("processed",true);
		}

		
		function animationHandler(direction) {
			var sec = sections.filter(this);
			animate(sec);
		}
		
		function scrollEnd() {
			scrolling = false;
		}

		function hashHandler(e) {
			
			var url = (e && e.currentTarget) ? e.currentTarget.href : window.location.href;
			var hash = url.split(/#/)[1];

			if (hash) {
				var section = sections.filter('[id="section-%0"]'.format(hash));
				if (section.length > 0) {
					makeActive(hash);
					scrolling = true;
					sticky();
					var fixed = header.css("position") == 'fixed';
					scroller.animate({scrollTop: section.offset().top-(fixed ? stickyH : 0)+4},500,scrollEnd);
				}
			}
		}
		
		function staffHandler(e) {
			var member = staff.filter(e.currentTarget);
			
			if (member.data("locked")) {
				return;
			}
			
			var info = member.find(".info-wrap");
			var details = member.find(".details");
			
			
			if (e.type === "mouseenter") {
				member.data("over",true);
				member.css("overflow","hidden").height("auto");
				member.height(member.height());
				info.show();
				details.css("margin-top",-details.height()+41);
				//console.log(-details.height()+24);
			} else {
				if (!member.data("over")) {
					return;
				}
				member.data("locked",true);
				member.data("over",false);
				details.css("margin-top",-20);
				setTimeout(function () {
					info.hide();
					member.height("auto");
					member.data("locked",false);
				},300);
			}
		}
		
		function portfolioLoaded() {
			var project = window.location.hash.match(/\/(.+)/);
			if (project && project[1]) {
				//setTimeout(function () {
					jQuery("a[data-slug='"+project[1]+"']:first").trigger("click");
				//},10);
			} 
		}
		
		function carouselNavigation(e) {
			var carousel = $(e.currentTarget);
			var navigation = carousel.attr("data-show-navigation") != "no";
			try {
				carousel.next()[navigation ? "removeClass" : "addClass"]("pe-block-hidden");
			} catch (x) {
			}
		}
		
     	function wrefresh() {
			$.waypoints('refresh');
		}

		
		function start() {
			
			body = $("body");
			scroller = $("html,body");
			mobile = $.pixelonetry.browser.mobile;
			
			topt = window.peThemeOptions || {};
			useAnimations = (!mobile && $.support.cssanimation);
			useAnimations = useAnimations && topt.animations == "yes";
			useAnimations = useAnimations && window.peAnimations !== false;
			
			if (!mobile && !($.browser.msie && $.browser.version < 9) && body.is(".pe-sticky-footer.page-template-page_builder-php.pe-page-fullwidth")) {
				footer = body.find("> .site-wrapper > div.footer");
				sitebody = body.find("> div > div.site-body");
				stickyFooter = true;
			}
			
			if (mobile) {
				jhtml.addClass("mobile").removeClass("desktop");
				if ($.pixelonetry.browser.android) {
					jhtml.addClass("android");
				} else if ($.pixelonetry.browser.iDev) {
					jhtml.addClass("ios");
				}
			} else {
				jhtml.addClass("desktop").removeClass("mobile");
			}
			
			header = $(".site-wrapper .pe-menu-sticky");
			
			fixHeaderHeight();
			
			fullpage = $(".site-wrapper > .site-body > .pe-full-page");
			
			if (!mobile) {
				header.on('click','a[href=#]',noop);
			}
			
			$(".pe-menu-main").each(function () {
				$(this).peMenu();
			});
			
			// pe menu
			/*
			jQuery(function() {
				$(".pe-menu-main").each(function () {
					$(this).peMenu();
				});
				setTimeout(function () {
					$(".project-filter").peMenu();
				},1000);
			});
			*/
			
			$(".pe-full-page .peSlider[data-height]").attr("data-height","300,container,1440");
			$('.header header .sm-icon-wrap a[data-position]').attr("data-position","bottom");
			
			var escapelist = $(".pe-container .pe-escape-container");
			
			escapelist.each(function(idx) {
				var el = escapelist.eq(idx);
				el.closest(".pe-container").before(el);
			});
			
			var splash = $("section.pe-splash-section");

			if (splash.length > 0) {
				sliderBG = splash.find(".peWrap");
				//sliderBG.parent().one("ready.pixelonetry",function () {
					var caption = splash.find(" > div.peCaption");
					
					if (caption.length > 0) {
						
						headlines = caption.find(".pe-headlines > div");
						if (headlines.length > 0) {
							var mh = 0,mw = 0;
							headlines.each(function (idx) {
								mw = Math.max(headlines.eq(idx).width(),mw);
								mh = Math.max(headlines.eq(idx).height(),mh);
							});
							caption.find(".pe-headlines").width(mw).height(mh);
						}
						
						var slider = splash.find(".peVolo");
						if (mobile && slider.attr("data-transition") === 'pz' && !window.peForcePanZoom) {
							slider.attr("data-transition","fade");
						}
						slider.find(".peCaption").remove();
						slider.find(".peWrap > div:first").prepend(caption);
						
						var ah = 0;
						setInterval(function () {
							ah = (ah + 1) % headlines.length;
							headlines.removeClass("pe-active").eq(ah).addClass("pe-active");
							
						},4000);
					}
				//}); 
			}
			
			if (!mobile) {
				staff = $(".pe-view-layout-class-staff .staff-item");
				staff.on("mouseenter mouseleave",staffHandler);
				
			}
			
			var bgyt = $("#pe-bg-video");
			
			if (bgyt.length > 0) {
				if (!$.fn.mb_YTPlayer || mobile || ie8 || window.peBgVideo === false) {
					if (bgyt.attr("data-fallback")) {
						bgyt.css({
							"background-image" : 'url(%0)'.format(bgyt.attr("data-fallback"))
						}).addClass("pe-active");
					}
				} else {
					var def;
					try {
						def = eval('({%0})'.format(bgyt.attr("data-settings")));
					} catch (x) {
						console.log("error parsing video data-settings");
						def = {containment:'body',autoPlay:true, mute:true, startAt:0, opacity:1, showControls:0};
					}
					var videos = [];
					var i = 0,video;
					while ((video = bgyt.attr('data-video%0'.format(i++)))) {
						videos.push(jQuery.extend({videoURL:video},def));
					}
					bgyt.YTPlaylist(videos, false);

					if ( def.autoPlay ) {

						jwin.on( 'load', function() {
							setTimeout( function() { bgyt.YTPPlay(); }, 1000 );
							setTimeout( function() { bgyt.YTPPlay(); }, 3000 );
							setTimeout( function() { bgyt.YTPPlay(); }, 5000 );
							setTimeout( function() { bgyt.YTPPlay(); }, 10000 );
						});

					}
				}
				$("#pe-bg-video-overlay").addClass("pe-active");
			}
			
			$(".pe-ajax-portfolio:last").one("ajaxloaded.pixelonetry",portfolioLoaded);
			$(body).on("pe-carousel-navigation",".carouselBox",carouselNavigation);
			
			widgets(body,{});
			
			$("img[data-original]:not(img.pe-lazyload-inited)").peLazyLoading();
			
			if (mobile) {
				setTimeout(function () {
					//alert("ok");
					jwin.triggerHandler("pe-lazyloading-refresh");
				},100);
			} else {
				cells = $(".peIsotopeGrid .peIsotopeItem");
				cells.one("mouseenter",makeAnimated);
			}
			
			jwin.resize(resize);
			jwin.on("load",resize);
			jwin.on("scroll",sticky);
			
			sections = $('section.pe-main-section');
			var refresh = false;
			
			if (sections.length > 1) {
				refresh = true;
				sections.filter(".pe-splash-section").waypoint({handler: sectionHandler,offset: -100});
				sections.not(".pe-splash-section").waypoint({handler: sectionHandler,offset: 100});
			}
			
		   if (useAnimations && sections.length > 0) {
				refresh = true;
				var wh = window.innerHeight ? window.innerHeight: jwin.height();
				sections.not(".pe-splash-section").waypoint({handler: animationHandler,offset: wh-(window.peAnimationOffset ? window.peAnimationOffset : 200 )});
			}
			
			if (refresh) {
				setTimeout(wrefresh,500);
				setInterval(wrefresh,1000);
			}
			
			//jwin.on("hashchange",hashHandler);
			
			body.on("click","a[href]",hashHandler);
			hashHandler();
			//makeActive();
			resize();
			overlay = body.find("> .site-loader");
			if (overlay.length > 0) {
				//jwin.one("load",function () {
				setTimeout(function() {
					overlay.addClass("pe-disabled");
					setTimeout(function () {
						overlay.css("visibility","hidden");
					},500);
					jwin.on("beforeunload",function (e) {
						overlay.css("visibility","visible").removeClass("pe-disabled");
					});
				},500);	
				//});
			}
			
			
			
		}
		
		$.extend(this, {
			// public API
			widgets: widgets,
			start: start
		});
		
	};
	
}(jQuery));
  
   /* ==============================================
   Pixelonetry init
  =============================================== */

  /*jslint undef: false, browser: true, devel: false, eqeqeq: false, bitwise: false, white: false, plusplus: false, regexp: false, nomen: false */ 
/*global jQuery,setTimeout,projekktor,location,setInterval,YT,clearInterval,pixelonetry,influx_load,yepnope */
jQuery(function($){
	
	if (window.peFallBackPlayer) {
		$.pixelonetry.video.fallBackPlayer = decodeURIComponent(window.peFallBackPlayer.url);
	}
	
	pixelonetry.controller = new pixelonetry.classes.Controller();		
	pixelonetry.controller.start();
});
