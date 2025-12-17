<section class="filter-bar-section  ">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-12 p-0">
                    <div class="filter-bar d-flex align-items-center gap-3 position-relative p-0">
                        <!-- View Dropdown -->
                        <div class="filter-dropdown">
                            <button class="filter-dropdown-btn is-selected" id="viewDropdownBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon-20 mt-2" viewBox="0 0 24 24">
                            <path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" />
                        </svg>
                                <div class="filter-text">
                                    <span class="filter-label">View (2 filters)</span>
                                    <span class="filter-value">All campaigns</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon-16 chevron-icon" viewBox="0 0 24 24">
                                    <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Campaign Dropdown -->
                        <div class="filter-dropdown">
                            <button class="filter-dropdown-btn" id="campaignDropdownBtn">
                                <div class="filter-text">
                                    <span class="filter-label">Campaigns (2)</span>
                                    <span class="filter-value">Select a campaign</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon-16 chevron-icon" viewBox="0 0 24 24">
                                    <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z" />
                                </svg>
                            </button>
                        </div>

                     

                        <!-- View Selection Modal -->
    <div class="filter-modal view-modal" id="viewModal" data-trigger="#viewDropdownBtn">
        <div class="filter-modal-backdrop"></div>
        <div class="filter-modal-content" role="dialog" aria-modal="true">
            <div class="filter-modal-header">
                <h3 class="filter-modal-title">Select view</h3>
                <div class="filter-modal-actions">
                    <button class="btn-ghost btn-feedback" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-18" viewBox="0 0 24 24">
                            <path d="M9,22A1,1 0 0,1 8,21V18H4A2,2 0 0,1 2,16V4C2,2.89 2.9,2 4,2H20A2,2 0 0,1 22,4V16A2,2 0 0,1 20,18H13.9L10.2,21.71C10,21.9 9.75,22 9.5,22V22H9M10,16V19.08L13.08,16H20V4H4V16H10Z" />
                        </svg>
                        <span>Feedback</span>
                    </button>
                    <button class="filter-modal-close" id="closeViewModal" aria-label="Close view selection">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                            <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="filter-modal-body view-modal-body">
                <!-- Views Section -->
                <div class="view-section">
                    <div class="view-section-header">Views</div>
                    <button class="view-item" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                            <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                        </svg>
                        <span>df</span>
                    </button>
                </div>

                <!-- Campaign Types Section -->
                <div class="view-section">
                    <div class="view-section-header">Campaign types</div>
                    <button class="view-item active" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                            <path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" />
                        </svg>
                        <span>All campaigns</span>
                    </button>
                    <button class="view-item" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                            <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
                        </svg>
                        <span>Search campaigns</span>
                    </button>
                    <button class="view-item" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                            <path d="M17,10.5V7A1,1 0 0,0 16,6H4A1,1 0 0,0 3,7V17A1,1 0 0,0 4,18H16A1,1 0 0,0 17,17V13.5L21,17.5V6.5L17,10.5Z" />
                        </svg>
                        <span>Video campaigns</span>
                    </button>
                </div>
            </div>

            <div class="filter-modal-footer view-modal-footer">
                <button class="create-view-btn" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-18" viewBox="0 0 24 24">
                        <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />
                    </svg>
                    Create view
                </button>
            </div>
        </div>
    </div>

    <!-- Campaign Selection Modal -->
    <div class="filter-modal campaign-modal" id="campaignModal" data-trigger="#campaignDropdownBtn">
        <div class="filter-modal-backdrop"></div>
        <div class="filter-modal-content" role="dialog" aria-modal="true">
            <div class="filter-modal-header">
                <h3 class="filter-modal-title">Select a campaign</h3>
                <button class="filter-modal-close" id="closeCampaignModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                        <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" />
                    </svg>
                </button>
            </div>
            
            <div class="filter-modal-body">
                <!-- Search Box -->
                <div class="modal-search">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                        <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
                    </svg>
                    <input type="text" placeholder="Search campaigns" class="modal-search-input">
                </div>

                <!-- Campaign List -->
                <div class="campaign-list">
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign1" class="campaign-checkbox" value="Search campaign - Tbs Studio@3 oct">
                        <label for="campaign1">Search campaign - Tbs Studio@3 oct</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign2" class="campaign-checkbox" value="Search-2">
                        <label for="campaign2">Search-2</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign3" class="campaign-checkbox" value="Video views - 2025-10-11">
                        <label for="campaign3">Video views - 2025-10-11</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign4" class="campaign-checkbox" value="Performance Max-2">
                        <label for="campaign4">Performance Max-2</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign5" class="campaign-checkbox" value="Campaign #1">
                        <label for="campaign5">Campaign #1</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign6" class="campaign-checkbox" value="Summer Sale 2025">
                        <label for="campaign6">Summer Sale 2025</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign7" class="campaign-checkbox" value="Brand Awareness Campaign">
                        <label for="campaign7">Brand Awareness Campaign</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign8" class="campaign-checkbox" value="Holiday Shopping 2025">
                        <label for="campaign8">Holiday Shopping 2025</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign9" class="campaign-checkbox" value="Product Launch Video">
                        <label for="campaign9">Product Launch Video</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign10" class="campaign-checkbox" value="Remarketing - Cart Abandoners">
                        <label for="campaign10">Remarketing - Cart Abandoners</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign11" class="campaign-checkbox" value="Black Friday Sale">
                        <label for="campaign11">Black Friday Sale</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign12" class="campaign-checkbox" value="Mobile App Install">
                        <label for="campaign12">Mobile App Install</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign13" class="campaign-checkbox" value="Spring Collection 2025">
                        <label for="campaign13">Spring Collection 2025</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign14" class="campaign-checkbox" value="YouTube Brand Story">
                        <label for="campaign14">YouTube Brand Story</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign15" class="campaign-checkbox" value="Retargeting - Website Visitors">
                        <label for="campaign15">Retargeting - Website Visitors</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign16" class="campaign-checkbox" value="New Year Promotion">
                        <label for="campaign16">New Year Promotion</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign17" class="campaign-checkbox" value="Desktop Only Campaign">
                        <label for="campaign17">Desktop Only Campaign</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign18" class="campaign-checkbox" value="End of Season Clearance">
                        <label for="campaign18">End of Season Clearance</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign19" class="campaign-checkbox" value="Tablet Optimized Display">
                        <label for="campaign19">Tablet Optimized Display</label>
                    </div>
                    <div class="campaign-item">
                        <input type="checkbox" id="campaign20" class="campaign-checkbox" value="Multi-Device Video Campaign">
                        <label for="campaign20">Multi-Device Video Campaign</label>
                    </div>
                </div>
            </div>

            <div class="filter-modal-footer justify-content-between">
                <button class="btn-secondary">Clear all</button>
                <div class="d-flex gap-2">
                    <button class="btn-secondary" id="cancelCampaign">Cancel</button>
                    <button class="btn-primary">Apply</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Filter Modal -->
    <div class="filter-modal add-filter-modal" id="addFilterModal" data-trigger="#addFilterBtn">
        <div class="filter-modal-backdrop"></div>
        <div class="filter-modal-content" role="dialog" aria-modal="true">
            <div class="filter-modal-header">
                <h3 class="filter-modal-title" id="addFilterTitle">Add filter</h3>
                <button class="filter-modal-close" id="closeAddFilter" aria-label="Close add filter">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-20" viewBox="0 0 24 24">
                        <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" />
                    </svg>
                </button>
            </div>
            <div class="filter-modal-body">
                <div class="filter-operator-block">
                    <label class="filter-operator-label" for="filterOperatorSelect">Operator</label>
                    <div class="filter-operator-select">
                        <select id="filterOperatorSelect" class="form-select"></select>
                        <span class="material-icons">arrow_drop_down</span>
                    </div>
                </div>

                <div class="filter-search-block">
                    <div class="search-input-wrap">
                        <span class="material-icons">search</span>
                        <input type="text" id="filterSearchInput" placeholder="Search">
                    </div>
                </div>

                <div class="filter-values-container" id="filterValueList">
                    <div class="filter-empty">No results</div>
                </div>
            </div>
            <div class="filter-modal-footer justify-content-end">
                <button class="btn-primary" id="applyAddFilter">Apply</button>
            </div>
        </div>
    </div>

                    </div>
                </div>
            </div>

            <!-- Filter Pills Row -->
            <div class="row">
                <div class="col-12 mt-4 mt-lg-1 p-0">
                    <div class="filter-pills-wrapper d-flex align-items-center gap-2">
                        <span class="filter-label-text">Filters</span>
                        <div class="d-flex align-items-center gap-2 flex-wrap" id="filterPills"></div>
                        <input class="add-filter-btn" placeholder="Add Filters" id="addFilterBtn" aria-haspopup="true" aria-expanded="false"></button>
                        <div class="filter-menu" id="filterMenu" role="menu" aria-hidden="true"></div>
                        <button class="save-btn ms-auto button-with-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon-18" viewBox="0 0 24 24">
                                <path d="M15,9H5V5H15M12,19A3,3 0 0,1 9,16A3,3 0 0,1 12,13A3,3 0 0,1 15,16A3,3 0 0,1 12,19M17,3H5C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V7L17,3Z" />
                            </svg>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

 
