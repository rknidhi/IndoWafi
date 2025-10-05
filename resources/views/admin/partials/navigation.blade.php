<div class="sidebar-wrapper" data-layout="stroke-svg">
    <div class="logo-wrapper">
        {{-- <a class="menu-link" href="{{ route('admin.dashboard') }}"> --}}
          <a class="menu-link" href="javascript:void(0)">
            <img class="img-fluid" src="{{ asset('admin/assets/images/logo/logo.png') }}" alt="site-logo">
        </a>
        <div class="back-btn"><i class="fa fa-angle-left"></i></div>
        {{-- <div class="toggle-sidebar">
            <i class="status_toggle middle sidebar-toggle" data-feather="grid"></i>
        </div> --}}
    </div>
    
    <div class="logo-icon-wrapper">
        <a class="menu-link" href="javascript:void(0)">
            <img class="img-fluid" src="{{ asset('admin/assets/images/logo/logo-icon.png') }}" alt="Logo Icon">
        </a>
    </div>
    
    <nav class="sidebar-main">
        <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
        <div id="sidebar-menu">
            <ul class="sidebar-links" id="simple-bar">
                <li class="back-btn">
                    <a class="menu-link" href="javascript:void(0)">
                        <img class="img-fluid" src="{{ asset('admin/assets/images/logo/logo-icon.png') }}" alt="Logo">
                    </a>
                    <div class="mobile-back text-end">
                        <span>Back</span>
                        <i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                    </div>
                </li>
                
                {{-- <li class="pin-title sidebar-main-title">
                    <div>
                        <h6>Testing</h6>
                    </div>
                </li> --}}
                
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"></i>
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <svg class="stroke-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                        </svg>
                        <svg class="fill-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#fill-home') }}"></use>
                        </svg>
                        <span>Product</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a class="menu-link" href="javascript:void(0)">Add</a>
                        </li>
                        <li>
                            <a class="menu-link" href="javascript:void(0)">List</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"></i>
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <svg class="stroke-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                        </svg>
                        <svg class="fill-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#fill-home') }}"></use>
                        </svg>
                        <span>Company</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a class="menu-link" href="javascript:void(0)">Add</a>
                        </li>
                        <li>
                            <a class="menu-link" href="javascript:void(0)">List</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"></i>
                    <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                        <svg class="stroke-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                        </svg>
                        <svg class="fill-icon">
                            <use href="{{ asset('admin/assets/svg/icon-sprite.svg#fill-home') }}"></use>
                        </svg>
                        <span>Miscellaneous</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a class="menu-link" href="javascript:void(0)">Add</a>
                        </li>
                        <li>
                            <a class="menu-link" href="javascript:void(0)">List</a>
                        </li>
                    </ul>
                </li>                                
                <!-- Add more menu items as needed -->
            </ul>
        </div>
        <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </nav>
</div>