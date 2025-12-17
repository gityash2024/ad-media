<?php include("includes/header.php"); ?>

<!-- Ensure Material Icons Outlined is loaded -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Roboto', sans-serif;
        color: #202124;
        font-size: 13px;
        margin: 0;
        padding: 0;
    }

    .ga-container {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100vh;
    }

    /* Top Nav */
    .ga-nav-1 {
        display: flex;
        align-items: center;
        padding: 0 16px;
        border-bottom: 1px solid #dadce0;
        background: #fff;
        height: 64px;
        flex-shrink: 0;
    }

    .ga-back-btn {
        color: #5f6368;
        margin-right: 16px;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    .ga-page-title {
        font-size: 22px;
        font-weight: 400;
        color: #202124;
    }

    /* Main Content */
    .ga-main-content {
        flex: 1;
        overflow-y: auto;
        padding: 24px;
        max-width: 960px;
        margin: 0 auto;
        width: 100%;
        box-sizing: border-box;
    }

    /* Form Sections */
    .ga-form-section {
        background: #fff;
        border: 1px solid #dadce0;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .ga-section-title {
        font-size: 16px;
        font-weight: 500;
        margin: 0 0 24px 0;
        color: #202124;
    }

    .ga-form-row {
        display: flex;
        margin-bottom: 24px;
        align-items: flex-start;
    }

    .ga-form-row:last-child {
        margin-bottom: 0;
    }

    .ga-label {
        width: 180px;
        font-size: 13px;
        font-weight: 500;
        color: #3c4043;
        padding-top: 8px;
        flex-shrink: 0;
    }

    .ga-input-group {
        flex: 1;
        max-width: 600px;
    }

    .ga-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #dadce0;
        border-radius: 4px;
        font-size: 13px;
        color: #202124;
        box-sizing: border-box;
        height: 36px;
    }

    .ga-input:focus {
        border-color: var(--ga-blue);
        outline: none;
    }

    .ga-select {
        padding: 8px 32px 8px 12px;
        border: 1px solid #dadce0;
        border-radius: 4px;
        font-size: 13px;
        color: #202124;
        background: #fff url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBkPSJNNyAxMGw1IDUgNS01eiIvPjwvc3ZnPg==') no-repeat right 4px center;
        appearance: none;
        cursor: pointer;
        height: 36px;
    }

    .ga-select:focus {
        border-color: var(--ga-blue);
        outline: none;
    }

    .ga-helper-text {
        font-size: 12px;
        color: #5f6368;
        margin-top: 4px;
    }

    /* Action Section Specifics */
    .ga-action-container {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 4px;
        border: 1px solid #dadce0;
    }

    .ga-inline-flex {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .ga-link {
        color: var(--ga-blue);
        text-decoration: none;
        cursor: pointer;
        font-weight: 500;
    }

    .ga-link:hover {
        text-decoration: underline;
    }

    .ga-btn-secondary {
        background: #fff;
        border: 1px solid #dadce0;
        color: var(--ga-blue);
        padding: 0 16px;
        height: 36px;
        border-radius: 4px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .ga-btn-secondary:hover {
        background: #f1f3f4;
        border-color: #dadce0;
    }

    /* Frequency Section */
    .ga-freq-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .ga-radio-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 16px;
    }

    .ga-radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Footer */
    .ga-footer {
        padding: 16px 24px;
        border-top: 1px solid #dadce0;
        background: #fff;
        display: flex;
        gap: 12px;
        position: sticky;
        bottom: 0;
    }

    .ga-btn-primary {
        background: var(--ga-blue);
        color: #fff;
        border: none;
        padding: 0 24px;
        height: 36px;
        border-radius: 4px;
        font-weight: 500;
        cursor: pointer;
    }

    .ga-btn-primary:hover {
        background: #1557b0;
        box-shadow: 0 1px 2px rgba(60,64,67,0.3), 0 1px 3px 1px rgba(60,64,67,0.15);
    }

    .ga-chip {
        display: inline-flex;
        align-items: center;
        background: #e8f0fe;
        color: var(--ga-blue);
        padding: 0 12px;
        height: 32px;
        border-radius: 16px;
        font-size: 13px;
        margin-right: 8px;
    }

    .ga-chip .material-icons {
        font-size: 18px;
        margin-left: 4px;
        cursor: pointer;
    }

</style>

<div class="ga-container">
    <!-- Header -->
    <div class="ga-nav-1">
        <a href="campaigns.php" class="ga-back-btn">
            <span class="material-icons">arrow_back</span>
        </a>
        <h1 class="ga-page-title">Create new rule for campaigns</h1>
    </div>

    <!-- Main Content -->
    <div class="ga-main-content">
        <div class="ga-form-section">
            <!-- Type of rule -->
            <div class="ga-form-row">
                <div class="ga-label">Type of rule</div>
                <div class="ga-input-group">
                    <select class="ga-select" style="width: 300px;">
                        <option>Pause campaigns</option>
                        <option>Enable campaigns</option>
                        <option>Send email</option>
                        <option>Change budget</option>
                        <option>Change labels</option>
                    </select>
                </div>
            </div>

            <!-- Apply to -->
            <div class="ga-form-row">
                <div class="ga-label">Apply to</div>
                <div class="ga-input-group">
                    <div style="margin-bottom: 8px;">
                        <select class="ga-select" style="width: 200px;">
                            <option>All enabled campaigns</option>
                            <option>All campaigns</option>
                            <option>Selected campaigns</option>
                        </select>
                    </div>
                    <div class="ga-helper-text">
                        <span class="material-icons-outlined" style="font-size: 14px; vertical-align: text-bottom;">info</span>
                        Rule will apply to campaigns in the current view
                    </div>
                </div>
            </div>

            <!-- Conditions -->
            <div class="ga-form-row">
                <div class="ga-label">Condition</div>
                <div class="ga-input-group">
                    <button class="ga-btn-secondary">
                        <span class="material-icons">add</span>
                        Add condition
                    </button>
                </div>
            </div>
        </div>

        <div class="ga-form-section">
            <div class="ga-section-title">Frequency</div>
            
            <div class="ga-form-row">
                <div class="ga-label">Frequency</div>
                <div class="ga-input-group">
                    <div class="ga-freq-row">
                        <select class="ga-select">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                            <option>One time</option>
                        </select>
                        <span>at</span>
                        <select class="ga-select">
                            <option>8:00 AM</option>
                            <option>9:00 AM</option>
                            <option>10:00 AM</option>
                        </select>
                    </div>
                    <div class="ga-helper-text">
                        <span class="material-icons-outlined" style="font-size: 14px; vertical-align: text-bottom;">schedule</span>
                        Using account time zone: (GMT+05:30) India Standard Time
                    </div>
                </div>
            </div>

            <div class="ga-form-row">
                <div class="ga-label">Using data from</div>
                <div class="ga-input-group">
                    <select class="ga-select" style="width: 200px;">
                        <option>Previous day</option>
                        <option>Same day</option>
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="ga-form-section">
            <div class="ga-section-title">Email results</div>
            
            <div class="ga-form-row">
                <div class="ga-label">Email results</div>
                <div class="ga-input-group">
                    <div style="margin-bottom: 12px;">
                        <div class="ga-radio-option">
                            <input type="radio" name="email_pref" id="email_changes" checked>
                            <label for="email_changes">Only if there are changes or errors</label>
                        </div>
                        <div class="ga-radio-option" style="margin-top: 8px;">
                            <input type="radio" name="email_pref" id="email_always">
                            <label for="email_always">Every time this rule runs</label>
                        </div>
                        <div class="ga-radio-option" style="margin-top: 8px;">
                            <input type="radio" name="email_pref" id="email_errors">
                            <label for="email_errors">Only if there are errors</label>
                        </div>
                        <div class="ga-radio-option" style="margin-top: 8px;">
                            <input type="radio" name="email_pref" id="email_none">
                            <label for="email_none">No emails</label>
                        </div>
                    </div>
                    
                    <div style="margin-top: 16px;">
                        <div style="margin-bottom: 8px; font-weight: 500;">Emails will be sent to:</div>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                            <div class="ga-chip">
                                marketing@colladome.in
                                <span class="material-icons">close</span>
                            </div>
                        </div>
                        <a class="ga-link">Add email addresses</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="ga-form-section">
            <div class="ga-form-row">
                <div class="ga-label">Rule name</div>
                <div class="ga-input-group">
                    <input type="text" class="ga-input" value="Pause campaigns">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="ga-footer">
        <button class="ga-btn-primary">Save rule</button>
        <button class="ga-btn-secondary">Preview</button>
        <button class="ga-btn-secondary" onclick="window.location.href='campaigns.php'">Cancel</button>
    </div>
</div>

<script>
    // Add any necessary JavaScript here
</script>
