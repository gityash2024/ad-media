<?php 
$currentPage = 'index';
include("includes/header.php"); 
?>

<!-- Filters Section -->
<?php include("includes/filters.php"); ?>

<!-- Main Content Section -->
<section class="main-section d-flex w-100 pb-5">
	<div class="container-fluid webContent">
		<div class="row">
			<div class="col-12">
				<?php include("pages/insights.php"); ?>
			</div>
		</div>
	</div>
</section>

<div id="drawerBackdrop" class="drawer-backdrop" aria-hidden="true"></div>

<!-- Right-side drawer -->
<aside id="rightDrawer" class="right-drawer" role="dialog" aria-modal="true" aria-labelledby="drawerTitle" hidden>

  <div class="drawer-header">
    <button id="drawerClose" class="icon-button" aria-label="Close drawer">
      <!-- X icon -->
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    <h3 id="drawerTitle">Campaign diagnostics</h3>
  </div>

  <div id="drawerContent" class="drawer-content" tabindex="0">
    <!-- JS will inject campaign details here -->
    <div class="drawer-meta">
      <div class="drawer-campaign-id">Campaign #<span id="drawerCampaignId"></span></div>
      <div class="drawer-status">Status: <span id="drawerCampaignStatus"></span></div>
    </div>

    <div class="drawer-filters" id="drawerFilters">
      <!-- small pills e.g All / Ads / Goals etc. (optional) -->
    </div>

    <div id="drawerIssues" class="drawer-issues">
      <!-- JS will inject issue cards (accordion style) -->
    </div>

    <div class="drawer-footer">
      <div class="help-cta">Helpful? 
         <button class="tiny-btn">👍</button>
         <button class="tiny-btn">👎</button>
      </div>
    </div>
  </div>
</aside>

<?php include("includes/footer.php"); ?>