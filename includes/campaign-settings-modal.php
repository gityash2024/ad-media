<!-- Campaign Settings Modal -->
<div class="ga-campaign-settings-modal" id="campaignSettingsModal">
    <div class="ga-campaign-settings-backdrop"></div>
    <div class="ga-campaign-settings-content">
        <div class="ga-campaign-settings-header">
            <div class="ga-campaign-settings-title-section">
                <h3 class="ga-campaign-settings-title">Campaign settings</h3>
                <div class="ga-campaign-status-badges">
                    <span class="ga-status-badge paused">Status: Paused</span>
                    <span class="ga-status-badge">Type: Search</span>
                </div>
            </div>
            <button class="ga-campaign-settings-close" id="closeCampaignSettings">
                <span class="material-icons">close</span>
            </button>
        </div>
        
        <div class="ga-campaign-settings-body">
            <!-- Campaign Details -->
            <div class="ga-settings-section">
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Campaign name</label>
                    <div class="ga-settings-value">
                        <input type="text" id="campaignNameInput" value="Search campaign - Tbs Studio@3 oct" class="ga-settings-input">
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Campaign status</label>
                    <div class="ga-settings-value">
                        <select id="campaignStatusSelect" class="ga-settings-select">
                            <option value="paused" selected>Paused</option>
                            <option value="enabled">Enabled</option>
                            <option value="removed">Removed</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Marketing Objective</label>
                    <div class="ga-settings-value">
                        <select id="marketingObjectiveSelect" class="ga-settings-select">
                            <option value="none" selected>No marketing objective selected</option>
                            <option value="sales">Sales</option>
                            <option value="leads">Leads</option>
                            <option value="website_traffic">Website traffic</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
            </div>
            
            <!-- Networks -->
            <div class="ga-settings-section">
                <div class="ga-settings-section-title">Networks</div>
                <div class="ga-settings-item">
                    <div class="ga-settings-value">
                        <select id="networksSelect" class="ga-settings-select">
                            <option value="search" selected>Google Search Network</option>
                            <option value="display">Google Display Network</option>
                            <option value="both">Search & Display Networks</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <p>Ads can appear near Google Search results and other Google sites when people search for terms that are relevant to your keywords.</p>
                        <label class="ga-checkbox-label">
                            <input type="checkbox" id="includeSearchPartners" checked>
                            <span>Include Google search partners</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Budget and Bidding Optimization -->
            <div class="ga-settings-section">
                <div class="ga-settings-section-title">Budget and bidding optimization</div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Budget</label>
                    <div class="ga-settings-value">
                        <input type="text" id="budgetInput" value="₹100.00/day" class="ga-settings-input">
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <p>Set your average daily budget for this campaign.</p>
                        <p class="ga-info-text">For the month, you won't pay more than your daily budget times the average number of days in a month. Some days you might spend less than your daily budget, and on others you might spend up to twice as much. <a href="#" class="ga-link">Learn more about average daily budget</a></p>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Conversion goals</label>
                    <div class="ga-settings-value">
                        <select id="conversionGoalsSelect" class="ga-settings-select">
                            <option value="account-default" selected>Account-default</option>
                            <option value="purchases">Purchases</option>
                            <option value="add-to-cart">Add to cart</option>
                            <option value="begin-checkout">Begin checkout</option>
                            <option value="page-views">Page views</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Bidding</label>
                    <div class="ga-settings-value">
                        <select id="biddingSelect" class="ga-settings-select">
                            <option value="maximize-clicks" selected>Maximize clicks</option>
                            <option value="target-cpa">Target CPA</option>
                            <option value="target-roas">Target ROAS</option>
                            <option value="maximize-conversions">Maximize conversions</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <label class="ga-checkbox-label">
                            <input type="checkbox" id="maxCpcLimit" checked>
                            <span>Set a maximum cost per click bid limit</span>
                        </label>
                        <div id="maxCpcInputWrapper" style="margin-top: 8px;">
                            <input type="text" id="maxCpcInput" value="₹15.00" class="ga-settings-input" style="max-width: 150px;">
                            <a href="#" class="ga-link" style="margin-left: 8px;">Change bid strategy</a>
                        </div>
                        <div class="ga-info-box" style="margin-top: 8px;">
                            <p><strong>Edit your bid strategy</strong></p>
                            <p>With 'Maximize clicks', Google Ads automatically sets your bids to help get as many clicks as possible within your budget. A maximum CPC bid limit caps each cost-per-click bid. This could limit the clicks on your ad. <a href="#" class="ga-link">Learn more</a></p>
                        </div>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Customer acquisition</label>
                    <div class="ga-settings-value">
                        <select id="customerAcquisitionSelect" class="ga-settings-select">
                            <option value="equal" selected>Bid equally for new and existing customers</option>
                            <option value="new">Bid higher for new customers</option>
                            <option value="existing">Bid higher for existing customers</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Value rules</label>
                    <div class="ga-settings-value">
                        <select id="valueRulesSelect" class="ga-settings-select">
                            <option value="none" selected>No rule set</option>
                            <option value="custom">Custom rule</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <p>Conversion value rules allow you to set conditions, such as audience or location, to adjust conversion values based on your customers' attributes and their relative value to your business. Only one rule can execute for each conversion event. <a href="#" class="ga-link">Learn more</a></p>
                        <button class="ga-btn-secondary" style="margin-top: 8px;">+ Create Google Ads Value Rule</button>
                    </div>
                </div>
            </div>
            
            <!-- AI Max for Search campaigns -->
            <div class="ga-settings-section">
                <div class="ga-settings-section-title">AI Max for Search campaigns</div>
                <div class="ga-ai-max-content">
                    <h4>Get the best AI-powered performance on Google Search</h4>
                    <p>Advertisers that activate AI Max in Search Campaigns will typically see 14% more conversions or conv value at a similar CPA / ROAS</p>
                    <ul class="ga-ai-max-features">
                        <li>
                            <span class="material-icons">trending_up</span>
                            <div>
                                <strong>Engage more customers and boost performance.</strong> Easily expand your keywords with broad match technology and let Google AI match content from your data feed, landing pages, and assets to help you show up on more relevant searches. New ad group settings help you guide which customers you reach.
                            </div>
                        </li>
                        <li>
                            <span class="material-icons">tune</span>
                            <div>
                                <strong>Tailor your ads and keep them fresh by using a data feed.</strong> You choose which items from your feed you'd like to show ads for and use to reach additional users. Use Google AI to serve the most relevant ad content and landing pages to each customer based on their unique interest and intent.
                            </div>
                        </li>
                        <li>
                            <span class="material-icons">lightbulb</span>
                            <div>
                                <strong>Take charge and understand how the newest and best Google AI is working for you.</strong> You'll get new actionable insights in search term reports that show how AI Max improves performance.
                            </div>
                        </li>
                    </ul>
                    <div class="ga-ai-max-toggle">
                        <label class="ga-toggle-label">
                            <input type="checkbox" id="aiMaxToggle">
                            <span class="ga-toggle-slider"></span>
                            <span>Optimize your campaign with AI Max <span class="ga-beta-badge">BETA</span></span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Asset Optimization -->
            <div class="ga-settings-section">
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Asset Optimization</label>
                    <div class="ga-settings-value">
                        <select id="assetOptimizationSelect" class="ga-settings-select">
                            <option value="off" selected>Text customization and Final URL expansion turned off</option>
                            <option value="on">Text customization and Final URL expansion turned on</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Brands</label>
                    <div class="ga-settings-value">
                        <div class="ga-brands-display">
                            <span>Limiting to: 0 brand lists</span>
                            <span>Excluding: 0 brand lists</span>
                        </div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
            </div>
            
            <!-- Other Settings -->
            <div class="ga-settings-section">
                <div class="ga-settings-section-title">Other settings</div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Locations</label>
                    <div class="ga-settings-value">
                        <div class="ga-location-display">20 km around Sultanpur Metro Station, Sultanpur, New Delhi, Delhi (radius)</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Languages</label>
                    <div class="ga-settings-value">
                        <select id="languagesSelect" class="ga-settings-select">
                            <option value="english" selected>English</option>
                            <option value="hindi">Hindi</option>
                            <option value="spanish">Spanish</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">EU political ads</label>
                    <div class="ga-settings-value">
                        <div class="ga-eu-political-display">Doesn't have EU political ads</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Automatically created assets</label>
                    <div class="ga-settings-value">
                        <select id="autoAssetsSelect" class="ga-settings-select">
                            <option value="off" selected>Off: Use only assets I provide directly for my ads</option>
                            <option value="on">On: Use my content from my landing page, domain, and ads in combination with assets I provide</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <div class="ga-info-box">
                            <p>Automatically created assets have moved into AI Max for all new Search campaigns and have been renamed to Text customization. Turn on AI Max to continue using this setting.</p>
                            <button class="ga-btn-primary" style="margin-top: 8px;">Turn on AI Max</button>
                        </div>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Start and end dates</label>
                    <div class="ga-settings-value">
                        <div class="ga-dates-display">
                            <span>Start date: October 4, 2025</span>
                            <span>End date: Not set</span>
                        </div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Broad match keywords</label>
                    <div class="ga-settings-value">
                        <select id="broadMatchSelect" class="ga-settings-select">
                            <option value="off" selected>Off: Use keyword match types</option>
                            <option value="on">On: Use broad match technology</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Dynamic Search Ads setting</label>
                    <div class="ga-settings-value">
                        <div class="ga-dsa-display">Get automated search targeting and customized ad headlines based on your website</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Ad rotation</label>
                    <div class="ga-settings-value">
                        <select id="adRotationSelect" class="ga-settings-select">
                            <option value="optimize" selected>Optimize: Prefer best performing ads</option>
                            <option value="rotate">Do not optimize: Rotate ads indefinitely</option>
                        </select>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                    <div class="ga-settings-description">
                        <div class="ga-info-box">
                            <p>Show ads that are expected to get more clicks or conversions. Recommended for most advertisers.</p>
                        </div>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Campaign URL options</label>
                    <div class="ga-settings-value">
                        <div class="ga-url-options-display">No options set</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Page feeds</label>
                    <div class="ga-settings-value">
                        <div class="ga-page-feeds-display">Add page feeds to your campaign</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">IP exclusions</label>
                    <div class="ga-settings-value">
                        <div class="ga-ip-exclusions-display">No exclusions set</div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
                
                <div class="ga-settings-item">
                    <label class="ga-settings-label">Brands</label>
                    <div class="ga-settings-value">
                        <div class="ga-brands-display">
                            <span>Limiting to: 0 brand lists</span>
                            <span>Excluding: 0 brand lists</span>
                        </div>
                        <span class="material-icons ga-dropdown-arrow">arrow_drop_down</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="ga-campaign-settings-footer">
            <button class="ga-btn-secondary" id="cancelCampaignSettings">Cancel</button>
            <button class="ga-btn-primary" id="saveCampaignSettings">Save</button>
        </div>
    </div>
