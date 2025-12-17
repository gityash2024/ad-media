
    <!-- Side Menu -->

    <header class="top-0 w-100 p-0 position-fixed">
        <div class="container-fluid header-top">
            <nav class="navbar navbar-custom py-3 px-md-1 d-flex justify-content-between align-items-center">
                <!-- Left: Logo & Search -->
                <div class="d-flex align-items-center gap-2 gap-xl-3">
                    <button class="menu-btn btn btn-link text-dark w-100 text-center p-2 mb-2 no-bg-btn" id="menu-btn" style="width:77px !important;">
                        <svg enable-background="new 0 0 464.205 464.205" class="iconSize-20 fill-first" viewBox="0 0 464.205 464.205" xmlns="http://www.w3.org/2000/svg"><g><g><path d="m435.192 406.18h-406.179c-16.024 0-29.013-12.99-29.013-29.013s12.989-29.013 29.013-29.013h406.18c16.023 0 29.013 12.99 29.013 29.013-.001 16.023-12.99 29.013-29.014 29.013z"/><path d="m435.192 261.115h-406.179c-16.024 0-29.013-12.989-29.013-29.012s12.989-29.013 29.013-29.013h406.18c16.023 0 29.013 12.989 29.013 29.013s-12.99 29.012-29.014 29.012z"/><path d="m435.192 116.051h-406.179c-16.024 0-29.013-12.989-29.013-29.013s12.989-29.013 29.013-29.013h406.18c16.023 0 29.013 12.989 29.013 29.013s-12.99 29.013-29.014 29.013z"/></g></g></svg>
                    </button>
                    <a href="index.php"><img src="assets/img/admedia_logo.png" alt="Logo" height="32" class="nav-logo" /></a>
                </div>
                <!-- Header Search Bar -->
                <div class="input-group search-bar w-auto pt-3 pt-md-0">
                    <span class="input-group-text bg-transparent border-first border-end-0 pe-0 ps-1 ps-lg-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-25 fill-first" viewBox="0 0 24 24">
                            <title>magnify</title>
                            <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
                        </svg>
                    </span>
                    <input type="text" class="form-control text-sm fw-500 bg-transparent border-first border-start-0" placeholder="Search for a page or campaign" />
                </div>
                <!-- Right: Icons & Profile -->
                <div class="d-flex align-items-center gap-md-3 gap-2">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <!-- Theme Toggle -->
                        <div class="nav-theme">
                            <button class="d-flex flex-column icon-btn no-bg-btn" title="Switch Theme" id="theme-toggle-btn" aria-label="Switch Theme">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-20 fill-first" viewBox="0 0 24 24">
                                        <path d="M12 7c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zM2 13h2c.55 0 1-.45 1-1s-.45-1-1-1H2c-.55 0-1 .45-1 1s.45 1 1 1zm18 0h2c.55 0 1-.45 1-1s-.45-1-1-1h-2c-.55 0-1 .45-1 1s.45 1 1 1zM11 2v2c0 .55.45 1 1 1s1-.45 1-1V2c0-.55-.45-1-1-1s-1 .45-1 1zm0 18v2c0 .55.45 1 1 1s1-.45 1-1v-2c0-.55-.45-1-1-1s-1 .45-1 1zM5.99 4.58c-.39-.39-1.03-.39-1.41 0-.39.39-.39 1.03 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0s.39-1.03 0-1.41L5.99 4.58zm12.37 12.37c-.39-.39-1.03-.39-1.41 0-.39.39-.39 1.03 0 1.41l1.06 1.06c.39.39 1.03.39 1.41 0 .39-.39.39-1.03 0-1.41l-1.06-1.06zm1.06-10.96c.39-.39.39-1.03 0-1.41-.39-.39-1.03-.39-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06zM7.05 18.36c.39-.39.39-1.03 0-1.41-.39-.39-1.03-.39-1.41 0l-1.06 1.06c-.39.39-.39 1.03 0 1.41s1.03.39 1.41 0l1.06-1.06z"/>
                                    </svg>
                                </span>
                                <span class="d-none d-md-block text-xs color-first">Theme</span>
                            </button>
                        </div>
                        <!-- Currency Nav -->
                        <div class="nav-currency">
                            <div class="dropdown">
                                <button class="d-flex flex-column icon-btn" title="Currency" id="currencyDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-20 fill-first" viewBox="0 0 24 24">
                                            <title>currency-usd</title>
                                            <path d="M7,15H9C9,16.08 10.37,17 12,17C13.63,17 15,16.08 15,15C15,13.9 13.96,13.5 11.76,12.97C9.64,12.44 7,11.78 7,9C7,7.21 8.47,5.69 10.5,5.18V3H13.5V5.18C15.53,5.69 17,7.21 17,9H15C15,7.92 13.63,7 12,7C10.37,7 9,7.92 9,9C9,10.1 10.04,10.5 12.24,11.03C14.36,11.56 17,12.22 17,15C17,16.79 15.53,18.31 13.5,18.82V21H10.5V18.82C8.47,18.31 7,16.79 7,15Z"/>
                                        </svg>
                                    </span>
                                    <span class="d-none d-md-block text-xs color-first">Currency</span>
                                </button>
                                <!-- Dropdown menu -->
                                <ul class="dropdown-menu dropdown-menu-end shadow bg-color-white" aria-labelledby="currencyDropdown">
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('AED','3.6725','د.إ')">AED - د.إ</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('CAD','1.3939','C$')">CAD - C$</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('CHF','0.800518','SFr')">CHF - SFr</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('EUR','0.858613','€')">EUR - €</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('GBP','0.745262','£')">GBP - £</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('INR','88.7377','₹')">INR - ₹</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('JPY','152.43','¥')">JPY - ¥</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('NZD','1.72276','NZ$')">NZD - NZ$</a></li>
                                    <li><a href="javascript:void(0)" class="dropdown-item color-first text-sm" onclick="setCurrency('USD','1','$')">USD - $</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- Transaction Nav -->
                        <div class="nav-transaction">
                            <div class="dropdown">
                                <button class="d-flex flex-column icon-btn" title="Transaction" id="transactionDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-20 fill-first" viewBox="0 0 24 24">
                                            <title>wallet-outline</title>
                                            <path d="M5,3C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V16.72C21.59,16.37 22,15.74 22,15V9C22,8.26 21.59,7.63 21,7.28V5A2,2 0 0,0 19,3H5M5,5H19V7H13A2,2 0 0,0 11,9V15A2,2 0 0,0 13,17H19V19H5V5M13,9H20V15H13V9M16,10.5A1.5,1.5 0 0,0 14.5,12A1.5,1.5 0 0,0 16,13.5A1.5,1.5 0 0,0 17.5,12A1.5,1.5 0 0,0 16,10.5Z"/>
                                        </svg>
                                    </span>
                                    <span class="d-none d-md-block text-xs color-first">1,27,359.00</span>
                                </button>
                                <!-- Dropdown menu -->
                                <ul class="dropdown-menu dropdown-menu-end shadow bg-color-white" aria-labelledby="transactionDropdown">
                                    <li class="dropdown-item"><a href="javascript:void(0)" class="text-sm text-uppercase color-first">Transaction History</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- Notifications -->
                        <div class="nav-notification position-relative">
                            <div class="dropdown">
                                <button class="d-flex flex-column icon-btn" title="Notifications"
                                    id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-20 fill-first" viewBox="0 0 24 24">
                                            <title>bell-outline</title>
                                            <path d="M10 21H14C14 22.1 13.1 23 12 23S10 22.1 10 21M21 19V20H3V19L5 17V11C5 7.9 7 5.2 10 4.3V4C10 2.9 10.9 2 12 2S14 2.9 14 4V4.3C17 5.2 19 7.9 19 11V17L21 19M17 11C17 8.2 14.8 6 12 6S7 8.2 7 11V18H17V11Z"/>
                                        </svg>
                                    </span>
                                    <span class="d-none d-md-block text-xs color-first">Notifications</span>
                                </button>
                                <!-- Dropdown menu -->
                                <div class="dropdown-menu dropdown-menu-end shadow p-0 bg-color-white" aria-labelledby="notificationDropdown">
                                    <div class="dropdown-header p-3 border-bottom">
                                        <h4 class="text-lg color-first">Notifications</h4>
                                    </div>
                                    <div class="dropdown-body px-3">
                                        <ul class="ps-0 mb-0">
                                            <li class="d-flex align-items-start gap-3 py-3 border-bottom drop-down-item">
                                                <span class="iconSize-30">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="iconSize-25 fill-first" viewBox="0 0 16 16">
                                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                                        <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                                                    </svg>
                                                </span>
                                                <div class="d-flex gap-2 flex-column align-items-start">
                                                    <div class="text-md fw-600 color-first">Improve your ads by auto-applying recommendations</div>
                                                    <p class="color-first text-sm">Automate best practices without changing your budget. Enable them today and adjust anytime.</p>
                                                    <button class="button-style btn-first btn-w-100 button-sm">Confirm</button>
                                                </div>
                                                <div class="notification-remove">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="fill-first iconSize-15" viewBox="0 0 16 16">
                                                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                    </svg>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-start gap-3 py-3 border-bottom drop-down-item">
                                                <span class="iconSize-30">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-lightbulb iconSize-25 fill-first" viewBox="0 0 16 16">
                                                        <path d="M2 6a6 6 0 1 1 10.174 4.31c-.203.196-.359.4-.453.619l-.762 1.769A.5.5 0 0 1 10.5 13a.5.5 0 0 1 0 1 .5.5 0 0 1 0 1l-.224.447a1 1 0 0 1-.894.553H6.618a1 1 0 0 1-.894-.553L5.5 15a.5.5 0 0 1 0-1 .5.5 0 0 1 0-1 .5.5 0 0 1-.46-.302l-.761-1.77a2 2 0 0 0-.453-.618A5.98 5.98 0 0 1 2 6m6-5a5 5 0 0 0-3.479 8.592c.263.254.514.564.676.941L5.83 12h4.342l.632-1.467c.162-.377.413-.687.676-.941A5 5 0 0 0 8 1"/>
                                                    </svg>
                                                </span>
                                                <div class="d-flex gap-2 flex-column align-items-start">
                                                    <div class="text-md fw-600 color-first">Add sitelinks to your account</div>
                                                    <p class="color-first text-sm">Your ads aren't as prominent as they could be if you used sitelinks, which can improve your CTR.</p>
                                                    <button class="button-style btn-first btn-w-100 button-sm">Apply</button>
                                                </div>
                                                <div class="notification-remove">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="fill-first iconSize-15" viewBox="0 0 16 16">
                                                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                    </svg>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-start gap-3 py-3 drop-down-item">
                                                <span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-lightbulb iconSize-25 fill-first" viewBox="0 0 16 16">
                                                        <path d="M2 6a6 6 0 1 1 10.174 4.31c-.203.196-.359.4-.453.619l-.762 1.769A.5.5 0 0 1 10.5 13a.5.5 0 0 1 0 1 .5.5 0 0 1 0 1l-.224.447a1 1 0 0 1-.894.553H6.618a1 1 0 0 1-.894-.553L5.5 15a.5.5 0 0 1 0-1 .5.5 0 0 1 0-1 .5.5 0 0 1-.46-.302l-.761-1.77a2 2 0 0 0-.453-.618A5.98 5.98 0 0 1 2 6m6-5a5 5 0 0 0-3.479 8.592c.263.254.514.564.676.941L5.83 12h4.342l.632-1.467c.162-.377.413-.687.676-.941A5 5 0 0 0 8 1"/>
                                                    </svg>
                                                </span>
                                                <div class="d-flex gap-2 flex-column align-items-start">
                                                    <div class="text-md fw-600 color-first">Update payment contacts</div>
                                                    <p class="color-first text-sm">At least one payment contact isn't receiving invoices. Please update contacts on the Payments Settings page.</p>
                                                    <button class="button-style btn-first btn-w-100 button-sm">Fix it</button>
                                                </div>
                                                <div class="notification-remove">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="fill-first iconSize-15" viewBox="0 0 16 16">
                                                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                    </svg>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <span class="notification-dot bg-color-red">
                                <svg class="iconSize-20" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.5 16.2H13.5V19H10.5V16.2ZM10.5 5H13.5V13.4H10.5V5Z" fill="white" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <!-- Profile Dropdown -->
                    <div class="nav-profile d-none d-md-flex align-items-center gap-md-3 gap-2">
                        <div class="dropdown">
                            <button class="btn no-toggle-after py-0 border-0 bg-transparent dropdown-toggle"
                                type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-circle text-md">J</span>
                            </button>
                            <!-- Dropdown menu -->
                            <ul class="dropdown-menu dropdown-menu-end bg-color-white shadow p-3" aria-labelledby="profileDropdown">
                                <li class="text-center mb-3">
                                    <div class="profile-circle profile-large mx-auto mb-2 text-xl">J</div>
                                    <strong class="text-md">John Doe</strong><br />
                                    <small class="color-black text-sm">johndoe@admedia.com</small>
                                </li>
                                <li><a class="dropdown-item text-center color-third text-md fw-500" href="#">Manage your Google account</a></li>
                                <hr class="my-2" />
                                <li>
                                    <div class="px-3 py-2 bg-color-light-gray rounded mb-2">
                                        <div class="fw-500 color-first text-md">Leisure</div>
                                        <small class="color-black text-sm">710-812-4646</small>
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 text-md color-first" href="#">
                                        <svg viewBox="0 0 426.66667 426.66667" class="iconSize-10 fill-first" xmlns="http://www.w3.org/2000/svg">
                                            <path d="m405.332031 192h-170.664062v-170.667969c0-11.773437-9.558594-21.332031-21.335938-21.332031-11.773437 0-21.332031 9.558594-21.332031 21.332031v170.667969h-170.667969c-11.773437 0-21.332031 9.558594-21.332031 21.332031 0 11.777344 9.558594 21.335938 21.332031 21.335938h170.667969v170.664062c0 11.777344 9.558594 21.335938 21.332031 21.335938 11.777344 0 21.335938-9.558594 21.335938-21.335938v-170.664062h170.664062c11.777344 0 21.335938-9.558594 21.335938-21.335938 0-11.773437-9.558594-21.332031-21.335938-21.332031zm0 0"></path>
                                        </svg>
                                        Create new Google Ads account
                                    </a>
                                </li>
                                <li class="d-flex justify-content-between gap-1 mt-3">
                                    <button class="button-style btn-outline-third button-sm w-50 me-2">Switch account</button>
                                    <button class="button-style btn-outline-first button-sm w-50">Sign out</button>
                                </li>
                                <li class="text-center mt-3">
                                    <small>
                                        <a href="privacy.php" class="text-sm color-first">Privacy Policy</a>
                                        ·
                                        <a href="terms.php" class="text-sm color-first">Terms of Service</a>
                                    </small>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- Main Layout Container -->
    <div class="main-layout-container">
        <!-- Sidebar -->
        <div class="side-menu-wrapper">
            <div class="position-fixed side-fixed-menu d-md-flex d-none flex-column justify-content-start align-items-center">
                <div class="d-flex flex-column align-items-center w-100">
                    <div class="side-create text-center mb-3">
                        <button class="side-create-btn shadow-sm border-0" type="button">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="fill-first">
                                <path d="M11 5h2v14h-2zM5 11h14v2H5z" />
                            </svg>
                        </button>
                        <span class="d-block text-center text-sm fw-normal menu-label">Create</span>
                    </div>
                    <div class="side-fixed-menu-list flex-column">
                        <a href="#campaign-menu" class="nav-link nav-link-tab text-center p-2 mb-2 radius-0 position-relative" id="campaign-menu-btn" data-target="#campaign-menu">
                            <div class="svg nav-icon-pill position-relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-30 fill-first" viewBox="0 0 24 24"><path fill="currentColor" d="M17.923 12.5v-1h3.23v1zm1.085 6.462l-2.585-1.939l.623-.792l2.585 1.938zm-2.039-11.27l-.623-.792l2.585-1.939l.623.793zM5.5 17.962v-3.808H4.462q-.671 0-1.144-.472t-.472-1.143v-1.077q0-.671.472-1.144t1.143-.472h3.731L12.154 7.5v9l-3.962-2.346H6.5v3.808zm5.654-3.243V9.281l-2.681 1.565H4.461q-.23 0-.423.193t-.192.423v1.077q0 .23.192.423t.423.192h4.012zm2.769.17V9.112q.502.465.809 1.222T15.038 12t-.306 1.666t-.809 1.222M7.5 12"/></svg>
                                <span class="menu-badge bg-color-red"></span>
                            </div>
                            <span class="d-block text-center text-sm fw-normal menu-label">Campaigns</span>
                        </a>
                        <a href="#goals-menu" class="nav-link nav-link-tab text-center p-2 mb-2 radius-0 position-relative" id="goals-menu-btn" data-target="#goals-menu">
                            <div class="svg nav-icon-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-24 fill-first" viewBox="0 0 21 21"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.5h6a1 1 0 0 1 1 1v5a4 4 0 1 1-8 0v-5a1 1 0 0 1 1-1m3 10v3m-3 0h6a1 1 0 0 1 0 2h-6a1 1 0 0 1 0-2m7-11h2a1 1 0 0 1 1 1v1a2 2 0 0 1-2 2h-1zm-8 0h-2a1 1 0 0 0-1 1v1a2 2 0 0 0 2 2h1z" stroke-width="1"/></svg>
                            </div>
                            <span class="d-block text-center text-sm fw-normal menu-label">Goals</span>
                        </a>
                        <a href="#tools-menu" class="nav-link nav-link-tab text-center p-2 mb-2 radius-0 position-relative" id="tools-menu-btn" data-target="#tools-menu">
                            <div class="svg nav-icon-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-24 fill-first" viewBox="0 0 20 20"><path fill="currentColor" d="M3.135 6.89c.933-.725 1.707-.225 2.74.971c.116.135.272-.023.361-.1S7.687 6.456 7.754 6.4c.066-.059.146-.169.041-.292a36 36 0 0 1-.743-.951c-1.808-2.365 4.946-3.969 3.909-3.994c-.528-.014-2.646-.039-2.963-.004c-1.283.135-2.894 1.334-3.705 1.893c-1.061.726-1.457 1.152-1.522 1.211c-.3.262-.048.867-.592 1.344c-.575.503-.934.122-1.267.414c-.165.146-.627.492-.759.607c-.133.117-.157.314-.021.471c0 0 1.264 1.396 1.37 1.52c.105.122.391.228.567.071c.177-.156.632-.553.708-.623c.078-.066-.05-.861.358-1.177m5.708.517c-.12-.139-.269-.143-.397-.029L7.012 8.63a.29.29 0 0 0-.027.4l8.294 9.439c.194.223.53.246.751.053l.97-.813a.54.54 0 0 0 .052-.758zM19.902 3.39c-.074-.494-.33-.391-.463-.182c-.133.211-.721 1.102-.963 1.506c-.24.4-.832 1.191-1.934.41c-1.148-.811-.749-1.377-.549-1.758c.201-.383.818-1.457.907-1.59c.089-.135-.015-.527-.371-.363c-.357.164-2.523 1.025-2.823 2.26c-.307 1.256.257 2.379-.85 3.494l-1.343 1.4l1.349 1.566l1.654-1.57c.394-.396 1.236-.781 1.998-.607c1.633.369 2.524-.244 3.061-1.258c.482-.906.402-2.814.327-3.308M2.739 17.053a.54.54 0 0 0 0 .758l.951.93c.208.209.538.121.746-.088l4.907-4.824l-1.503-1.714z"/></svg>
                            </div>
                            <span class="d-block text-center text-sm fw-normal menu-label">Tools</span>
                        </a>
                        <a href="#billing-menu" class="nav-link nav-link-tab text-center p-2 mb-2 radius-0 position-relative" id="billing-menu-btn" data-target="#billing-menu">
                            <div class="svg nav-icon-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconSize-24 fill-first">
                                    <title>credit-card-outline</title>
                                    <path d="M20,4H4A2,2 0 0,0 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6A2,2 0 0,0 20,4M20,18H4V10H20V18M20,8H4V6H20V8Z"/>
                                </svg>
                            </div>
                            <span class="d-block text-center text-sm fw-normal menu-label">Billing</span>
                        </a>
                        <a href="#admin-menu" class="nav-link nav-link-tab text-center p-2 radius-0 position-relative" id="admin-menu-btn" data-target="#admin-menu">
                            <div class="svg nav-icon-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" class="iconSize-24" viewBox="0 0 16 16"><g fill="none" stroke="currentColor" stroke-width="1"><path d="m13.258 8.354l.904.805a.91.91 0 0 1 .196 1.169l-1.09 1.862a.94.94 0 0 1-.35.341a1 1 0 0 1-.478.125a1 1 0 0 1-.306-.046l-1.157-.382q-.304.195-.632.349l-.243 1.173a.93.93 0 0 1-.339.544a.97.97 0 0 1-.618.206H6.888a.97.97 0 0 1-.618-.206a.93.93 0 0 1-.338-.544l-.244-1.173a6 6 0 0 1-.627-.35L3.9 12.61a1 1 0 0 1-.306.046a1 1 0 0 1-.477-.125a.94.94 0 0 1-.35-.34l-1.129-1.863a.91.91 0 0 1 .196-1.187L2.737 8v-.354l-.904-.805a.91.91 0 0 1-.196-1.169L2.766 3.81a.94.94 0 0 1 .35-.341a1 1 0 0 1 .477-.125a1 1 0 0 1 .306.028l1.138.4q.305-.195.632-.349l.244-1.173a.93.93 0 0 1 .338-.544a.97.97 0 0 1 .618-.206h2.238a.97.97 0 0 1 .618.206c.175.137.295.33.338.544l.244 1.173q.325.155.627.35l1.162-.382a.98.98 0 0 1 .784.078c.145.082.265.2.35.34l1.128 1.863a.91.91 0 0 1-.182 1.187l-.918.782z"/><path d="M10.5 8a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0Z"/></g></svg>
                            </div>
                            <span class="d-block text-center text-sm fw-normal menu-label">Admin</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Panels wrapper Group - Hover View (Absolute Overlay) -->
        <div class="position-fixed slide-menu-panel-wrapper hover-menu-panel">
            <div class="slide-menu-panel scroll-area p-2 rounded-4 shadow" id="campaign-menu">
                <div class="overview-section">
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 active"
                            type="button" id="reportsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Insights and reports</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z" />
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="reportsDropdown">
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="index.php" data-page="index">Insights</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="auction-insights.php" data-page="auction-insights">Auction Insights</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="search-terms.php" data-page="search-terms">Search terms</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">When and where ads showed</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">Channel performance</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">Landing Page</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="report-editor.php" data-page="report-editor">Report editor</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="dashboards.php" data-page="dashboards">Dashboards</a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50"
                            type="button" id="campaignsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Campaigns</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="campaignsDropdown">
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="campaigns.php" data-page="campaigns">Campaigns</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="ad-groups.php" data-page="ad-groups">Ad groups</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="ads.php" data-page="ads">Ads</a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50"
                            type="button" id="audiencesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Audiences, keywords and content</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="audiencesDropdown">
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="keywords.php" data-page="keywords">Keywords</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="audiences.php" data-page="audiences">Audiences</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="locations.php" data-page="locations">Locations</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Click Menu Panel - Only shows on button click -->
        <div class="position-fixed click-menu-panel-wrapper">
            <div class="click-menu-panel scroll-area p-2" id="click-campaign-menu">
                <div class="overview-section">
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 active"
                            type="button" id="clickReportsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Insights and reports</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="clickReportsDropdown">
                        <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="index.php" data-page="index">Insights</a>
                            </li>
                        <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="auction-insights.php" data-page="auction-insights">Auction Insights</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="search-terms.php" data-page="search-terms">Search terms</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">When and where ads showed</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">Channel performance</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="when-and-where-ads-showed.php" data-page="when-and-where-ads-showed">Landing Page</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="report-editor.php" data-page="report-editor">Report editor</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="dashboards.php" data-page="dashboards">Dashboards</a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50"
                            type="button" id="clickCampaignsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Campaigns</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="clickCampaignsDropdown">
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="campaigns.php" data-page="campaigns">Campaigns</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="ad-groups.php" data-page="ad-groups">Ad groups</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="ads.php" data-page="ads">Ads</a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown w-100 mb-2">
                        <button class="overview-menu dropdown-toggle no-bg-btn no-toggle-after w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50"
                            type="button" id="clickAudiencesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-block text-start text-sm fw-500 mb-0">Audiences, keywords and content</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="dropdown-icon iconSize-20 fill-first" viewBox="0 0 24 24">
                                <title>chevron-down</title>
                                <path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-start border-0 shadow-none w-100 pt-1 pb-2 px-2 m-0" aria-labelledby="clickAudiencesDropdown">
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="keywords.php" data-page="keywords">Keywords</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="audiences.php" data-page="audiences">Audiences</a>
                            </li>
                            <li class="dropdown-item bg-transparent m-0 mb-2 p-0">
                                <a class="overview-menu text-start text-sm fw-500 color-dark w-100 d-flex justify-content-between align-items-center px-3 mb-0 radius-50 menu-link" href="locations.php" data-page="locations">Locations</a>
                            </li>
                        </ul>
                    </div>
        </div>
    </div>
</div>

<!-- Main Content Wrapper -->
<div class="main-content-wrapper">
