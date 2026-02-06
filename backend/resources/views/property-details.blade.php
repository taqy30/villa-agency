<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">

    <title>Villa Agency - Property Detail Page</title>
    
    @php
      use App\Helpers\ImageHelper;
      
      $resolveStorageUrl = function ($path, ?string $fallback = null) {
        return ImageHelper::resolveStorageUrl($path, $fallback);
      };
    @endphp

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-villa-agency.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/language-switcher-responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar-animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ui-optimization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}"/>
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    
    <style>
      /* Modern Property Details Styling with Orange Theme */
      #property-select:focus {
        border-color: #f35525 !important;
        box-shadow: 0 0 0 3px rgba(243, 85, 37, 0.1) !important;
        outline: none;
      }
      
      .info-table ul li:hover {
        background: #fff8f5;
        padding-left: 10px;
        border-left: 3px solid #f35525;
        transition: all 0.3s ease;
      }
      
      .info-table ul li:hover h4 {
        color: #f35525;
      }
      
      .main-image {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      
      .main-image:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(243, 85, 37, 0.2) !important;
      }
      
      .main-image img {
        transition: transform 0.5s ease;
      }
      
      .main-image:hover img {
        transform: scale(1.03);
      }
      
      .main-content .category {
        transition: all 0.3s ease;
      }
      
      .main-content .category:hover {
        background: #d4451f !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(243, 85, 37, 0.3);
      }
      
      .main-content a {
        transition: color 0.3s ease;
      }
      
      .main-content a:hover {
        color: #d4451f !important;
      }
      
      .property-selector {
        transition: all 0.3s ease;
      }
      
      .property-selector:hover {
        box-shadow: 0 5px 25px rgba(243, 85, 37, 0.15) !important;
      }
      
      @media (max-width: 991px) {
        .info-table {
          position: static !important;
          margin-top: 30px;
        }
      }
      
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
        .property-selector {
          padding: 15px !important;
        }
        .property-selector label {
          font-size: 14px;
        }
        .single-property .col-lg-8,
        .single-property .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .main-content {
          padding: 20px !important;
        }
        .main-content h4 {
          font-size: 22px !important;
        }
        .info-table {
          padding: 20px !important;
          margin-top: 25px !important;
        }
        .info-table ul li h4 {
          font-size: 20px !important;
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
        .property-selector {
          padding: 20px !important;
        }
        .single-property .col-lg-8,
        .single-property .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .main-content {
          padding: 25px !important;
        }
        .main-content h4 {
          font-size: 24px !important;
        }
        .info-table {
          position: static !important;
          margin-top: 30px !important;
        }
      }

      /* Extra small devices (481px-575.98px) */
      @media (min-width: 481px) and (max-width: 575.98px) {
        .page-heading h3 {
          font-size: 32px;
        }
        .property-selector {
          padding: 22px !important;
        }
        .single-property .col-lg-8,
        .single-property .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .main-content {
          padding: 30px !important;
        }
        .main-image {
          margin-bottom: 25px;
        }
        .info-table {
          position: static !important;
          margin-top: 30px !important;
        }
      }

      /* Small devices (576px-767.98px) */
      @media (min-width: 576px) and (max-width: 767.98px) {
        .page-heading {
          padding: 80px 0;
        }
        .property-selector {
          padding: 25px !important;
        }
        .single-property .col-lg-8,
        .single-property .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .main-content h4 {
          font-size: 26px !important;
        }
        .info-table {
          position: static !important;
          margin-top: 30px !important;
        }
      }

      /* Medium devices (768px-991.98px) */
      @media (min-width: 768px) and (max-width: 991.98px) {
        .page-heading {
          padding: 100px 0;
        }
        .single-property .col-lg-8 {
          flex: 0 0 60%;
          max-width: 60%;
        }
        .single-property .col-lg-4 {
          flex: 0 0 40%;
          max-width: 40%;
        }
        .info-table {
          position: static !important;
          margin-top: 30px !important;
        }
      }

      /* Large devices (992px-1199.98px) */
      @media (min-width: 992px) and (max-width: 1199.98px) {
        .container {
          max-width: 960px;
        }
        .single-property .col-lg-8 {
          flex: 0 0 65%;
          max-width: 65%;
        }
        .single-property .col-lg-4 {
          flex: 0 0 35%;
          max-width: 35%;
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
                          @php
                            $itemUrl = $item['url'] ?? '#';
                            $itemUrlTrimmed = trim($itemUrl, '/');
                            $isActive = false;
                            
                            // On property details page (properties/* but not /properties)
                            if (request()->is('properties/*') && !request()->is('properties')) {
                              // Only mark Property Details as active, NOT Properties
                              // Check if this item URL matches Property Details route
                              $detailsRoute = route('site.properties.details');
                              $indexRoute = route('site.properties.index');
                              
                              // Active only if it's Property Details route, not Properties route
                              $isActive = (
                                $itemUrl === $detailsRoute || 
                                str_contains($itemUrl, 'properties/details') ||
                                str_contains($itemUrl, 'property-details')
                              ) && $itemUrl !== $indexRoute;
                            } else {
                              // For other pages, use standard matching (same as index.blade.php)
                              $isActive = request()->is($itemUrlTrimmed) || (request()->is('/') && $itemUrlTrimmed === '');
                            }
                          @endphp
                          <a href="{{ $itemUrl }}" class="{{ $isActive ? 'active' : '' }}">
                            {{ $item['label'] ?? '' }}
                          </a>
                        </li>
                      @empty
                        <li><a href="{{ route('site.home') }}">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('site.properties.index') }}">{{ __('Properties') }}</a></li>
                        <li><a href="{{ route('site.properties.details') }}" class="active">{{ __('Property Details') }}</a></li>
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
    // Get PropertiesPageSetting for page background and text
    $propertySettings = \App\Models\PropertiesPageSetting::first();
    
    // Resolve background image URL
    $bgImage = null;
    $blurValue = 0;
    if ($propertySettings && $propertySettings->page_background_image) {
      $bgImage = $resolveStorageUrl($propertySettings->page_background_image, asset('assets/images/page-heading-bg.jpg'));
      $blurValue = $propertySettings->page_background_blur ?? 0;
    }
  @endphp
  <div class="page-heading header-text" style="position: relative; @if($bgImage) background-image: url('{{ $bgImage }}'); background-size: cover; background-position: center; background-repeat: no-repeat; @endif">
    @if($bgImage && $blurValue > 0)
      <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('{{ $bgImage }}'); background-size: cover; background-position: center; filter: blur({{ $blurValue }}px); transform: scale(1.1); z-index: 0;"></div>
      <div style="position: relative; z-index: 1; background: rgba(0, 0, 0, 0.4); min-height: 100%;">
    @elseif($bgImage)
      <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.3); z-index: 1;"></div>
    @endif
    <div class="container" style="position: relative; z-index: 2;">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="{{ route('site.home') }}">{{ __('Home') }}</a>  /  <a href="{{ route('site.properties.index') }}">{{ __('Properties') }}</a>  /  {{ $property->title ?? __('Single Property') }}</span>
          <h3>{{ $property->title ?? __('Single Property') }}</h3>
        </div>
      </div>
    </div>
    @if($bgImage)
      </div>
    @endif
  </div>

  <div class="single-property section">
    <div class="container">
      @if(isset($allProperties) && $allProperties->count() > 0)
        <div class="row mb-4">
          <div class="col-lg-12">
            <div class="property-selector" style="background: #fff; padding: 25px; border-radius: 10px; margin-bottom: 40px; box-shadow: 0 2px 15px rgba(243, 85, 37, 0.1); border: 1px solid #f0f0f0;">
              <label for="property-select" style="font-weight: 600; margin-bottom: 15px; display: block; color: #1e1e1e; font-size: 16px;">
                <i class="fa fa-home" style="color: #f35525; margin-right: 8px;"></i> {{ __('Select Property to View Details') }}:
              </label>
              <select id="property-select" class="form-select" style="padding: 12px 18px; font-size: 15px; border: 2px solid #e0e0e0; border-radius: 8px; width: 100%; transition: all 0.3s ease; background: #fff; cursor: pointer;">
                @foreach($allProperties as $prop)
                  <option value="{{ $prop->id }}" {{ $property && $property->id == $prop->id ? 'selected' : '' }}>
                    {{ $prop->title }} - {{ $prop->location ?? $prop->type }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      @endif
      <div class="row">
        <div class="col-lg-8" id="property-content">
          <div class="main-image" style="margin-bottom: 30px; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.1);">
            @if($property && $property->featured_image)
              @php
                $imageUrl = $resolveStorageUrl($property->featured_image, asset('assets/images/single-property.jpg'));
              @endphp
              <img src="{{ $imageUrl }}" alt="{{ $property->title ?? __('Property Image') }}" style="width: 100%; height: auto; display: block;">
            @else
              <img src="{{ asset('assets/images/single-property.jpg') }}" alt="Property Image" style="width: 100%; height: auto; display: block;">
            @endif
          </div>
          <div class="main-content" style="background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,0.08);">
            @if($property)
              <span class="category" style="display: inline-block; background: #f35525; color: #fff; padding: 8px 20px; border-radius: 5px; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 20px;">{{ $property->type ?? __('Property') }}</span>
              <h4 style="color: #1e1e1e; font-size: 28px; font-weight: 700; margin-bottom: 20px; line-height: 1.3;">{{ $property->title ?? $property->location ?? __('Property Address') }}</h4>
              @if($property->location)
                <p style="font-size: 14px; line-height: 1.6; color: #666; margin-bottom: 15px;"><i class="fa fa-map-marker"></i> {{ $property->location }}</p>
              @endif
              @if($property->description)
                <p style="font-size: 16px; line-height: 1.8; color: #4a4a4a; margin-bottom: 20px; font-weight: 500;">{!! nl2br(e($property->description)) !!}</p>
              @endif
              @if($property->detail)
                <div style="font-size: 16px; line-height: 1.8; color: #4a4a4a; margin-top: 20px;">
                  {!! $property->detail !!}
                </div>
              @endif
              @if($property->detail)
                <div style="margin-top: 25px; font-size: 15px; line-height: 1.8; color: #666;">
                  {!! $property->detail !!}
                </div>
              @endif
            @else
              <span class="category" style="display: inline-block; background: #f35525; color: #fff; padding: 8px 20px; border-radius: 5px; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 20px;">{{ __('Property') }}</span>
              <h4 style="color: #1e1e1e; font-size: 28px; font-weight: 700; margin-bottom: 20px; line-height: 1.3;">{{ __('Property Address') }}</h4>
              <p style="font-size: 16px; line-height: 1.8; color: #4a4a4a; margin-bottom: 20px;">Get <strong>the best villa agency</strong> HTML CSS Bootstrap Template for your company website. TemplateMo provides you the <a href="https://www.google.com/search?q=best+free+css+templates" target="_blank" style="color: #f35525; text-decoration: none;">best free CSS templates</a> in the world. Please tell your friends about it. Thank you. Cloud bread kogi bitters pitchfork shoreditch tumblr yr succulents single-origin coffee schlitz enamel pin you probably haven't heard of them ugh hella.
              
              <br><br>When you look for free CSS templates, you can simply type TemplateMo in any search engine website. In addition, you can type TemplateMo Digital Marketing, TemplateMo Corporate Layouts, etc. Master cleanse +1 intelligentsia swag post-ironic, slow-carb chambray knausgaard PBR&B DSA poutine neutra cardigan hoodie pop-up.</p>
            @endif
          </div>
        </div>
        <div class="col-lg-4">
          <div class="info-table" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); position: sticky; top: 100px;">
            <ul style="list-style: none; padding: 0; margin: 0;">
              @if($property)
                @if($property->area)
                  <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8; transition: all 0.3s ease;">
                    <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.2;">{{ $property->area }} m2<br><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Total Flat Space') }}</span></h4>
                  </li>
                @endif
                @if($property->type)
                  <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                    <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Type') }}</span><br>{{ $property->type }}</h4>
                  </li>
                @endif
                @if($property->status)
                  <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                    <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Status') }}</span><br><span style="color: #f35525; font-weight: 600;">{{ ucfirst($property->status) }}</span></h4>
                  </li>
                @endif
                <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                  <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Safety') }}</span><br><span style="color: #f35525; font-weight: 600;">{{ $property->safety_status ?? __('24/7 Under Control') }}</span></h4>
                </li>
                @if($property->bedrooms)
                  <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                    <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0 0 8px 0;">{{ $property->bedrooms }}<br><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Bedrooms') }}</span></h4>
                  </li>
                @endif
                @if($property->bathrooms)
                  <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                    <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0 0 8px 0;">{{ $property->bathrooms }}<br><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Bathrooms') }}</span></h4>
                  </li>
                @endif
                @if($property->price)
                  <li style="padding: 18px 0; border-bottom: none;">
                    <h4 style="color: #f35525; font-size: 30px; font-weight: 700; margin: 0 0 8px 0;">IDR {{ number_format($property->price, 0, ',', '.') }}<br><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Price') }}</span></h4>
                  </li>
                @endif
              @else
              <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0 0 8px 0;">450 m2<br><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Total Flat Space') }}</span></h4>
              </li>
              <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Contract') }}</span><br><span style="color: #f35525; font-weight: 600;">{{ __('Contract Ready') }}</span></h4>
              </li>
              <li style="padding: 18px 0; border-bottom: 1px solid #e8e8e8;">
                <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Payment') }}</span><br><span style="color: #f35525; font-weight: 600;">{{ __('Payment Process') }}</span></h4>
              </li>
              <li style="padding: 18px 0; border-bottom: none;">
                <h4 style="color: #1e1e1e; font-size: 18px; font-weight: 600; margin: 0 0 8px 0;"><span style="color: #666; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Safety') }}</span><br><span style="color: #f35525; font-weight: 600;">{{ __('24/7 Under Control') }}</span></h4>
              </li>
              @endif
            </ul>
          </div>
        </div>
      </div>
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

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/counter.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>

  @if(isset($allProperties) && $allProperties->count() > 0)
  <script>
    $(document).ready(function() {
      // Cache untuk menyimpan data property yang sudah dimuat
      const propertyCache = {};
      
      // Helper function to escape HTML
      function escapeHtml(text) {
        if (!text) return '';
        const map = {
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
      }
      
      // Translation strings for JavaScript
      const translations = {
        home: '{{ __("Home") }}',
        properties: '{{ __("Properties") }}',
        property: '{{ __("Property") }}',
        propertyAddress: '{{ __("Property Address") }}',
        totalFlatSpace: '{{ __("Total Flat Space") }}',
        type: '{{ __("Type") }}',
        status: '{{ __("Status") }}',
        safety: '{{ __("Safety") }}',
        underControl: '{{ __("24/7 Under Control") }}',
        bedrooms: '{{ __("Bedrooms") }}',
        bathrooms: '{{ __("Bathrooms") }}',
        price: '{{ __("Price") }}'
      };

      // Function to update property content (reusable)
      function updatePropertyContent(prop) {
        // Update breadcrumb and title immediately
        $('.breadcrumb').html('<a href="{{ route("site.home") }}">' + translations.home + '</a>  /  <a href="{{ route("site.properties.index") }}">' + translations.properties + '</a>  /  ' + (prop.title || translations.property));
        $('.page-heading h3').text(prop.title || translations.property);
        
        // Update content immediately (text loads faster than images)
        let contentHtml = '<span class="category">' + escapeHtml(prop.type || translations.property) + '</span>';
        contentHtml += '<h4>' + escapeHtml(prop.location || prop.title || translations.propertyAddress) + '</h4>';
        
        if (prop.description) {
          const escapedDesc = escapeHtml(prop.description).replace(/\n/g, '<br>');
          contentHtml += '<p style="font-weight: bold;"><strong>' + escapedDesc + '</strong></p>';
        }
        
        if (prop.detail) {
          contentHtml += '<div style="margin-top: 20px; font-weight: 500; font-size: 16px;">' + prop.detail + '</div>';
        }
        
        $('.main-content').html(contentHtml);
        
        // Update sidebar info immediately (fast)
        let sidebarHtml = '';
        
        if (prop.area) {
          sidebarHtml += '<li><h4>' + prop.area + ' {{ __("m²") }}<br><span>' + translations.totalFlatSpace + '</span></h4></li>';
        }
        
        if (prop.type) {
          sidebarHtml += '<li><h4>' + translations.type + '<br><span>' + escapeHtml(prop.type) + '</span></h4></li>';
        }
        
        if (prop.status) {
          const statusText = prop.status.charAt(0).toUpperCase() + prop.status.slice(1);
          sidebarHtml += '<li><h4>' + translations.status + '<br><span>' + escapeHtml(statusText) + '</span></h4></li>';
        }
        
        sidebarHtml += '<li><h4>' + translations.safety + '<br><span>' + escapeHtml(prop.safety_status || translations.underControl) + '</span></h4></li>';
        
        if (prop.bedrooms) {
          sidebarHtml += '<li><h4>' + prop.bedrooms + '<br><span>' + translations.bedrooms + '</span></h4></li>';
        }
        
        if (prop.bathrooms) {
          sidebarHtml += '<li><h4>' + prop.bathrooms + '<br><span>' + translations.bathrooms + '</span></h4></li>';
        }
        
        if (prop.price) {
          const formattedPrice = new Intl.NumberFormat('id-ID').format(prop.price);
          sidebarHtml += '<li><h4>IDR ' + formattedPrice + '<br><span>' + translations.price + '</span></h4></li>';
        }
        
        $('.info-table ul').html(sidebarHtml);
        
        // Load image in parallel (non-blocking)
        let imageUrl = prop.featured_image || '{{ asset("assets/images/single-property.jpg") }}';
        const separator = imageUrl.includes('?') ? '&' : '?';
        const timestamp = new Date().getTime();
        imageUrl += separator + '_t=' + timestamp;
        
        // Preload image and update when ready
        const img = new Image();
        img.onload = function() {
          $('.main-image').html('<img src="' + this.src + '" alt="' + (prop.title || 'Property Image') + '" style="width: 100%; height: auto;">');
        };
        img.onerror = function() {
          const fallbackUrl = '{{ asset("assets/images/single-property.jpg") }}?t=' + timestamp;
          $('.main-image').html('<img src="' + fallbackUrl + '" alt="Property Image" style="width: 100%; height: auto;">');
        };
        img.src = imageUrl;
        
        // Smooth scroll to top (non-blocking)
        setTimeout(function() {
          $('html, body').animate({
            scrollTop: $('.single-property').offset().top - 100
          }, 300);
        }, 100);
      }
      
      $('#property-select').on('change', function() {
        const propertyId = $(this).val();
        
        if (!propertyId) {
          return;
        }
        
        // Update URL without reload first (non-blocking)
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('id', propertyId);
        window.history.pushState({}, '', newUrl);
        
        // Check cache first - instant load if cached
        if (propertyCache[propertyId]) {
          updatePropertyContent(propertyCache[propertyId]);
          return;
        }
        
        // Show minimal loading - only on image area
        $('.main-image').html('<div class="text-center" style="padding: 30px; background: #f5f5f5;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');
        
        // Fetch property detail - use absolute URL to avoid route conflicts
        const baseUrl = window.location.origin;
        const apiUrl = baseUrl + '/properties/api/' + propertyId;
        
        $.ajax({
          url: apiUrl,
          method: 'GET',
          dataType: 'json',
          timeout: 5000, // Reduced timeout to 5 seconds
          cache: false, // Disable cache
          success: function(response) {
            if (response && response.success && response.property) {
              const prop = response.property;
              
              // Cache the property data
              propertyCache[propertyId] = prop;
              
              // Cache the property data
              propertyCache[propertyId] = prop;
              
              // Update content immediately
              updatePropertyContent(prop);
            } else {
              $('.main-content').html('<div class="alert alert-warning" style="padding: 20px; margin: 20px 0;">Data property tidak ditemukan atau format tidak valid.</div>');
              console.error('Invalid response:', response);
            }
          },
          error: function(xhr, status, error) {
            let errorMessage = 'Error memuat detail property. Silakan coba lagi.';
            
            if (xhr.status === 404) {
              errorMessage = 'Property tidak ditemukan.';
            } else if (xhr.status === 500) {
              errorMessage = 'Terjadi kesalahan server. Silakan coba lagi nanti.';
            } else if (status === 'timeout') {
              errorMessage = 'Request timeout. Silakan coba lagi.';
            }
            
            $('.main-content').html('<div class="alert alert-danger" style="padding: 20px; margin: 20px 0;">' + errorMessage + '</div>');
            $('.main-image').html('<img src="{{ asset("assets/images/single-property.jpg") }}" alt="Property Image" style="width: 100%; height: auto;">');
            console.error('Error loading property:', {
              status: xhr.status,
              statusText: xhr.statusText,
              error: error,
              responseText: xhr.responseText
            });
          }
        });
      });
    });
  </script>
  @endif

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
