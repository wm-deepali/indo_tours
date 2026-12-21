<!-- fixed-top-->

<div class="row d-none">
    <div class="col-10">

        @if(session('success'))
            <div class="alert alert-info alert-dismissible fade in">
                <a href="javascript:void(0);" class="close" data-dismiss="alert">&times;</a>
                <strong>Success!</strong> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade in">
                <a href="javascript:void(0);" class="close" data-dismiss="alert">&times;</a>
                <strong>Error!</strong> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>
</div>

<!-- fixed-top-->

<div id='cssmenu'>
    <ul class="pt-0">

        {{-- ───────────── DASHBOARD ───────────── --}}
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>


        {{-- ───────────── DESTINATIONS (listing + landing page together) ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.destinations.*',
    'admin.landing-pages.destination.*'
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-map-location-dot"></i> Destinations</a>
            <ul>
                <li class="{{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.destinations.index') }}">
                        <i class="fa-solid fa-list"></i> Manage Destinations
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.landing-pages.destination.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.landing-pages.destination.edit') }}">
                        <i class="fa-solid fa-window-restore"></i> Landing Page
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── ATTRACTIONS (categories + listing + landing page together) ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.attraction-categories.*',
    'admin.attractions.*',
    'admin.landing-pages.attraction.*'
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-landmark"></i> Attractions</a>
            <ul>
                <li class="{{ request()->routeIs('admin.attraction-categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.attraction-categories.index') }}">
                        <i class="fa-solid fa-shapes"></i> Attraction Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.attractions.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.attractions.index') }}">
                        <i class="fa-solid fa-list"></i> Manage Attractions
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.landing-pages.attraction.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.landing-pages.attraction.edit') }}">
                        <i class="fa-solid fa-window-restore"></i> Landing Page
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── ACTIVITIES (categories + listing + landing page together) ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.activity-categories.*',
    'admin.activities.*',
    'admin.landing-pages.activities.*'
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-person-hiking"></i> Activities</a>
            <ul>
                <li class="{{ request()->routeIs('admin.activity-categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activity-categories.index') }}">
                        <i class="fa-solid fa-list-check"></i> Activity Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activities.index') }}">
                        <i class="fa-solid fa-list"></i> Manage Activities
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.landing-pages.activities.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.landing-pages.activities.edit') }}">
                        <i class="fa-solid fa-window-restore"></i> Landing Page
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── TOURS ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.categories.*',
    'admin.subcategories.*',
    'admin.tourpackages.*',
    'admin.hotels.*',
    'admin.amenities.*'
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-route"></i> Tours</a>
            <ul>
                <li class="{{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.hotels.index') }}">
                        <i class="fa-solid fa-hotel"></i> Hotels
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.amenities.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.amenities.index') }}">
                        <i class="fa fa-star"></i> Amenities
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.categories.index') }}">
                        <i class="fa-solid fa-layer-group"></i> Tour Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.subcategories.index') }}">
                        <i class="fa-solid fa-sitemap"></i> Tour Sub Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.tourpackages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.tourpackages.index') }}">
                        <i class="fa-solid fa-suitcase-rolling"></i> Tour Packages
                    </a>
                </li>
            </ul>
        </li>


        {{-- ───────────── BLOG ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.blog-category.*',
    'admin.blog.*',
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-newspaper"></i> Blog</a>
            <ul>
                <li class="{{ request()->routeIs('admin.blog-category.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blog-category.index') }}">
                        <i class="fa-solid fa-folder-tree"></i> Blog Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blog.index') }}">
                        <i class="fa-solid fa-pen-nib"></i> Blogs
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── CONTENT MANAGEMENT ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.pages.*',
    'admin.contact-page.*',
    'admin.search-page-content.*',
    'admin.landing-pages.about.*',
    'admin.seo-links.*',
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-file-lines"></i> Content Management</a>
            <ul>
                <li class="{{ request()->routeIs('admin.landing-pages.home.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.landing-pages.home.edit') }}">
                        <i class="fa-solid fa-house"></i> Home Page
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.search-page-content.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.search-page-content.edit') }}">
                        <i class="fa-solid fa-magnifying-glass"></i> Search Page Content
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.landing-pages.about.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.landing-pages.about.edit') }}">
                        <i class="fa-solid fa-circle-info"></i> About Page
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.contact-page.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact-page.edit') }}">
                        <i class="fa-solid fa-address-card"></i> Contact Page
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pages.index') }}">
                        <i class="fa-solid fa-file-circle-plus"></i> Pages
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.seo-links.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.seo-links.index') }}">
                        <i class="fa-solid fa-link"></i> SEO Link Sections
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── ENQUIRIES & REVIEWS ───────────── --}}
        <li class="{{ request()->routeIs([
    'admin.package-enquiries.*',
    'admin.contact-submissions.*',
]) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-inbox"></i> Enquiries & Reviews</a>
            <ul>
                <li class="{{ request()->routeIs('admin.package-enquiries.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.package-enquiries.index') }}">
                        <i class="fa-solid fa-envelope-open-text"></i> Package Enquiries
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.contact-submissions.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact-submissions.index') }}">
                        <i class="fa-solid fa-message"></i> Contact Submissions
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reviews.index') }}">
                        <i class="fa-solid fa-star"></i> Reviews
                    </a>
                </li>
            </ul>
        </li>


        {{-- ───────────── SETTINGS ───────────── --}}
        <li class="{{ request()->routeIs(['admin.settings.*', 'admin.seo-setting.*']) ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-gear"></i> Settings</a>
            <ul>
                <li
                    class="{{ request()->routeIs('admin.settings.*') && request()->query('tab', 'general') === 'general' ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.index', ['tab' => 'general']) }}">
                        <i class="fa-solid fa-sliders"></i> General Setting
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.seo-setting.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.seo-setting.index') }}">
                        <i class="fa-solid fa-magnifying-glass-chart"></i> SEO Settings
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs('admin.settings.*') && request()->query('tab') === 'smtp' ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.index', ['tab' => 'smtp']) }}">
                        <i class="fa-solid fa-envelope-circle-check"></i> SMTP
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs('admin.settings.*') && request()->query('tab') === 'sms' ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.index', ['tab' => 'sms']) }}">
                        <i class="fa-solid fa-comment-sms"></i> SMS
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs('admin.settings.*') && request()->query('tab') === 'tracking' ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.index', ['tab' => 'tracking']) }}">
                        <i class="fa-brands fa-google"></i> Google Tracking &amp; Pixels
                    </a>
                </li>
            </ul>
        </li>

        {{-- ───────────── MY ACCOUNT ───────────── --}}
        <li class="{{ request()->routeIs('admin.profile-setting.*') ? 'active' : '' }}">
            <a href="#"><i class="fa-solid fa-user-gear"></i> My Account</a>
            <ul>
                <li class="{{ request()->routeIs('admin.profile-setting.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.profile-setting.index') }}">
                        <i class="fa-solid fa-user-pen"></i> Profile Settings
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/logout') }}">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</div>