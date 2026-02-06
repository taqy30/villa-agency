@auth
    <li class="auth-separator-item">
        <span class="auth-separator-line">|</span>
    </li>
    <li class="auth-menu-item auth-user-dropdown-wrapper">
        <div class="auth-user-dropdown">
            <button class="auth-user-trigger" type="button" onclick="toggleUserDropdown()">
                <i class="fa fa-user"></i>
                <span>{{ Auth::user()->name }}</span>
                <i class="fa fa-chevron-down auth-dropdown-arrow"></i>
            </button>
            <div class="auth-user-dropdown-menu" id="userDropdownMenu">
                <div class="auth-dropdown-header">
                    <i class="fa fa-user-circle"></i>
                    <div class="auth-dropdown-user-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </div>
                </div>
                <div class="auth-dropdown-divider"></div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ url('/admin') }}" class="auth-dropdown-item">
                        <i class="fa fa-cog"></i>
                        <span>{{ __('Admin Panel') }}</span>
                    </a>
                @endif
                <button type="button" class="auth-dropdown-item auth-dropdown-logout" onclick="confirmLogout()">
                    <i class="fa fa-sign-out"></i>
                    <span>{{ __('Sign out') }}</span>
                </button>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </li>
@else
    <li class="auth-separator-item">
        <span class="auth-separator-line">|</span>
    </li>
    <li class="auth-menu-item">
        <a href="{{ route('login') }}" class="auth-login-link">
            {{ __('Login') }}
        </a>
    </li>
@endauth

<script>
function toggleUserDropdown() {
    const menu = document.getElementById('userDropdownMenu');
    const arrow = document.querySelector('.auth-dropdown-arrow');
    
    if (!menu || !arrow) return;
    
    if (menu.classList.contains('show')) {
        // Hide dropdown
        menu.classList.remove('show');
        arrow.classList.remove('rotate');
    } else {
        // Close other dropdowns if any
        document.querySelectorAll('.auth-user-dropdown-menu.show').forEach(item => {
            item.classList.remove('show');
        });
        document.querySelectorAll('.auth-dropdown-arrow.rotate').forEach(item => {
            item.classList.remove('rotate');
        });
        
        // Show dropdown
        menu.classList.add('show');
        arrow.classList.add('rotate');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.auth-user-dropdown');
    const menu = document.getElementById('userDropdownMenu');
    const arrow = document.querySelector('.auth-dropdown-arrow');
    
    if (dropdown && menu && arrow && !dropdown.contains(event.target) && menu.classList.contains('show')) {
        menu.classList.remove('show');
        arrow.classList.remove('rotate');
    }
});

// Prevent dropdown from closing when clicking inside it
document.addEventListener('click', function(event) {
    const menu = document.getElementById('userDropdownMenu');
    if (menu && menu.contains(event.target)) {
        event.stopPropagation();
    }
});
</script>

<style>
/* Match navbar structure - li items */
.auth-menu-item,
.auth-separator-item {
    padding-left: 10px;
    padding-right: 10px;
    height: 100px;
    line-height: 100px;
    position: relative;
    margin-top: 0;
}

/* Separator */
.auth-separator-item {
    padding-left: 5px;
    padding-right: 5px;
}

.auth-separator-line {
    color: #ccc;
    font-size: 16px;
    font-weight: 300;
    display: block;
    line-height: 40px;
    height: 40px;
    text-align: center;
    margin: 0;
    padding: 0;
}

/* User Dropdown Wrapper */
.auth-user-dropdown-wrapper {
    position: relative;
    height: 100px;
    line-height: 100px;
    overflow: visible;
    z-index: 1001;
}

.auth-user-dropdown {
    position: relative;
    height: 100%;
    overflow: visible;
    z-index: 1001;
}

/* User Trigger Button */
.auth-user-trigger {
    display: block;
    padding-left: 20px;
    padding-right: 20px;
    border: none;
    background: transparent;
    font-weight: 500;
    font-size: 15px;
    color: #1e1e1e;
    cursor: pointer;
    transition: all 0.4s ease 0s;
    height: 40px;
    line-height: 40px;
    white-space: nowrap;
    text-align: left;
}

