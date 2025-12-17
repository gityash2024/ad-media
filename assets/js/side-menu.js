        let hideTimer = null;
        // Hover behavior - show hover menu as overlay (absolute), don't toggle or adjust layout
        $(".side-fixed-menu-list .nav-link-tab").on("mouseenter", function () {
            // If click menu is manually opened via button, don't interfere with hover
            if ($(".click-menu-panel-wrapper").hasClass("menu-open")) {
                return;
            }
            
            clearTimeout(hideTimer);
            hideTimer = null;
            let target = $(this).data("target");
            $(".side-fixed-menu-list .nav-link-tab").not($(this)).removeClass("show-indicator");
            
            // Show hover menu panel (absolute overlay, no layout shift)
            $(".slide-menu-panel-wrapper.hover-menu-panel").addClass("hover-show");
            $(".slide-menu-panel").hide();
            $(target).show();
            $(this).addClass("show-indicator");
            // Don't adjust margins on hover - only on button click
        });
        
        $(".slide-menu-panel").on("mouseenter", function () {
            clearTimeout(hideTimer);
            hideTimer = null;
            // Keep hover menu visible on hover
            if (!$(".click-menu-panel-wrapper").hasClass("menu-open")) {
                $(".slide-menu-panel-wrapper.hover-menu-panel").addClass("hover-show");
            }
        });
        
        $(".side-fixed-menu-list .nav-link-tab, .slide-menu-panel, .slide-menu-panel-wrapper.hover-menu-panel").on("mouseleave", function () {
            // Don't auto-close if click menu was manually opened via button
            if ($(".click-menu-panel-wrapper").hasClass("menu-open")) {
                return;
            }
            
            clearTimeout(hideTimer);
            hideTimer = setTimeout(() => {
                if (
                    !$(".side-fixed-menu-list .nav-link-tab:hover").length &&
                    !$(".slide-menu-panel:hover").length &&
                    !$(".slide-menu-panel-wrapper.hover-menu-panel:hover").length
                ) {
                    if (!$(".side-fixed-menu-list .nav-link-tab.active:hover").length) {
                        // Hide hover menu on hover out
                        $(".slide-menu-panel-wrapper.hover-menu-panel").removeClass("hover-show");
                        $(".slide-menu-panel").hide();
                        $(".side-fixed-menu-list .nav-link-tab").removeClass("show-indicator");
                    }
                }
            }, 50);
        });

       

        (function initFlattening() {
            var $wrapper = $(".mobile-menu-wrapper");
            var $panels = $wrapper.find(".mobile-menu-panel").toArray();

            $panels.forEach(function (node) {
                var $n = $(node);
                $n.detach();
                $wrapper.append($n);
            });
        })();

        function getPathTo(targetSelector) {
            var $target = $(targetSelector);
            if (!$target.length) return [];
            var path = [];
            var $cur = $target;
            while ($cur && $cur.length) {
                path.push($cur);
                var parentSel = $cur.data("parent");
                if (!parentSel) break;
                $cur = $(parentSel);
                if (!$cur.length) break;
            }
            path.reverse();
            return path;
        }

        function applyPath($pathArr) {
            $(".mobile-menu-panel").removeClass("active slide-out").css("z-index", "");

            if (!$pathArr || $pathArr.length === 0) {
                $("#mobile-menu-main").addClass("active border-top").css("z-index", 200);
                updateHeader("#mobile-menu-main");
                return;
            }
            var baseZ = 200;
            for (var i = 0; i < $pathArr.length; i++) {
                var $p = $pathArr[i];
                var z = baseZ + i * 2;
                $p.css("z-index", z);
                if (i < $pathArr.length - 1) {
                    $p.addClass("slide-out");
                } else {
                    $p.addClass("active border-top");
                }
                updateHeader($p);
            }
        }

        function updateHeader(panel) {
            var $p = (panel instanceof jQuery) ? panel : $(panel);
            if (!$p.length) return;
            var title = $p.data("title") || "";
            $p.find(".menu-header .menu-title").first().text(title);
        }

        function resetMenuToMain() {
            $(".mobile-menu-wrapper").css("right", "-100%");
            $(".mobile-menu-panel").removeClass("active slide-out").css("z-index", "");
            $("#mobile-menu-main").addClass("active border-top").css("z-index", 200);
            updateHeader("#mobile-menu-main");
        }

        $(document).on("click", ".menu-item[data-target]", function (e) {
            e.preventDefault();
            var targetSel = $(this).data("target");
            var $target = $(targetSel);
            if (!$target.length) {
                console.warn("Target not found:", targetSel);
                return;
            }
            var path = getPathTo(targetSel);
            if (path.length === 0) {
                applyPath([$("#mobile-menu-main")]);
                return;
            }
            applyPath(path);
        });

        $(document).on("click", ".menu-header", function (e) {
            var $cur = $(this).closest(".mobile-menu-panel");
            var parentSel = $cur.data("parent");
            if (!parentSel) {
                return;
            }
            var path = getPathTo(parentSel);
            if (path.length === 0) {
                applyPath([$("#mobile-menu-main")]);
            } else {
                applyPath(path);
            }
        });
        $(document).ready(function () {
            $(".mobile-menu-panel").each(function () {
                updateHeader($(this));
            });
            $(".mobile-menu-panel").removeClass("active slide-out").css("z-index", "");
            $("#mobile-menu-main").addClass("active border-top").css("z-index", 200);
        });

// Toggle click menu panel on menu button click ONLY
$(document).ready(function() {
    // Toggle click menu on menu button click - uses transform/translate
    $("#menu-btn").on("click", function(e) {
        e.preventDefault();
        e.stopPropagation();
        const $clickMenuWrapper = $(".click-menu-panel-wrapper");
        const $mainContent = $(".main-content-wrapper");
        const $filterBar = $(".filter-bar-section");
        const $footer = $("footer");
        const $campaignMenuBtn = $("#campaign-menu-btn");
        
        // Toggle click menu open/close with transform
        $clickMenuWrapper.toggleClass("menu-open");
        
        // Adjust main content, filters, and footer when click menu is open
        if (!$clickMenuWrapper.hasClass("menu-open")) {
            // Closing click menu
            $mainContent.removeClass("has-slide-menu");
            $filterBar.removeClass("has-slide-menu");
            $footer.removeClass("has-slide-menu");
            $(".click-menu-panel").hide();
            $(".side-fixed-menu-list .nav-link-tab").removeClass("show-indicator");
        } else {
            // Opening click menu via button - adjust layout
            $mainContent.addClass("has-slide-menu");
            $filterBar.addClass("has-slide-menu");
            $footer.addClass("has-slide-menu");
            // Show the click campaign menu by default and highlight the button
            $("#click-campaign-menu").show();
            $campaignMenuBtn.addClass("show-indicator");
        }
    });
    
    // Prevent closing sidebar unless menu button is used
    $(document).on("click", function(e) {
        const $clickMenuWrapper = $(".click-menu-panel-wrapper");
        const $target = $(e.target);
        const clickedMenuBtn = $target.closest("#menu-btn").length > 0;
        if (clickedMenuBtn) {
            return; // handled by button listener
        }
        // Clicking outside does nothing now; sidebar stays open until menu button toggles.
    });
    
    // Prevent click menu from closing when clicking inside
    $(".click-menu-panel-wrapper").on("click", function(e) {
        e.stopPropagation();
    });
});
