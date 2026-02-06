<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">
    <title>{{ __('News') }} - {{ $siteSetting && $siteSetting->brand_text ? $siteSetting->brand_text : 'Villa Agency' }}</title>
    
    @php
      use App\Helpers\ImageHelper;
      $resolveStorageUrl = function ($path, ?string $fallback = null) {
        return ImageHelper::resolveStorageUrl($path, $fallback);
      };
    @endphp

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-villa-agency.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/language-switcher-responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar-animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ui-optimization.css') }}">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    
    <style>
      .news-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0,0,0,0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        opacity: 0;
        animation: fadeInUp 0.6s ease-out forwards;
      }
      
      .news-card:nth-child(1) { animation-delay: 0.1s; }
      .news-card:nth-child(2) { animation-delay: 0.2s; }
      .news-card:nth-child(3) { animation-delay: 0.3s; }
      .news-card:nth-child(4) { animation-delay: 0.4s; }
      .news-card:nth-child(5) { animation-delay: 0.5s; }
      .news-card:nth-child(6) { animation-delay: 0.6s; }
      
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      .news-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 12px 40px rgba(0,0,0,0.2);
      }
      
      .news-image-wrapper {
        position: relative;
        width: 100%;
        height: 320px;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      }
      
      .news-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      }
      
      .news-card:hover img {
        transform: scale(1.1);
      }
      
      .date-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%);
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        z-index: 2;
        box-shadow: 0 4px 15px rgba(243, 85, 37, 0.4);
        letter-spacing: 0.5px;
      }
      
      .red-banner {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: #fff;
        padding: 14px 25px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2);
      }
      
      .news-card-content {
        padding: 30px;
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #fff;
      }
      
      .news-title {
        font-size: 26px;
        font-weight: 700;
        color: #1e1e1e;
        margin: 20px 0 15px 0;
        line-height: 1.4;
      }
      
      .news-title a {
        color: #1e1e1e;
        text-decoration: none;
        transition: all 0.3s ease;
        display: block;
      }
      
      .news-title a:hover {
        color: #f35525;
        transform: translateX(5px);
      }
      
      .news-description {
        color: #555;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 25px;
        flex: 1;
      }
      
      .news-meta {
        display: flex;
        gap: 25px;
        margin-top: auto;
        font-size: 14px;
        color: #666;
        padding: 20px 0 15px 0;
        border-top: 2px solid #f0f0f0;
      }
      
      .news-meta span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
      }
      
      .news-meta span:hover {
        color: #f35525;
        transform: translateY(-2px);
      }
      
      .news-meta i {
        color: #f35525;
        font-size: 16px;
      }
      
      .read-more-btn {
        display: block;
        background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%);
        color: #fff;
        padding: 14px 30px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin: 20px auto 0 auto;
        box-shadow: 0 4px 15px rgba(243, 85, 37, 0.3);
        position: relative;
        overflow: hidden;
        text-align: center;
        width: fit-content;
      }
      
      .read-more-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
      }
      
      .read-more-btn:hover::before {
        width: 300px;
        height: 300px;
      }
      
      .read-more-btn:hover {
        transform: translateX(8px) translateY(-2px);
        box-shadow: 0 6px 20px rgba(243, 85, 37, 0.5);
        color: #fff;
      }
      
      .read-more-btn::after {
        content: ' →';
        transition: transform 0.3s ease;
        display: inline-block;
        position: relative;
        z-index: 1;
      }
      
      .read-more-btn:hover::after {
        transform: translateX(5px);
      }
      
      .search-results-info {
        padding: 18px 25px;
        background: linear-gradient(135deg, #fff5f2 0%, #fff 100%);
        border-radius: 12px;
        margin-bottom: 35px;
        color: #666;
        font-size: 15px;
        border-left: 4px solid #f35525;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      }
      
      .search-form-wrapper {
        position: relative;
      }
      
      .search-loading {
        position: absolute;
        right: 120px;
        top: 50%;
        transform: translateY(-50%);
        display: none;
        z-index: 10;
      }
      
      .search-loading.active {
        display: block;
      }
      
      .search-loading i {
        color: #f35525;
        font-size: 18px;
        animation: spin 1s linear infinite;
      }
      
      @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }
      
      .news-grid {
        min-height: 400px;
      }

      /* Matikan preloader overlay agar tidak menutupi halaman */
      #js-preloader {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
      }
    </style>
  </head>