</div>

<style>
.ga-campaign-settings-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10000;
}

.ga-campaign-settings-modal.show {
    display: flex;
}

.ga-campaign-settings-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(2px);
}

.ga-campaign-settings-content {
    position: relative;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    margin: auto;
    background: var(--ga-surface);
    border-radius: 12px;
    box-shadow: 0 8px 32px var(--ga-shadow);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ga-campaign-settings-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 24px;
    border-bottom: 1px solid var(--ga-border);
}

.ga-campaign-settings-title-section {
    flex: 1;
}

.ga-campaign-settings-title {
    font-size: 20px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0 0 8px 0;
}

.ga-campaign-status-badges {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.ga-status-badge {
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 4px;
    background: var(--ga-surface-hover);
    color: var(--ga-text);
}

.ga-status-badge.paused {
    background: #fef3e2;
    color: #b45309;
}

.ga-campaign-settings-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: var(--ga-text-muted);
    display: flex;
    align-items: center;
    justify-content: center;
}

.ga-campaign-settings-close:hover {
    color: var(--ga-text);
    background: var(--ga-surface-hover);
    border-radius: 50%;
}

.ga-campaign-settings-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px 24px;
}

.ga-settings-section {
    margin-bottom: 24px;
}

.ga-settings-section-title {
    font-size: 16px;
    font-weight: 500;
    color: var(--ga-text);
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--ga-border);
}

