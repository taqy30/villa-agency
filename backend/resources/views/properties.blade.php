<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">

    <title>Villa Agency - Property Listing by TemplateMo</title>
    
    @php
      use App\Helpers\ImageHelper;
      
      $resolveStorageUrl = function ($path, ?string $fallback = null) {
        return ImageHelper::resolveStorageUrl($path, $fallback);
      };
    @endphp

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-villa-agency.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/language-switcher-responsive.css">
    <link rel="stylesheet" href="assets/css/navbar-animations.css">
    <link rel="stylesheet" href="assets/css/ui-optimization.css">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}"/>
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    
    <!-- Responsive CSS -->
    <style>
      /* Very small devices (≤360px) */
      @media (max-width: 360px) {
        .sub-header .info li {
          font-size: 11px;
          padding: 5px 8px;
        }
        .header-area .logo h1,
        .header-area .logo img {
          max-height: 35px;
          max-width: 120px;
        }
        .page-heading h3 {
          font-size: 24px;
        }
        .page-heading .breadcrumb {
          font-size: 12px;
        }
        .properties-filter li a {
          font-size: 12px;
          padding: 8px 12px;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .properties .item {
          margin-bottom: 25px;
        }
        .pagination li a {
          padding: 6px 10px;
          font-size: 12px;
        }
        footer p {
          font-size: 12px;
          text-align: center;
        }
      }

      /* Small devices (361px-480px) */
      @media (min-width: 361px) and (max-width: 480px) {
        .sub-header .info li {
          font-size: 12px;
        }
        .header-area .logo h1,
        .header-area .logo img {
          max-height: 40px;
          max-width: 150px;
        }
        .page-heading h3 {
          font-size: 28px;
        }
        .properties-filter {
          flex-wrap: wrap;
          justify-content: center;
        }
        .properties-filter li {
          margin-bottom: 10px;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .properties .item h4 {
          font-size: 18px;
        }
        .pagination {
          justify-content: center;
        }
      }

      /* Extra small devices (481px-575.98px) */
      @media (min-width: 481px) and (max-width: 575.98px) {
        .page-heading h3 {
          font-size: 32px;
        }
        .properties-filter li a {
          font-size: 13px;
          padding: 10px 15px;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .properties .item {
          padding: 20px;
        }
        .pagination li {
          margin: 0 3px;
        }
      }

      /* Small devices (576px-767.98px) */
      @media (min-width: 576px) and (max-width: 767.98px) {
        .page-heading {
          padding: 80px 0;
        }
        .properties-filter {
          margin-bottom: 30px;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .properties .item ul li {
          font-size: 14px;
        }
        .pagination {
          margin-top: 40px;
        }
      }

      /* Medium devices (768px-991.98px) */
      @media (min-width: 768px) and (max-width: 991.98px) {
        .page-heading {
          padding: 100px 0;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 33.333333%;
          max-width: 33.333333%;
        }
        .properties .item {
          transition: transform 0.3s ease;
        }
        .properties .item:hover {
          transform: translateY(-5px);
        }
      }

      /* Large devices (992px-1199.98px) */
      @media (min-width: 992px) and (max-width: 1199.98px) {
        .container {
          max-width: 960px;
        }
        .properties-box .col-lg-4 {
          flex: 0 0 33.333333%;
          max-width: 33.333333%;
        }
      }

      /* Extra large devices (1200px-1399.98px) */
      @media (min-width: 1200px) and (max-width: 1399.98px) {
        .container {
          max-width: 1140px;
        }
      }

      /* Extra extra large devices (≥1400px) */
      @media (min-width: 1400px) {
        .container {
          max-width: 1320px;
        }
      }
    </style>
<!--

TemplateMo 591 villa agency

https://templatemo.com/tm-591-villa-agency

-->
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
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
  <!-- ***** Preloader End ***** -->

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

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{ route('site.home') }}" class="logo">
                        @if($siteSetting && $siteSetting->brand_type === 'logo' && $siteSetting->brand_logo_path)
                            <img src="{{ $resolveStorageUrl($siteSetting->brand_logo_path) }}" alt="Logo" style="max-height: 50px; max-width: 200px;">
                        @else
                            <h1>{{ $siteSetting && $siteSetting->brand_text ? $siteSetting->brand_text : 'Villa' }}</h1>
                        @endif
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      @forelse($navbarItems as $item)
                        <li>
                          <a href="{{ $item['url'] ?? '#' }}" class="{{ request()->is(trim($item['url'] ?? '', '/')) || request()->is('properties*') && ($item['url'] ?? '') === route('site.properties.index') ? 'active' : '' }}">
                            {{ $item['label'] ?? '' }}
                          </a>
                        </li>
                      @empty
                        <li><a href="{{ route('site.home') }}">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('site.properties.index') }}" class="active">{{ __('Properties') }}</a></li>
                        <li><a href="{{ route('site.properties.details') }}">{{ __('Property Details') }}</a></li>
                        <li><a href="{{ route('site.contact') }}">{{ __('Contact Us') }}</a></li>
                        <li><a href="#"><i class="fa fa-calendar"></i> {{ __('Schedule a visit') }}</a></li>
                      @endforelse
                      @include('components.language-switcher')
                      @include('components.auth-buttons')
                  </ul>   
                    <a class='menu-trigger'>
                        <span>{{ __('Menu') }}</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  @php
    // Use ImageHelper for background image
    $bgImage = isset($bgImage) ? $bgImage : null;
    $blurValue = isset($blurValue) ? $blurValue : 0;
    
    // If propertySettings is available, use it
    if (isset($propertySettings) && $propertySettings) {
      if (!$bgImage && $propertySettings->page_background_image) {
        $bgImage = $resolveStorageUrl($propertySettings->page_background_image, asset('assets/images/page-heading-bg.jpg'));
      }
      if ($blurValue === 0) {
        $blurValue = (int) ($propertySettings->page_background_blur ?? 0);
        $blurValue = max(0, min(20, $blurValue));
      }
    }
  @endphp
  <div class="page-heading header-text" style="position: relative; @if($bgImage) background-image: url('{{ $bgImage }}'); background-size: cover; background-position: center; background-repeat: no-repeat; @endif">
    @if($bgImage && $blurValue > 0)
      <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('{{ $bgImage }}'); background-size: cover; background-position: center; filter: blur({{ $blurValue }}px); transform: scale(1.1); z-index: 0;"></div>
      <div style="position: relative; z-index: 1; background: rgba(0, 0, 0, 0.4); min-height: 100%;">
    @elseif($bgImage)
      <div style="position: relative; z-index: 1; background: rgba(0, 0, 0, 0.4); min-height: 100%;">
    @endif
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          @php
            $breadcrumbText = $propertySettings ? $propertySettings->getLocalizedText('breadcrumb_text', __('Home / Properties')) : __('Home / Properties');
            $titleText = $propertySettings ? $propertySettings->getLocalizedText('title_text', __('Properties')) : __('Properties');
            
            // Parse breadcrumb text (format: "Home / Properties" atau "Home/Properties")
            $breadcrumbParts = preg_split('/\s*\/\s*/', $breadcrumbText, 2);
            $homeText = trim($breadcrumbParts[0] ?? 'Home');
            $propertiesText = trim($breadcrumbParts[1] ?? 'Properties');
          @endphp
          <span class="breadcrumb">
            <a href="{{ route('site.home') }}">{{ $homeText }}</a> / {{ $propertiesText }}
          </span>
          <h3>{{ $titleText }}</h3>
        </div>
      </div>
    </div>
    @if($bgImage)
      </div>
    @endif
  </div>

  <div class="section properties">
    <div class="container">
      <ul class="properties-filter">
        <li>
          <a class="is_active" href="#!" data-filter="*">Show All</a>
        </li>
        <li>
          <a href="#!" data-filter=".apartment">Apartment</a>
        </li>
        <li>
          <a href="#!" data-filter=".villa">Villa</a>
        </li>
        <li>
          <a href="#!" data-filter=".house">House</a>
        </li>
      </ul>
      <div class="row properties-box">
        @forelse($properties as $property)
          @php
            $typeClass = strtolower($property->type ?? '');
            $imageUrl = $resolveStorageUrl($property->featured_image, asset('assets/images/property-01.jpg'));
            $priceFormatted = 'IDR ' . number_format($property->price ?? 0, 0, ',', '.');
          @endphp
          <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 {{ $typeClass }}">
            <div class="item">
              <a href="{{ route('site.properties.show', $property->id) }}"><img src="{{ $imageUrl }}" alt="{{ $property->title }}"></a>
              <span class="category">{{ $property->type ?? __('Property') }}</span>
              <h6>{{ $priceFormatted }}</h6>
              <h4><a href="{{ route('site.properties.show', $property->id) }}">{{ $property->title ?? $property->location ?? __('Property') }}</a></h4>
              <ul>
                <li>{{ __('Bedrooms') }}: <span>{{ $property->bedrooms ?? 0 }}</span></li>
                <li>{{ __('Bathrooms') }}: <span>{{ $property->bathrooms ?? 0 }}</span></li>
                @if($property->area)
                  <li>{{ __('Area') }}: <span>{{ $property->area }}m2</span></li>
                @endif
                @if($property->location)
                  <li>{{ __('Location') }}: <span>{{ $property->location }}</span></li>
                @endif
                @if($property->status)
                  <li>{{ __('Status') }}: <span>{{ ucfirst($property->status) }}</span></li>
                @endif
              </ul>
              <div class="main-button">
                <a href="{{ route('site.properties.show', $property->id) }}">{{ __('Schedule a visit') }}</a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-lg-12">
            <p class="text-center">{{ __('No properties available.') }}</p>
          </div>
        @endforelse
      </div>
      @if($properties->hasPages())
        <div class="row">
          <div class="col-lg-12">
            <ul class="pagination">
              @if($properties->onFirstPage())
                <li><span>&laquo;</span></li>
              @else
                <li><a href="{{ $properties->previousPageUrl() }}">&laquo;</a></li>
              @endif
              
              @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                <li>
                  <a href="{{ $url }}" class="{{ $properties->currentPage() === $page ? 'is_active' : '' }}">{{ $page }}</a>
                </li>
              @endforeach
              
              @if($properties->hasMorePages())
                <li><a href="{{ $properties->nextPageUrl() }}">&raquo;</a></li>
              @else
                <li><span>&raquo;</span></li>
              @endif
            </ul>
          </div>
        </div>
      @endif
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © 2048 Villa Agency Co., Ltd. All rights reserved. 
        
        Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a> Distribution: <a href="https://themewagon.com">ThemeWagon</a></p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

  <!-- SweetAlert2 JS -->
  <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>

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