.auth-user-trigger i,
.auth-user-trigger span {
    display: inline-block;
    vertical-align: middle;
    line-height: 40px;
}

.auth-user-trigger i.fa-user {
    font-size: 18px;
    color: #666;
}

.auth-user-trigger span {
    color: #1e1e1e;
}

.auth-dropdown-arrow {
    font-size: 12px;
    color: #666;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    margin-left: 4px;
    display: inline-block;
}

.auth-dropdown-arrow.rotate {
    transform: rotate(180deg);
    animation: arrowRotate 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes arrowRotate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(180deg);
    }
}

.auth-user-trigger:hover {
    color: #ff8c42;
    transform: translateY(-1px);
}

.auth-user-trigger:hover i,
.auth-user-trigger:hover span {
    color: #ff8c42;
}

.auth-user-trigger {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Dropdown Menu */
.auth-user-dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    margin-top: 10px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    min-width: 220px;
    opacity: 0;
    visibility: hidden;
    display: none;
    transform: translateY(-10px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000;
    overflow: hidden;
    max-height: none;
    transform-origin: top right;
    border: 1px solid rgba(255, 140, 66, 0.1);
}

.auth-user-dropdown-menu.show {
    opacity: 1;
    visibility: visible;
    display: block;
    transform: translateY(0) scale(1);
    animation: dropdownFadeIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes dropdownFadeIn {
    0% {
        opacity: 0;
        transform: translateY(-10px) scale(0.95);
    }
    50% {
        transform: translateY(-2px) scale(0.98);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Dropdown Header */
.auth-dropdown-header {
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s ease;
    animation: headerFadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes headerFadeIn {
    0% {
        opacity: 0;
        transform: translateY(-5px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.auth-dropdown-header i.fa-user-circle {
    font-size: 40px;
    color: #666;
}

.auth-dropdown-user-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.auth-dropdown-user-info strong {
    font-size: 14px;
    font-weight: 600;
    color: #1e1e1e;
    line-height: 1.2;
}

.auth-dropdown-user-info small {
    font-size: 12px;
    color: #666;
    line-height: 1.2;
}

/* Dropdown Divider */
.auth-dropdown-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, #e9ecef 50%, transparent 100%);
    margin: 8px 0;
    opacity: 0;
    animation: dividerFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) 0.2s forwards;
}

@keyframes dividerFadeIn {
    0% {
        opacity: 0;
        transform: scaleX(0);
    }
    100% {
        opacity: 1;
        transform: scaleX(1);
    }
}

.auth-user-dropdown-menu.show .auth-dropdown-item {
    animation: itemFadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.auth-user-dropdown-menu.show .auth-dropdown-header ~ .auth-dropdown-divider ~ .auth-dropdown-item:nth-of-type(1) {
    animation-delay: 0.1s;
}

.auth-user-dropdown-menu.show .auth-dropdown-header ~ .auth-dropdown-divider ~ .auth-dropdown-item:nth-of-type(2) {
    animation-delay: 0.15s;
}

@keyframes itemFadeIn {
    0% {
        opacity: 0;
        transform: translateX(-10px);
    }
    100% {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Dropdown Items */
.auth-dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: #1e1e1e;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    background: transparent;
    width: 100%;
    text-align: left;
    cursor: pointer;
    position: relative;
    transform: translateX(0);
}

.auth-dropdown-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 3px;
    background: #ff8c42;
    transform: scaleY(0);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    transform-origin: center;
}

.auth-dropdown-item i {
    font-size: 16px;
    color: #666;
    width: 20px;
    text-align: center;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.auth-dropdown-item:hover {
    background: #f8f9fa;
    color: #1e1e1e;
    text-decoration: none;
    transform: translateX(4px);
    padding-left: 20px;
}

.auth-dropdown-item:hover::before {
    transform: scaleY(1);
}

.auth-dropdown-item:hover i {
    color: #f55858;
    transform: scale(1.1);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.auth-dropdown-logout {
    color: #dc3545;
    font-weight: 500;
}

.auth-dropdown-logout:hover {
    background: linear-gradient(90deg, #fff5f5 0%, #ffe5e5 100%);
    color: #dc3545;
    box-shadow: inset 0 0 10px rgba(220, 53, 69, 0.1);
}

.auth-dropdown-logout:hover i {
    color: #dc3545;
    transform: scale(1.15) rotate(5deg);
}


/* Login Link - Match navbar link style */
.auth-login-link {
    display: block;
    padding-left: 20px;
    padding-right: 20px;
    font-weight: 500;
    font-size: 15px;
    height: 40px;
    line-height: 40px;
    text-transform: capitalize;
    color: #1e1e1e;
    text-decoration: none;
    transition: all 0.4s ease 0s;
    border: none;
    background: transparent;
    letter-spacing: .25px;
    white-space: nowrap;
}

.auth-login-link:hover {
    color: #ff8c42;
    text-decoration: none;
}

/* Register Link - Hidden for all sizes */
.auth-register-link {
    display: none !important;
    visibility: hidden !important;
    padding-left: 20px;
    padding-right: 20px;
    font-weight: 500;
    font-size: 15px;
    height: 40px;
    line-height: 40px;
    text-transform: capitalize;
    color: #fff !important;
    text-decoration: none;
    transition: all 0.4s ease 0s;
    border: none;
    background-color: #f55858;
    border-radius: 4px;
    letter-spacing: .25px;
    white-space: nowrap;
    text-align: center;
}

.auth-register-link:hover {
    background-color: #e04a4a;
    color: #fff !important;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(245, 88, 88, 0.3);
}

/* Logout Button in Dropdown */
#logout-form {
    display: none;
}

/* Background Header (Sticky) */
.background-header .main-nav .nav .auth-menu-item,
.background-header .main-nav .nav .auth-separator-item,
.header-area.header-sticky .main-nav .nav .auth-menu-item,
.header-area.header-sticky .main-nav .nav .auth-separator-item {
    height: 80px;
    line-height: 80px;
}

.background-header .main-nav .nav .auth-separator-line,
.header-area.header-sticky .main-nav .nav .auth-separator-line {
    height: 40px;
    line-height: 40px;
}

.background-header .main-nav .nav .auth-user-dropdown-wrapper,
.header-area.header-sticky .main-nav .nav .auth-user-dropdown-wrapper {
    height: 80px;
    line-height: 80px;
}

/* Hide Register Button - All Sizes */
.auth-register-link {
    display: none !important;
    visibility: hidden !important;
}

/* Responsive Design - Ensure dropdown is visible on mobile */
@media (max-width: 767px) {
    .header-area .main-nav {
        overflow: visible !important;
    }
    
    .header-area .main-nav .nav {
        overflow: visible !important;
    }
    
    .auth-user-dropdown-wrapper {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .auth-user-dropdown {
        overflow: visible !important;
        z-index: 1001 !important;
    }
}

/* Extra small devices (≤360px) */
@media (max-width: 360px) {
    .auth-menu-item,
    .auth-separator-item {
        width: 100%;
        background: #fff;
        padding-left: 0px !important;
        padding-right: 0px !important;
        height: 50px;
        line-height: 50px;
        border-top: 1px solid #ddd;
        background-color: #f1f0fe;
    }
    
    .auth-separator-item {
        display: none;
    }
    
    .auth-user-trigger,
    .auth-login-link {
        line-height: 50px;
        height: 50px;
        font-weight: 400;
        color: #1e1e1e;
        background-color: #fff;
        width: 100%;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-start;
    }
    
    .auth-user-dropdown-menu {
        position: static !important;
        margin-top: 0 !important;
        width: 100% !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border-top: 1px solid #ddd;
        opacity: 0 !important;
        visibility: hidden !important;
        display: none !important;
        transform: none !important;
        overflow: visible !important;
        max-height: none !important;
        min-width: 100% !important;
    }
    
    .auth-user-dropdown-menu.show {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        transform: none !important;
        animation: dropdownSlideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes dropdownSlideDown {
        0% {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
    }
    
    .auth-dropdown-header {
        padding: 12px 16px !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }
    
    .auth-dropdown-item {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        padding: 12px 16px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        min-height: 44px !important;
        overflow: visible !important;
    }
    
    .auth-dropdown-divider {
        display: block !important;
        visibility: visible !important;
        height: 1px !important;
        margin: 8px 0 !important;
    }
    
    .auth-user-dropdown-wrapper {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .auth-user-dropdown {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .header-area .main-nav .nav {
        overflow: visible !important;
    }
    
    .header-area .main-nav {
        overflow: visible !important;
    }
    
    .header-area.header-sticky .auth-user-trigger:hover,
    .header-area.header-sticky .auth-login-link:hover {
        color: #ff8c42 !important;
        opacity: 1;
    }
}

/* Small mobile devices (361px - 480px) */
@media (min-width: 361px) and (max-width: 480px) {
    .auth-menu-item,
    .auth-separator-item {
        width: 100%;
        background: #fff;
        padding-left: 0px !important;
        padding-right: 0px !important;
        height: 50px;
        line-height: 50px;
        border-top: 1px solid #ddd;
        background-color: #f1f0fe;
    }
    
    .auth-separator-item {
        display: none;
    }
    
    .auth-user-trigger,
    .auth-login-link {
        line-height: 50px;
        height: 50px;
        font-weight: 400;
        color: #1e1e1e;
        background-color: #fff;
        width: 100%;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-start;
    }
    
    .auth-user-dropdown-menu {
        position: static !important;
        margin-top: 0 !important;
        width: 100% !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border-top: 1px solid #ddd;
        opacity: 0 !important;
        visibility: hidden !important;
        display: none !important;
        transform: none !important;
        overflow: visible !important;
        max-height: none !important;
        min-width: 100% !important;
    }
    
    .auth-user-dropdown-menu.show {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        transform: none !important;
        animation: dropdownSlideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes dropdownSlideDown {
        0% {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
    }
    
    .auth-dropdown-header {
        padding: 12px 16px !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }
    
    .auth-dropdown-item {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        padding: 12px 16px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        min-height: 44px !important;
        overflow: visible !important;
    }
    
    .auth-dropdown-divider {
        display: block !important;
        visibility: visible !important;
        height: 1px !important;
        margin: 8px 0 !important;
    }
    
    .auth-user-dropdown-wrapper {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .auth-user-dropdown {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .header-area .main-nav .nav {
        overflow: visible !important;
    }
    
    .header-area .main-nav {
        overflow: visible !important;
    }
    
    .header-area.header-sticky .auth-user-trigger:hover,
    .header-area.header-sticky .auth-login-link:hover {
        color: #ff8c42 !important;
        opacity: 1;
    }
}

/* Extra small devices (portrait phones, 481px - 575.98px) */
@media (min-width: 481px) and (max-width: 575.98px) {
    .auth-menu-item,
    .auth-separator-item {
        width: 100%;
        background: #fff;
        padding-left: 0px !important;
        padding-right: 0px !important;
        height: 50px;
        line-height: 50px;
        border-top: 1px solid #ddd;
        background-color: #f1f0fe;
    }
    
    .auth-separator-item {
        display: none;
    }
    
    .auth-user-trigger,
    .auth-login-link {
        line-height: 50px;
        height: 50px;
        font-weight: 400;
        color: #1e1e1e;
        background-color: #fff;
        width: 100%;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-start;
    }
    
    .auth-user-dropdown-menu {
        position: static !important;
        margin-top: 0 !important;
        width: 100% !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border-top: 1px solid #ddd;
        opacity: 0 !important;
        visibility: hidden !important;
        display: none !important;
        transform: none !important;
        overflow: visible !important;
        max-height: none !important;
        min-width: 100% !important;
    }
    
    .auth-user-dropdown-menu.show {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        transform: none !important;
        animation: dropdownSlideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes dropdownSlideDown {
        0% {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
    }
    
    .auth-dropdown-header {
        padding: 12px 16px !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }
    
    .auth-dropdown-item {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        padding: 12px 16px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        min-height: 44px !important;
        overflow: visible !important;
    }
    
    .auth-dropdown-divider {
        display: block !important;
        visibility: visible !important;
        height: 1px !important;
        margin: 8px 0 !important;
    }
    
    .auth-user-dropdown-wrapper {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .auth-user-dropdown {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .header-area .main-nav .nav {
        overflow: visible !important;
    }
    
    .header-area .main-nav {
        overflow: visible !important;
    }
    
    .header-area.header-sticky .auth-user-trigger:hover,
    .header-area.header-sticky .auth-login-link:hover {
        color: #ff8c42 !important;
        opacity: 1;
    }
}

/* Small devices (landscape phones, 576px - 767.98px) */
@media (min-width: 576px) and (max-width: 767.98px) {
    .auth-menu-item,
    .auth-separator-item {
        width: 100%;
        background: #fff;
        padding-left: 0px !important;
        padding-right: 0px !important;
        height: 50px;
        line-height: 50px;
        border-top: 1px solid #ddd;
        background-color: #f1f0fe;
    }
    
    .auth-separator-item {
        display: none;
    }
    
    .auth-user-trigger,
    .auth-login-link {
        line-height: 50px;
        height: 50px;
        font-weight: 400;
        color: #1e1e1e;
        background-color: #fff;
        width: 100%;
        padding-left: 20px;
        padding-right: 20px;
        justify-content: flex-start;
    }
    
    .auth-user-dropdown-menu {
        position: static !important;
        margin-top: 0 !important;
        width: 100% !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border-top: 1px solid #ddd;
        opacity: 0 !important;
        visibility: hidden !important;
        display: none !important;
        transform: none !important;
        overflow: visible !important;
        max-height: none !important;
        min-width: 100% !important;
    }
    
    .auth-user-dropdown-menu.show {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        transform: none !important;
        animation: dropdownSlideDown 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes dropdownSlideDown {
        0% {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
    }
    
    .auth-dropdown-header {
        padding: 12px 16px !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }
    
    .auth-dropdown-item {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        padding: 12px 16px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        min-height: 44px !important;
        overflow: visible !important;
    }
    
    .auth-dropdown-divider {
        display: block !important;
        visibility: visible !important;
        height: 1px !important;
        margin: 8px 0 !important;
    }
    
    .auth-user-dropdown-wrapper {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .auth-user-dropdown {
        overflow: visible !important;
        z-index: 1001 !important;
    }
    
    .header-area .main-nav .nav {
        overflow: visible !important;
    }
    
    .header-area .main-nav {
        overflow: visible !important;
    }
    
    .header-area.header-sticky .auth-user-trigger:hover,
    .header-area.header-sticky .auth-login-link:hover {
        color: #ff8c42 !important;
        opacity: 1;
    }
}

/* Medium devices (tablets, 768px - 991.98px) */
@media (min-width: 768px) and (max-width: 991.98px) {
    .auth-menu-item,
    .auth-separator-item {
        padding-left: 5px;
        padding-right: 5px;
    }
}

/* Large devices (desktops, 992px - 1199.98px) */
@media (min-width: 992px) and (max-width: 1199.98px) {
    .auth-menu-item,
    .auth-separator-item {
        padding-left: 5px;
        padding-right: 5px;
    }
}

/* Extra large devices (large desktops, 1200px - 1399.98px) */
@media (min-width: 1200px) and (max-width: 1399.98px) {
    .auth-menu-item,
    .auth-separator-item {
        padding-left: 5px;
        padding-right: 5px;
    }
}

/* Extra extra large devices (ultra wide, ≥1400px) */
@media (min-width: 1400px) {
    .auth-menu-item,
    .auth-separator-item {
        padding-left: 10px;
        padding-right: 10px;
    }
}
</style>