.ga-settings-item {
    margin-bottom: 20px;
}

.ga-settings-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: var(--ga-text);
    margin-bottom: 8px;
}

.ga-settings-value {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
}

.ga-settings-input,
.ga-settings-select {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    color: var(--ga-text);
    font-size: 13px;
    outline: none;
}

.ga-settings-input:focus,
.ga-settings-select:focus {
    border-color: var(--ga-blue);
    box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.16);
}

.ga-dropdown-arrow {
    color: var(--ga-text-muted);
    font-size: 20px;
    pointer-events: none;
}

.ga-settings-description {
    margin-top: 8px;
    font-size: 12px;
    color: var(--ga-text-muted);
}

.ga-settings-description p {
    margin: 4px 0;
    line-height: 1.5;
}

.ga-link {
    color: var(--ga-blue);
    text-decoration: none;
}

.ga-link:hover {
    text-decoration: underline;
}

.ga-checkbox-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    margin-top: 8px;
}

.ga-checkbox-label input[type="checkbox"] {
    cursor: pointer;
}

.ga-info-box {
    padding: 12px;
    background: var(--ga-surface-hover);
    border-radius: 4px;
    margin-top: 8px;
}

.ga-info-box p {
    margin: 4px 0;
    font-size: 12px;
    color: var(--ga-text);
}

