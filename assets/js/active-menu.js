// URL-based Active Menu Detection
$(document).ready(function() {
    function getCurrentPage() {
        var path = window.location.pathname;
        var page = path.split('/').pop();
        
        // Remove .php extension if present
        if (page && page.endsWith('.php')) {
            page = page.replace('.php', '');
        }
        
        // Handle index.php or empty
        if (!page || page === '' || page === 'index.php' || page === 'index') {
            return 'index';
        }
        
        return page;
    }
    
    function normalizePageName(page) {
        // Convert to lowercase and handle special cases
        page = page.toLowerCase();
        
        // Handle dashboard variations
        if (page === 'dashboard') {
            return 'dashboards';
        }
        
        return page;
    }
    
    function setActiveMenu() {
        var currentPage = normalizePageName(getCurrentPage());
        var matchedOnce = false;
        
        // Remove all active classes first
        $('.menu-link').removeClass('active');
        $('.side-fixed-menu-list .nav-link-tab').removeClass('active show-indicator');
        $('.overview-menu.dropdown-toggle').removeClass('active');
        
        // Find and activate matching menu link
        $('.menu-link').each(function() {
            var $link = $(this);
            var pageData = $link.data('page');
            var href = $link.attr('href') || '';
            
            // Get page name from href
            var hrefPage = '';
            if (href) {
                // Extract page name from href
                if (href.includes('index.php') || href === 'index.php' || href === 'index' || href === '' || href === '#') {
                    hrefPage = 'index';
                } else {
                    // Extract filename from href
                    var hrefParts = href.split('/');
                    var hrefFile = hrefParts[hrefParts.length - 1];
                    hrefPage = hrefFile.replace('.php', '').toLowerCase();
                }
            }
            
            // Normalize page names for comparison
            var normalizedPageData = pageData ? normalizePageName(pageData) : '';
            var normalizedHrefPage = hrefPage ? normalizePageName(hrefPage) : '';
            
            // Match by data-page attribute or href
            if (!matchedOnce && (normalizedPageData === currentPage || normalizedHrefPage === currentPage)) {
                $link.addClass('active');
                matchedOnce = true;
                
                // Also activate parent dropdown
                var $dropdown = $link.closest('.dropdown');
                if ($dropdown.length) {
                    var $toggle = $dropdown.find('.dropdown-toggle');
                    $toggle.addClass('active').attr('aria-expanded', 'true');
                    $dropdown.find('.dropdown-menu').addClass('show');
                }

                // Activate the corresponding sidebar icon/tab
                var panelId = $link.closest('.slide-menu-panel').attr('id') || '';
                if (panelId.startsWith('click-')) {
                    panelId = panelId.replace('click-', '');
                }
                if (panelId) {
                    var $tab = $('.side-fixed-menu-list .nav-link-tab[data-target="#' + panelId + '"]');
                    $tab.addClass('active show-indicator');
                }
            }
        });
        
        // Also check for dashboard.php file (maps to dashboards menu)
        if (currentPage === 'dashboards' || currentPage === 'dashboard') {
            $('.menu-link[data-page="dashboards"], .menu-link[href*="dashboards"], .menu-link[href*="dashboard"]').addClass('active');
            var $dashboardLink = $('.menu-link[data-page="dashboards"]');
            if ($dashboardLink.length) {
                $dashboardLink.closest('.dropdown').find('.dropdown-toggle').addClass('active');
            }
        }
        
    }
    
    // Set active menu on page load
    setActiveMenu();
    
    // Update active state when clicking menu links
    $('.menu-link').on('click', function() {
        // Remove active from all
        $('.menu-link').removeClass('active');
        // Add active to clicked
        $(this).addClass('active');
    });
});
