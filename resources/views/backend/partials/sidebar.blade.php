<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{ route('backend.dashboard.index') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ $settings?->mini_logo ? asset($settings->mini_logo) : asset('assets/images/logo-sm.png') }}"
                    alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ $settings?->logo ? asset($settings->logo) : asset('assets/images/logo-dark.png') }}"
                    alt="" height="17">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{ route('backend.dashboard.index') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ $settings?->mini_logo ? asset($settings->mini_logo) : asset('assets/images/logo-sm.png') }}"
                    alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ $settings?->logo ? asset($settings->logo) : asset('assets/images/logo-light.png') }}"
                    alt="" height="17">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Dashboard</span></li>
                <li class="nav-item">
                    <a href="{{ route('backend.dashboard.index') }}"
                        class="nav-link {{ getPageStatus('backend.dashboard.index') }}" data-key="t-ecommerce">
                        <i class="ri-home-4-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('backend.system-user.*') ? 'active' : '' }}"
                        href="{{ route('backend.system-user.index') }}">
                        <i class="ri-user-line"></i> <span>List of Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('order-info.*') ? 'active' : '' }}"
                        href="{{ route('order-info.index') }}">
                        <i class="ri-folder-line"></i> <span>Order Information</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('vat.*') ? 'active' : '' }}"
                        href="{{ route('vat.index') }}">
                        <i class="ri-calculator-line"></i> <span>TAX</span>
                    </a>
                </li>
                {{--  <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('research-type.*') ? 'active' : '' }}"
                        href="{{ route('research-type.index') }}">
                        <i class="ri-calculator-line"></i> <span>Research Type Product</span>
                    </a>
                </li> --}}
                {{--
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('dose.*') ? 'active' : '' }}"
                        href="{{ route('dose.index') }}">
                        <i class="ri-flask-line"></i> <span>List of Products Doses</span>
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('contact-message.*') ? 'active' : '' }}"
                        href="{{ route('contact-message.index') }}">
                        <i class="ri-message-line"></i> <span>Contact Messages</span>
                    </a>
                </li>

                <!-- end Dashboard Menu -->

                {{-- Products Menu start --}}
                <li class="menu-title"><span data-key="t-menu">Product Section</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ getPageStatus(['category.*', 'product.*', 'dose.*', 'description.*'], 'collapsed active') }}"
                        href="#sidebarMultilevel" data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarMultilevel">
                        <i class="ri-shopping-bag-line"></i> <span data-key="t-multi-level">Products</span>
                    </a>
                    <div class="collapse menu-dropdown {{ getPageStatus(['category.*', 'product.*', 'dose.*', 'description.*'], 'show') }}"
                        id="sidebarMultilevel">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('category.index') }}"
                                    class="nav-link {{ getPageStatus('category.*') }}" data-key="t-level-1.1">
                                    Categories List </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('product.index') }}"
                                    class="nav-link {{ getPageStatus('product.*') }}" data-key="t-level-1.1"> Products
                                    List </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dose.index') }}" class="nav-link {{ getPageStatus('dose.*') }}"
                                    data-key="t-level-1.1"> Products Doses </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('description.index') }}"
                                    class="nav-link {{ getPageStatus('description.*') }}"
                                    data-key="t-level-1.1">Product Descriptions</a>
                            </li>
                        </ul>
                    </div>
                </li>
                {{-- Products Menu end --}}

                <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-pages">CMS Pages</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ getPageStatus(['backend.page.*', 'dynamic.*', 'backend.faq.*', 'prime-pep-synth.*', 'scientific.*', 'precision.*', 'researcher.*', 'browse.*', 'peptides.*', 'insights.*', 'get-touch.*', 'contact-us.*', 'about-us.*'], 'collapsed active') }}"
                        href="#sidebarPages" data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarPages">
                        <i class="ri-pages-line"></i> <span data-key="t-pages">CMS Pages</span>
                    </a>
                    <div class="collapse menu-dropdown {{ getPageStatus(['backend.page.*', 'dynamic.*', 'backend.faq.*', 'prime-pep-synth.*', 'scientific.*', 'precision.*', 'researcher.*', 'browse.*', 'peptides.*', 'insights.*', 'get-touch.*', 'contact-us.*', 'about-us.*'], 'show') }}"
                        id="sidebarPages">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('dynamic.index') }}"
                                    class="nav-link {{ getPageStatus('dynamic.*') }}" data-key="t-starter">
                                    Dynamic Pages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('backend.faq.index') }}"
                                    class="nav-link {{ getPageStatus('backend.faq.*') }}" data-key="t-starter">
                                    FAQ
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('prime-pep-synth.edit') }}"
                                    class="nav-link {{ getPageStatus('prime-pep-synth.*') }}" data-key="t-starter">
                                    Prime Pep Synth
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('precision.edit') }}"
                                    class="nav-link {{ getPageStatus('precision.*') }}" data-key="t-starter">
                                    Precision Peptides for Advanced Research
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('scientific.edit') }}"
                                    class="nav-link {{ getPageStatus('scientific.*') }}" data-key="t-starter">
                                    Scientific Reference & Publications
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('researcher.header.edit') }}"
                                    class="nav-link {{ getPageStatus('researcher.*') }}" data-key="t-starter">
                                    Researcher Profiles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('browse.edit') }}"
                                    class="nav-link {{ getPageStatus('browse.*') }}" data-key="t-starter">
                                    Browse Product
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('peptides.header.edit') }}"
                                    class="nav-link {{ getPageStatus('peptides.*') }}" data-key="t-starter">
                                    Research & Scientific Citations
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('insights.header.edit') }}"
                                    class="nav-link {{ getPageStatus('insights.*') }}" data-key="t-starter">
                                    Scientific Insights
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('get-touch.edit') }}"
                                    class="nav-link {{ getPageStatus('get-touch.*') }}" data-key="t-starter">
                                    Get in Touch
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('contact-us.header.edit') }}"
                                    class="nav-link {{ getPageStatus('contact-us.*') }}" data-key="t-starter">
                                    Contact Us page
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('about-us.edit') }}"
                                    class="nav-link {{ getPageStatus('about-us.*') }}" data-key="t-starter">
                                    About Us page
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link {{ getPageStatus('backend.settings.*') }}" href="#sidebarsettings"
                        data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarsettings">
                        <i class="ri-share-line"></i> <span data-key="t-multi-level">Settings</span>
                    </a>
                    <div class="collapse menu-dropdown {{ getPageStatus('backend.settings.*', 'show') }}"
                        id="sidebarsettings">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('backend.settings.profile.index') }}"
                                    class="nav-link {{ getPageStatus('backend.settings.profile.*') }}"
                                    data-key="t-level-1.1"> Profile Settings </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('backend.settings.system.index') }}"
                                    class="nav-link {{ getPageStatus('backend.settings.system.*') }}"
                                    data-key="t-level-1.1"> System Settings </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('backend.settings.mail.index') }}"
                                    class="nav-link {{ getPageStatus('backend.settings.mail.*') }}"
                                    data-key="t-level-1.1"> Mail Settings</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('backend.settings.payments.stripe.index') }}"
                                    class="nav-link {{ getPageStatus('backend.settings.payments.*') }}"
                                    data-key="t-level-1.1"> Payment Settings</a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