.ga-info-text {
    font-size: 12px;
    color: var(--ga-text-muted);
    line-height: 1.5;
}

.ga-location-display,
.ga-dates-display,
.ga-dsa-display,
.ga-url-options-display,
.ga-page-feeds-display,
.ga-ip-exclusions-display,
.ga-eu-political-display {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    color: var(--ga-text);
    font-size: 13px;
}

.ga-brands-display {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 10px 12px;
    border: 1px solid var(--ga-border);
    border-radius: 4px;
    background: var(--ga-surface);
    color: var(--ga-text);
    font-size: 13px;
}

.ga-ai-max-content {
    padding: 16px;
    background: var(--ga-surface-hover);
    border-radius: 8px;
}

.ga-ai-max-content h4 {
    font-size: 16px;
    font-weight: 500;
    color: var(--ga-text);
    margin: 0 0 8px 0;
}

.ga-ai-max-content > p {
    font-size: 13px;
    color: var(--ga-text-muted);
    margin: 0 0 16px 0;
}

.ga-ai-max-features {
    list-style: none;
    padding: 0;
    margin: 0 0 16px 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.ga-ai-max-features li {
    display: flex;
    gap: 12px;
    align-items: flex-start;
}

.ga-ai-max-features .material-icons {
    color: var(--ga-blue);
    font-size: 24px;
    margin-top: 2px;
}

.ga-ai-max-features div {
    flex: 1;
}

.ga-ai-max-features strong {
    display: block;
    margin-bottom: 4px;
    color: var(--ga-text);
}

.ga-ai-max-features p {
    font-size: 13px;
    color: var(--ga-text-muted);
    margin: 0;
}

.ga-ai-max-toggle {
    margin-top: 16px;
}

.ga-toggle-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-size: 14px;
    color: var(--ga-text);
}

.ga-toggle-label input[type="checkbox"] {
    display: none;
}

.ga-toggle-slider {
    position: relative;
    width: 44px;
    height: 24px;
    background: #ccc;
    border-radius: 12px;
    transition: background 0.3s;
}

.ga-toggle-slider:before {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: white;
    top: 2px;
    left: 2px;
    transition: transform 0.3s;
}

.ga-toggle-label input[type="checkbox"]:checked + .ga-toggle-slider {
    background: var(--ga-blue);
}

.ga-toggle-label input[type="checkbox"]:checked + .ga-toggle-slider:before {
    transform: translateX(20px);
}

.ga-beta-badge {
    display: inline-block;
    padding: 2px 6px;
    background: var(--ga-blue);
    color: white;
    border-radius: 3px;
    font-size: 10px;
    font-weight: 600;
    margin-left: 4px;
}

.ga-campaign-settings-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 16px 24px;
    border-top: 1px solid var(--ga-border);
}

.ga-btn-primary,
.ga-btn-secondary {
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.15s;
}

.ga-btn-primary {
    background: var(--ga-blue);
    color: #fff;
}

.ga-btn-primary:hover {
    background: #1765cc;
    box-shadow: 0 2px 4px rgba(26, 115, 232, 0.3);
}

.ga-btn-secondary {
    background: transparent;
    color: var(--ga-blue);
}

.ga-btn-secondary:hover {
    background: rgba(26, 115, 232, 0.08);
}
</style>