<body>
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>

  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12">
          <ul class="info">
            @forelse($topbarItems as $item)
              @if(isset($item['type']) && $item['type'] === 'link' && isset($item['url']))
                <li>
                  @if(isset($item['icon_class']) && $item['icon_class'])
                    <i class="{{ $item['icon_class'] }}"></i>
                  @endif
                  <a href="{{ $item['url'] }}" style="text-decoration: none; color: inherit;">{{ $item['label'] ?? '' }}</a>
                </li>
              @else
                <li>
                  @if(isset($item['icon_class']) && $item['icon_class'])
                    <i class="{{ $item['icon_class'] }}"></i>
                  @endif
                  {{ $item['label'] ?? '' }}
                </li>
              @endif
            @empty
              <li><i class="fa fa-envelope"></i> info@company.com</li>
              <li><i class="fa fa-map"></i> Sunny Isles Beach, FL 33160</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>

  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <a href="{{ route('site.home') }}" class="logo">
              @if($siteSetting && $siteSetting->brand_type === 'logo' && $siteSetting->brand_logo_path)
                <img src="{{ $resolveStorageUrl($siteSetting->brand_logo_path) }}" alt="Logo" style="max-height: 50px; max-width: 200px;">
              @else
                <h1>{{ $siteSetting && $siteSetting->brand_text ? $siteSetting->brand_text : 'Villa' }}</h1>
              @endif
            </a>
            <ul class="nav">
              @forelse($navbarItems as $item)
                <li>
                  <a href="{{ $item['url'] ?? '#' }}" class="{{ request()->is('news*') && ($item['url'] ?? '') === route('site.news.index') ? 'active' : '' }}">
                    {{ $item['label'] ?? '' }}
                  </a>
                </li>
              @empty
                <li><a href="{{ route('site.home') }}">{{ __('Home') }}</a></li>
                <li><a href="{{ route('site.properties.index') }}">{{ __('Properties') }}</a></li>
                <li><a href="{{ route('site.news.index') }}" class="active">{{ __('News') }}</a></li>
                <li><a href="{{ route('site.contact') }}">{{ __('Contact Us') }}</a></li>
              @endforelse
              @include('components.language-switcher')
              @include('components.auth-buttons')
            </ul>
            <a class='menu-trigger'>
              <span>{{ __('Menu') }}</span>
            </a>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <div class="page-heading header-text" style="background-image: url('{{ asset('assets/images/page-heading-bg.jpg') }}'); background-size: cover; background-position: center;">
    <div style="position: relative; z-index: 1; background: rgba(0, 0, 0, 0.4); min-height: 100%;">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <span class="breadcrumb">
              <a href="{{ route('site.home') }}">{{ __('Home') }}</a> / {{ __('News') }}
            </span>
            <h3>{{ __('News') }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container">
      <!-- Search Form -->
      <div class="row mb-5">
        <div class="col-lg-10 offset-lg-1">
          <div class="search-form-wrapper">
            <form method="GET" action="{{ route('site.news.index') }}" id="searchForm" style="display: flex; align-items: center; background: #fff; border-radius: 50px; box-shadow: 0 6px 25px rgba(0,0,0,0.12); padding: 8px; overflow: hidden; transition: all 0.3s ease;">
              <div style="flex: 1; display: flex; align-items: center; padding: 0 25px;">
                <i class="fa fa-search" style="color: #f35525; margin-right: 15px; font-size: 18px;"></i>
                <input type="text" name="search" id="searchInput" class="form-control" placeholder="{{ __('Search news...') }}" value="{{ $search ?? '' }}" autocomplete="off" style="border: none; outline: none; flex: 1; padding: 15px 0; font-size: 16px; background: transparent; color: #333;">
                <div class="search-loading" id="searchLoading">
                  <i class="fa fa-spinner"></i>
                </div>
                @if(!empty($search))
                  <a href="{{ route('site.news.index') }}" id="clearSearch" style="color: #999; text-decoration: none; margin-left: 15px; padding: 8px 12px; border-radius: 50%; transition: all 0.3s ease;" title="{{ __('Clear search') }}" onmouseover="this.style.background='#f0f0f0'; this.style.color='#f35525'" onmouseout="this.style.background='transparent'; this.style.color='#999'">
                    <i class="fa fa-times"></i>
                  </a>
                @endif
              </div>
              <button type="submit" class="btn" style="background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%); color: #fff; padding: 15px 40px; border: none; font-weight: 600; border-radius: 50px; white-space: nowrap; box-shadow: 0 4px 15px rgba(243, 85, 37, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 20px rgba(243, 85, 37, 0.4)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 15px rgba(243, 85, 37, 0.3)'">
                <i class="fa fa-search" style="margin-right: 8px;"></i>{{ __('Search') }}
              </button>
            </form>
          </div>
        </div>
      </div>

      @if(!empty($search))
        <div class="row mb-4">
          <div class="col-lg-10 offset-lg-1">
            <div class="search-results-info">
              <i class="fa fa-info-circle" style="margin-right: 8px; color: #f35525;"></i>
              {{ __('Showing results for') }}: "<strong>{{ $search }}</strong>" ({{ $news->total() }} {{ __('results') }})
            </div>
          </div>
        </div>
      @endif

      <!-- News Grid -->
      <div class="row news-grid" id="newsGrid">
        @forelse($news as $item)
          @php
            $imageUrl = $resolveStorageUrl($item->featured_image, asset('assets/images/property-01.jpg'));
            $date = $item->published_at ? $item->published_at->translatedFormat('d M Y') : $item->created_at->translatedFormat('d M Y');
          @endphp
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="news-card">
              <div class="news-image-wrapper">
                <div class="date-badge">{{ $date }}</div>
                <a href="{{ route('site.news.show', $item->slug) }}">
                  <img src="{{ $imageUrl }}" alt="{{ $item->getLocalizedText('title', $item->title) }}">
                </a>
              </div>
              @if($item->description)
                <div class="red-banner">
                  {{ \Illuminate\Support\Str::limit($item->getLocalizedText('description', $item->description), 60) }}
                </div>
              @endif
              <div class="news-card-content">
                <h2 class="news-title">
                  <a href="{{ route('site.news.show', $item->slug) }}">
                    {{ $item->getLocalizedText('title', $item->title) }}
                  </a>
                </h2>
                @if($item->description)
                  <p class="news-description">
                    {{ \Illuminate\Support\Str::limit($item->getLocalizedText('description', $item->description), 100) }}
                  </p>
                @endif
                <div class="news-meta">
                  @if($item->author)
                    <span><i class="fa fa-user"></i> {{ $item->author }}</span>
                  @endif
                  <span><i class="fa fa-eye"></i> {{ $item->views ?? 0 }}</span>
                </div>
                <a href="{{ route('site.news.show', $item->slug) }}" class="read-more-btn">
                  {{ __('Read More') }}
                </a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-lg-12">
            <div class="text-center" style="padding: 80px 20px; background: linear-gradient(135deg, #fff5f2 0%, #fff 100%); border-radius: 16px; border: 2px dashed #f35525;">
              <i class="fa fa-search" style="font-size: 72px; color: #f35525; margin-bottom: 25px; opacity: 0.7;"></i>
              <h3 style="color: #333; margin-bottom: 15px; font-size: 28px; font-weight: 700;">{{ __('No news found') }}</h3>
              @if(!empty($search))
                <p style="color: #666; font-size: 16px; margin-bottom: 10px;">
                  {{ __('No results found for') }}: <strong style="color: #f35525;">"{{ $search }}"</strong>
                </p>
                <p style="color: #999; font-size: 14px; margin-bottom: 25px;">
                  {{ __('Try different keywords or') }} <a href="{{ route('site.news.index') }}" style="color: #f35525; text-decoration: none; font-weight: 600;">{{ __('view all news') }}</a>
                </p>
              @else
                <p style="color: #999; font-size: 16px;">{{ __('There are no news articles available at the moment.') }}</p>
              @endif
            </div>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      @if($news->hasPages())
        <div class="row mt-5">
          <div class="col-lg-12">
            <div class="pagination">
              {{ $news->links() }}
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>

  <footer class="footer-no-gap">
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
        Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a> Distribution: <a href="https://themewagon.com">ThemeWagon</a></p>
      </div>
    </div>
  </footer>

  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/counter.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>
  
  <!-- SweetAlert2 JS -->
  <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
  
  <script>
    (function() {
      let searchTimeout;
      const searchInput = document.getElementById('searchInput');
      const searchForm = document.getElementById('searchForm');
      const searchLoading = document.getElementById('searchLoading');
      
      // Real-time search with debounce - using form submit for reliability
      if (searchInput) {
        let lastSearchValue = searchInput.value.trim();
        
        searchInput.addEventListener('input', function(e) {
          const searchTerm = this.value.trim();
          
          // Clear previous timeout
          clearTimeout(searchTimeout);
          
          // If search is empty, reload to show all news immediately
          if (searchTerm.length === 0) {
            searchLoading.classList.remove('active');
            // Only reload if there was a previous search
            if (lastSearchValue.length > 0 || '{{ $search ?? "" }}'.length > 0) {
              window.location.href = '{{ route("site.news.index") }}';
            }
            lastSearchValue = '';
            return;
          }
          
          // Show loading indicator
          searchLoading.classList.add('active');
          
          // Debounce: wait 800ms after user stops typing
          searchTimeout = setTimeout(function() {
            const currentValue = searchInput.value.trim();
            if (currentValue === searchTerm && currentValue.length > 0) {
              lastSearchValue = currentValue;
              // Submit form for reliable search
              searchForm.submit();
            }
          }, 800);
        });
        
        // Handle Enter key - immediate submit
        searchInput.addEventListener('keydown', function(e) {
          if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimeout);
            const searchTerm = this.value.trim();
            if (searchTerm.length > 0) {
              lastSearchValue = searchTerm;
              searchForm.submit();
            } else {
              window.location.href = '{{ route("site.news.index") }}';
            }
          }
        });
      }
      
      // Handle form submit - show loading and validate
      if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
          const searchTerm = searchInput ? searchInput.value.trim() : '';
          if (searchTerm.length === 0) {
            e.preventDefault();
            window.location.href = '{{ route("site.news.index") }}';
            return false;
          }
          if (searchLoading) {
            searchLoading.classList.add('active');
          }
        });
      }
      
      // Handle search button click
      const searchButton = searchForm ? searchForm.querySelector('button[type="submit"]') : null;
      if (searchButton) {
        searchButton.addEventListener('click', function(e) {
          const searchTerm = searchInput ? searchInput.value.trim() : '';
          if (searchTerm.length === 0) {
            e.preventDefault();
            window.location.href = '{{ route("site.news.index") }}';
            return false;
          }
        });
      }
      
      // Handle clear search button
      const clearSearch = document.getElementById('clearSearch');
      if (clearSearch) {
        clearSearch.addEventListener('click', function(e) {
          e.preventDefault();
          if (searchInput) {
            searchInput.value = '';
          }
          window.location.href = '{{ route("site.news.index") }}';
        });
      }
    })();
  </script>

  <!-- SweetAlert2 Logout Confirmation -->
  <script>
    function confirmLogout() {
      Swal.fire({
        title: '{{ __('Yakin ingin logout?') }}',
        text: '{{ __('Anda akan keluar dari akun Anda') }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f35525',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __('Ya, Logout') }}',
        cancelButtonText: '{{ __('Batal') }}',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('logout-form').submit();
        }
      });
    }
  </script>
</body>
</html>
