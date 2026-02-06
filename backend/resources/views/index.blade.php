<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">

    <title>Villa Agency - Real Estate HTML5 Template</title>
    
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
        .main-banner .header-text h2 {
          font-size: 20px;
        }
        .main-banner .header-text .category {
          font-size: 12px;
        }
        .featured .left-image,
        .featured .section-heading h2 {
          margin-bottom: 20px;
        }
        .properties .item {
          margin-bottom: 25px;
        }
        .contact-content #map iframe {
          height: 300px;
        }
        .video-content .video-frame {
          padding: 10px;
        }
        .best-deal .tabs-content {
          margin-top: 20px;
        }
        .best-deal .nav-tabs button {
          font-size: 12px;
          padding: 8px 12px;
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
        .main-banner .header-text h2 {
          font-size: 24px;
        }
        .main-banner {
          min-height: 300px;
        }
        .featured .left-image img {
          width: 100%;
        }
        .properties .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .contact-content .col-lg-7,
        .contact-content .col-lg-5 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .contact-content #map {
          margin-top: 30px;
        }
        .best-deal .tab-content .row .col-lg-3,
        .best-deal .tab-content .row .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 20px;
        }
      }

      /* Extra small devices (481px-575.98px) */
      @media (min-width: 481px) and (max-width: 575.98px) {
        .main-banner .header-text h2 {
          font-size: 28px;
        }
        .main-banner {
          min-height: 350px;
        }
        .featured .col-lg-4,
        .featured .col-lg-5,
        .featured .col-lg-3 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 25px;
        }
        .properties .col-lg-4 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .fun-facts .col-lg-4 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 20px;
        }
        .best-deal .tab-content .col-lg-3 {
          flex: 0 0 100%;
          max-width: 100%;
        }
        .best-deal .tab-content .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 20px;
        }
      }

      /* Small devices (576px-767.98px) */
      @media (min-width: 576px) and (max-width: 767.98px) {
        .main-banner {
          min-height: 400px;
        }
        .featured .col-lg-4 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .featured .col-lg-5 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-top: 25px;
        }
        .featured .col-lg-3 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-top: 25px;
        }
        .properties .col-lg-4 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .fun-facts .col-lg-4 {
          flex: 0 0 33.333333%;
          max-width: 33.333333%;
        }
        .contact-content .col-lg-7 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 30px;
        }
        .contact-content .col-lg-5 {
          flex: 0 0 100%;
          max-width: 100%;
        }
      }

      /* Medium devices (768px-991.98px) */
      @media (min-width: 768px) and (max-width: 991.98px) {
        .main-banner {
          min-height: 450px;
        }
        .featured .col-lg-4 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .featured .col-lg-5 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .featured .col-lg-3 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-top: 30px;
        }
        .properties .col-lg-4 {
          flex: 0 0 33.333333%;
          max-width: 33.333333%;
        }
        .best-deal .tab-content .col-lg-3:first-child {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 20px;
        }
        .best-deal .tab-content .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 20px;
        }
        .best-deal .tab-content .col-lg-3:last-child {
          flex: 0 0 100%;
          max-width: 100%;
        }
      }

      /* Large devices (992px-1199.98px) */
      @media (min-width: 992px) and (max-width: 1199.98px) {
        .container {
          max-width: 960px;
        }
        .featured .col-lg-4 {
          flex: 0 0 40%;
          max-width: 40%;
        }
        .featured .col-lg-5 {
          flex: 0 0 35%;
          max-width: 35%;
        }
        .featured .col-lg-3 {
          flex: 0 0 25%;
          max-width: 25%;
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
                          <a href="{{ $item['url'] ?? '#' }}" class="{{ request()->is(trim($item['url'] ?? '', '/')) || (request()->is('/') && ($item['url'] ?? '') === '/') ? 'active' : '' }}">
                            {{ $item['label'] ?? '' }}
                          </a>
                        </li>
                      @empty
                        <li><a href="{{ route('site.home') }}" class="active">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('site.properties.index') }}">{{ __('Properties') }}</a></li>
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

  <div class="main-banner">
    <div class="owl-carousel owl-banner">
      @forelse($carouselSlides as $index => $slide)
        @php
          $imagePath = $slide['image_path'] ?? null;
          // Only use _id fields, auto-translate on-the-fly
          $category = $siteSetting ? $siteSetting->getLocalizedFromItem($slide, 'category', null) : null;
          $headline = $siteSetting ? $siteSetting->getLocalizedFromItem($slide, 'headline', null) : null;
          $background = $resolveStorageUrl($imagePath, asset('assets/images/banner-01.jpg'));
        @endphp
        <div class="item item-{{ ($index % 3) + 1 }}" style="background-image: url('{{ $background }}'); background-size: cover; background-position: center; min-height: 350px;">
            <div class="header-text">
              @if($category)
                @php
                  // Parse category format: "Toronto, Canada" -> "Toronto, <em>Canada</em>"
                  $categoryParts = explode(',', $category, 2);
                  if (count($categoryParts) === 2) {
                    $categoryDisplay = trim($categoryParts[0]) . ', <em>' . trim($categoryParts[1]) . '</em>';
                  } else {
                    $categoryDisplay = $category;
                  }
                @endphp
                <span class="category">{!! $categoryDisplay !!}</span>
              @endif
              @if($headline)
                <h2>{!! str_replace(["\n", "\r"], '<br>', e($headline)) !!}</h2>
              @endif
            </div>
        </div>
      @empty
        <div class="item item-1">
          <div class="header-text">
            <span class="category">Toronto, <em>Canada</em></span>
            <h2>Hurry!<br>Get the Best Villa for you</h2>
          </div>
        </div>
        <div class="item item-2">
          <div class="header-text">
            <span class="category">Melbourne, <em>Australia</em></span>
            <h2>Be Quick!<br>Get the best villa in town</h2>
          </div>
        </div>
        <div class="item item-3">
          <div class="header-text">
            <span class="category">Miami, <em>South Florida</em></span>
            <h2>Act Now!<br>Get the highest level penthouse</h2>
          </div>
        </div>
      @endforelse
    </div>
  </div>

  
  @php
    $featuredImage = $resolveStorageUrl(optional($siteSetting)->featured_image_path, asset('assets/images/featured.jpg'));
    $featuredIcon = $resolveStorageUrl(optional($siteSetting)->featured_icon_path, asset('assets/images/featured-icon.png'));
    $featuredBadge = $siteSetting ? $siteSetting->getLocalizedText('featured_badge', __('| Featured')) : __('| Featured');
    $featuredTitle = $siteSetting ? $siteSetting->getLocalizedText('featured_title', __('Best Appartment & Sea View')) : __('Best Appartment & Sea View');
    
    // Get featured questions - ensure it's an array
    // Get fresh data from database (bypass cache from shared data)
    $featuredQuestions = [];
    try {
        // Clear model cache and get fresh data
        \App\Models\SiteSetting::clearBootedModels();
        $freshSiteSetting = \App\Models\SiteSetting::first();
        
        if ($freshSiteSetting) {
            // Get raw value from database (before casting)
            $rawValue = $freshSiteSetting->getAttributes()['featured_questions'] ?? null;
            
            if ($rawValue) {
                // Decode JSON if it's a string
                if (is_string($rawValue)) {
                    $decoded = json_decode($rawValue, true);
                    $featuredQuestions = is_array($decoded) ? $decoded : [];
                } elseif (is_array($rawValue)) {
                    $featuredQuestions = $rawValue;
                } elseif (is_array($freshSiteSetting->featured_questions)) {
                    // Fallback to cast value
                    $featuredQuestions = $freshSiteSetting->featured_questions;
                }
                
                // Filter out empty items - check for title_id and content_id
                if (is_array($featuredQuestions) && !empty($featuredQuestions)) {
                    $featuredQuestions = array_values(array_filter($featuredQuestions, function($faq) {
                        return is_array($faq) && (!empty($faq['title_id']) || !empty($faq['content_id']));
                    }));
                }
            }
        }
    } catch (\Exception $e) {
        \Log::warning('Error loading featured questions', ['error' => $e->getMessage()]);
    }
    
    // Only use fallback if truly empty (no data from database)
    // IMPORTANT: Only show fallback if database is truly empty, not if data exists
    if (empty($featuredQuestions)) {
        // Check one more time if siteSetting exists and has data
        if ($siteSetting && $siteSetting->featured_questions) {
            // Try to use siteSetting from shared data as last resort
            if (is_array($siteSetting->featured_questions)) {
                $featuredQuestions = array_values(array_filter($siteSetting->featured_questions, function($faq) {
                    return is_array($faq) && (!empty($faq['title_id']) || !empty($faq['content_id']));
                }));
            }
        }
        
        // Only use default fallback if still empty
        if (empty($featuredQuestions)) {
            $featuredQuestions = [
                ['title_id' => 'Best useful links ?', 'content_id' => 'Get <strong>the best villa</strong> website template in HTML CSS and Bootstrap for your business.'],
                ['title_id' => 'How does this work ?', 'content_id' => 'Dolor <strong>almesit amet</strong>, consectetur adipiscing elit.'],
                ['title_id' => 'Why is Villa Agency the best ?', 'content_id' => 'Dolor <strong>almesit amet</strong>, consectetur adipiscing elit.'],
            ];
        }
    }
    
    // Get featured info items - ensure it's an array
    // Get fresh data from database (bypass cache from shared data)
    $featuredInfoItems = [];
    try {
        $freshSiteSetting = \App\Models\SiteSetting::first();
        if ($freshSiteSetting && $freshSiteSetting->featured_info_items) {
            // featured_info_items is already cast to array in SiteSetting model
            if (is_array($freshSiteSetting->featured_info_items)) {
                $featuredInfoItems = $freshSiteSetting->featured_info_items;
            } elseif (is_string($freshSiteSetting->featured_info_items)) {
                $decoded = json_decode($freshSiteSetting->featured_info_items, true);
                $featuredInfoItems = is_array($decoded) ? $decoded : [];
            }
            
            // Filter out empty items - check for title_id, subtitle_id, and icon_path
            if (is_array($featuredInfoItems) && !empty($featuredInfoItems)) {
                $featuredInfoItems = array_values(array_filter($featuredInfoItems, function($info) {
                    return is_array($info) && (!empty($info['title_id']) || !empty($info['subtitle_id']) || !empty($info['icon_path']));
                }));
            }
        }
    } catch (\Exception $e) {
        \Log::warning('Error loading featured info items', ['error' => $e->getMessage()]);
    }
    // Only use fallback if truly empty (no data from database)
    if (empty($featuredInfoItems)) {
        $featuredInfoItems = [
            ['icon_path' => 'assets/images/info-icon-01.png', 'title_id' => '250 m2', 'subtitle_id' => 'Total Flat Space'],
            ['icon_path' => 'assets/images/info-icon-02.png', 'title_id' => 'Contract', 'subtitle_id' => 'Contract Ready'],
            ['icon_path' => 'assets/images/info-icon-03.png', 'title_id' => 'Payment', 'subtitle_id' => 'Payment Process'],
            ['icon_path' => 'assets/images/info-icon-04.png', 'title_id' => 'Safety', 'subtitle_id' => '24/7 Under Control'],
        ];
    }
  @endphp
  <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src="{{ $featuredImage }}" alt="Featured">
            <a href="{{ route('site.properties.details') }}"><img src="{{ $featuredIcon }}" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>{{ $featuredBadge }}</h6>
            <h2>{{ $featuredTitle }}</h2>
          </div>
          <div class="accordion" id="accordionExample">
            @if(!empty($featuredQuestions))
              @foreach($featuredQuestions as $idx => $faq)
                @php
                  $headingId = 'featuredHeading' . $idx;
                  $collapseId = 'featuredCollapse' . $idx;
                  // Use title_id and content_id fields (not title/content)
                  // getLocalizedFromItem will look for 'title_id' when field is 'title'
                  $faqTitle = $siteSetting ? $siteSetting->getLocalizedFromItem($faq, 'title', __('Question')) : ($faq['title_id'] ?? $faq['title'] ?? __('Question'));
                  $faqContent = $siteSetting ? $siteSetting->getLocalizedFromItem($faq, 'content', '') : ($faq['content_id'] ?? $faq['content'] ?? '');
                @endphp
                @if(!empty($faqTitle) || !empty($faqContent))
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="{{ $headingId }}">
                      <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                        {{ $faqTitle }}
                      </button>
                    </h2>
                    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" aria-labelledby="{{ $headingId }}" data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        {!! $faqContent !!}
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach
            @else
              <div class="accordion-item">
                <h2 class="accordion-header" id="featuredHeading0">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#featuredCollapse0" aria-expanded="true" aria-controls="featuredCollapse0">
                    {{ __('No questions available') }}
                  </button>
                </h2>
                <div id="featuredCollapse0" class="accordion-collapse collapse show" aria-labelledby="featuredHeading0" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    {{ __('Please add questions in the admin panel.') }}
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              @foreach($featuredInfoItems as $info)
                @php
                  $icon = $resolveStorageUrl($info['icon_path'] ?? null, asset('assets/images/info-icon-01.png'));
                  $infoTitle = $siteSetting ? $siteSetting->getLocalizedFromItem($info, 'title', '-') : ($info['title'] ?? '-');
                  $infoSubtitle = $siteSetting ? $siteSetting->getLocalizedFromItem($info, 'subtitle', '') : ($info['subtitle'] ?? '');
                @endphp
                <li>
                  <img src="{{ $icon }}" alt="" style="max-width: 52px;">
                  <h4>{{ $infoTitle }}<br><span>{{ $infoSubtitle }}</span></h4>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  @php
    $videoBadge = $siteSetting ? $siteSetting->getLocalizedText('video_badge', __('| Video View')) : __('| Video View');
    $videoTitle = $siteSetting ? $siteSetting->getLocalizedText('video_title', __('Get Closer View & Different Feeling')) : __('Get Closer View & Different Feeling');
    $videoThumbnail = $resolveStorageUrl(optional($siteSetting)->video_thumbnail_path, asset('assets/images/video-frame.jpg'));
    $videoUrl = optional($siteSetting)->video_url ?? 'https://youtube.com';
  @endphp
  <div class="video section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>{{ $videoBadge }}</h6>
            <h2>{{ $videoTitle }}</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="video-frame">
            <img src="{{ $videoThumbnail }}" alt="Video Thumbnail">
            <a href="{{ $videoUrl }}" target="_blank"><i class="fa fa-play"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  @php
    // Get fun facts items - ensure it's an array
    $funFactsItems = [];
    if ($siteSetting && $siteSetting->fun_facts_items) {
        if (is_string($siteSetting->fun_facts_items)) {
            $funFactsItems = json_decode($siteSetting->fun_facts_items, true) ?? [];
        } elseif (is_array($siteSetting->fun_facts_items)) {
            $funFactsItems = $siteSetting->fun_facts_items;
        }
    }
    // Fallback if empty
    if (empty($funFactsItems)) {
        $funFactsItems = [
            ['number' => 34, 'title_id' => 'Buildings', 'subtitle_id' => 'Finished Now'],
            ['number' => 12, 'title_id' => 'Years', 'subtitle_id' => 'Experience'],
            ['number' => 24, 'title_id' => 'Awards', 'subtitle_id' => 'Won 2023'],
        ];
    }
  @endphp
  <div class="fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">
              @foreach($funFactsItems as $item)
                @php
                  $number = $item['number'] ?? 0;
                  $title = $siteSetting ? $siteSetting->getLocalizedFromItem($item, 'title', '') : ($item['title'] ?? '');
                  $subtitle = $siteSetting ? $siteSetting->getLocalizedFromItem($item, 'subtitle', '') : ($item['subtitle'] ?? '');
                  $colClass = count($funFactsItems) === 1 ? 'col-lg-12' : (count($funFactsItems) === 2 ? 'col-lg-6' : 'col-lg-4');
                @endphp
                <div class="{{ $colClass }}">
                  <div class="counter">
                    <h2 class="timer count-title count-number" data-to="{{ $number }}" data-speed="1000"></h2>
                    <p class="count-text">{{ $title }}<br>{{ $subtitle }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @php
    $bestDealBadge = $siteSetting ? $siteSetting->getLocalizedText('best_deal_badge', __('| Best Deal')) : __('| Best Deal');
    $bestDealTitle = $siteSetting ? $siteSetting->getLocalizedText('best_deal_title', __('Find Your Best Deal Right Now!')) : __('Find Your Best Deal Right Now!');
    
    // Get best deal tabs - ensure it's an array
    $bestDealTabs = [];
    if ($siteSetting && $siteSetting->best_deal_tabs) {
        if (is_string($siteSetting->best_deal_tabs)) {
            $bestDealTabs = json_decode($siteSetting->best_deal_tabs, true) ?? [];
        } elseif (is_array($siteSetting->best_deal_tabs)) {
            $bestDealTabs = $siteSetting->best_deal_tabs;
        }
    }
    
    // Ensure each tab has proper structure and decode nested arrays
    foreach ($bestDealTabs as &$tab) {
        // Decode info_items if it's a string
        if (isset($tab['info_items']) && is_string($tab['info_items'])) {
            $tab['info_items'] = json_decode($tab['info_items'], true) ?? [];
        }
        if (!isset($tab['info_items']) || !is_array($tab['info_items'])) {
            $tab['info_items'] = [];
        }
        
        // Ensure all fields exist
        $tab['tab_label'] = $tab['tab_label'] ?? '';
        $tab['image_path'] = $tab['image_path'] ?? null;
        $tab['info_title'] = $tab['info_title'] ?? '';
        $tab['info_description'] = $tab['info_description'] ?? '';
        $tab['button_text'] = $tab['button_text'] ?? '';
        $tab['button_url'] = $tab['button_url'] ?? '';
    }
    unset($tab); // Unset reference
    
    // Default tabs if empty
    if (empty($bestDealTabs)) {
        $bestDealTabs = [
            [
                'tab_label' => 'Appartment',
                'image_path' => 'assets/images/deal-01.jpg',
                'info_items' => [
                    ['label' => 'Total Flat Space', 'value' => '185 m2'],
                    ['label' => 'Floor number', 'value' => '26th'],
                    ['label' => 'Number of rooms', 'value' => '4'],
                    ['label' => 'Parking Available', 'value' => 'Yes'],
                    ['label' => 'Payment Process', 'value' => 'Bank'],
                ],
                'info_title' => 'Extra Info About Property',
                'info_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, do eiusmod tempor pack incididunt ut labore et dolore magna aliqua quised ipsum suspendisse. <br><br>When you need free CSS templates, you can simply type TemplateMo in any search engine website. In addition, you can type TemplateMo Portfolio, TemplateMo One Page Layouts, etc.',
                'button_text' => 'Schedule a visit',
                'button_url' => route('site.properties.details'),
            ],
            [
                'tab_label' => 'Villa House',
                'image_path' => 'assets/images/deal-02.jpg',
                'info_items' => [
                    ['label' => 'Total Flat Space', 'value' => '250 m2'],
                    ['label' => 'Floor number', 'value' => '26th'],
                    ['label' => 'Number of rooms', 'value' => '5'],
                    ['label' => 'Parking Available', 'value' => 'Yes'],
                    ['label' => 'Payment Process', 'value' => 'Bank'],
                ],
                'info_title' => 'Detail Info About Villa',
                'info_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, do eiusmod tempor pack incididunt ut labore et dolore magna aliqua quised ipsum suspendisse. <br><br>Swag fanny pack lyft blog twee. JOMO ethical copper mug, succulents typewriter shaman DIY kitsch twee taiyaki fixie hella venmo after messenger poutine next level humblebrag swag franzen.',
                'button_text' => 'Schedule a visit',
                'button_url' => route('site.properties.details'),
            ],
            [
                'tab_label' => 'Penthouse',
                'image_path' => 'assets/images/deal-03.jpg',
                'info_items' => [
                    ['label' => 'Total Flat Space', 'value' => '320 m2'],
                    ['label' => 'Floor number', 'value' => '34th'],
                    ['label' => 'Number of rooms', 'value' => '6'],
                    ['label' => 'Parking Available', 'value' => 'Yes'],
                    ['label' => 'Payment Process', 'value' => 'Bank'],
                ],
                'info_title' => 'Extra Info About Penthouse',
                'info_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, do eiusmod tempor pack incididunt ut labore et dolore magna aliqua quised ipsum suspendisse. <br><br>Swag fanny pack lyft blog twee. JOMO ethical copper mug, succulents typewriter shaman DIY kitsch twee taiyaki fixie hella venmo after messenger poutine next level humblebrag swag franzen.',
                'button_text' => 'Schedule a visit',
                'button_url' => route('site.properties.details'),
            ],
        ];
    }
  @endphp
  <div class="section best-deal">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="section-heading">
            <h6>{{ $bestDealBadge }}</h6>
            <h2>{{ $bestDealTitle }}</h2>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="tabs-content">
            <div class="row">
              <div class="nav-wrapper ">
                <ul class="nav nav-tabs" role="tablist">
                  @foreach($bestDealTabs as $index => $tab)
                    @php
                      $tabId = 'best-deal-tab-' . $index;
                      $tabLabel = $siteSetting ? $siteSetting->getLocalizedFromItem($tab, 'tab_label', 'Tab ' . ($index + 1)) : ($tab['tab_label'] ?? 'Tab ' . ($index + 1));
                      $isActive = $index === 0;
                    @endphp
                    <li class="nav-item" role="presentation">
                      <button class="nav-link {{ $isActive ? 'active' : '' }}" id="{{ $tabId }}-btn" data-bs-toggle="tab" data-bs-target="#{{ $tabId }}" type="button" role="tab" aria-controls="{{ $tabId }}" aria-selected="{{ $isActive ? 'true' : 'false' }}">{{ $tabLabel }}</button>
                    </li>
                  @endforeach
                </ul>
              </div>              
              <div class="tab-content" id="myTabContent">
                @foreach($bestDealTabs as $index => $tab)
                  @php
                    $tabId = 'best-deal-tab-' . $index;
                    $isActive = $index === 0;
                    $imagePath = $tab['image_path'] ?? null;
                    
                    // Resolve image URL dengan fallback yang berbeda untuk setiap tab
                    $defaultImages = [
                      asset('assets/images/deal-01.jpg'),
                      asset('assets/images/deal-02.jpg'),
                      asset('assets/images/deal-03.jpg'),
                    ];
                    $defaultImage = $defaultImages[$index] ?? asset('assets/images/deal-01.jpg');
                    $imageUrl = $resolveStorageUrl($imagePath, $defaultImage);
                    
                    // Ensure info_items is an array
                    $infoItems = $tab['info_items'] ?? [];
                    if (is_string($infoItems)) {
                        $infoItems = json_decode($infoItems, true) ?? [];
                    }
                    if (!is_array($infoItems)) {
                        $infoItems = [];
                    }
                    
                    $infoTitle = $siteSetting ? $siteSetting->getLocalizedFromItem($tab, 'info_title', __('Extra Info About Property')) : ($tab['info_title'] ?? __('Extra Info About Property'));
                    $infoDescription = $siteSetting ? $siteSetting->getLocalizedFromItem($tab, 'info_description', '') : ($tab['info_description'] ?? '');
                    $buttonText = $tab['button_text'] ?? __('Schedule a visit');
                    $buttonUrl = $tab['button_url'] ?? route('site.properties.details');
                  @endphp
                  <div class="tab-pane fade {{ $isActive ? 'show active' : '' }}" id="{{ $tabId }}" role="tabpanel" aria-labelledby="{{ $tabId }}-btn">
                    <div class="row">
                      <div class="col-lg-3">
                        <div class="info-table">
                          <ul style="list-style: none; padding: 0;">
                            @forelse($infoItems as $item)
                              @php
                                $itemLabel = $siteSetting ? $siteSetting->getLocalizedFromItem($item, 'label', '') : (is_array($item) ? trim($item['label'] ?? '') : '');
                                $itemValue = is_array($item) ? trim($item['value'] ?? '') : '';
                                // Check if label is too long (more than 20 characters)
                                $isLabelLong = strlen($itemLabel) > 20;
                              @endphp
                              @if(!empty($itemLabel) || !empty($itemValue))
                                <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                                  <div style="display: flex; justify-content: space-between; align-items: {{ $isLabelLong ? 'flex-start' : 'center' }}; gap: 10px;">
                                    <span style="font-weight: 600; color: #1e1e1e; flex: 1; {{ $isLabelLong ? 'display: block;' : '' }}">{{ $itemLabel }}</span>
                                    <span style="color: #f97316; font-size: 16px; font-weight: 500; white-space: nowrap; flex-shrink: 0; text-align: right;">{{ $itemValue }}</span>
                                  </div>
                                </li>
                              @endif
                            @empty
                              <li style="color: #999;">{{ __('No info available') }}</li>
                            @endforelse
                          </ul>
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <img src="{{ $imageUrl }}" alt="{{ $tab['tab_label'] ?? 'Best Deal' }}" style="width: 100%; height: auto; object-fit: cover;">
                      </div>
                      <div class="col-lg-3">
                        <h4>{{ $infoTitle }}</h4>
                        <p>{!! $infoDescription ?: __('No description available.') !!}</p>
                        <div class="icon-button">
                          <a href="{{ $buttonUrl }}"><i class="fa fa-calendar"></i> {{ $buttonText }}</a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="properties section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Properties</h6>
            <h2>We Provide The Best Property You Like</h2>
          </div>
        </div>
      </div>
      <div class="row">
        @forelse($properties as $property)
          @php
            $imageUrl = $resolveStorageUrl($property->featured_image, asset('assets/images/property-01.jpg'));
            $priceFormatted = 'IDR ' . number_format($property->price ?? 0, 0, ',', '.');
          @endphp
          <div class="col-lg-4 col-md-6">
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
    </div>
  </div>

  <div class="contact section" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>{{ $contactSetting ? $contactSetting->getLocalizedText('contact_badge', __('| Contact Us')) : __('| Contact Us') }}</h6>
            <h2>{{ $contactSetting ? $contactSetting->getLocalizedText('contact_title', __('Get In Touch With Our Agents')) : __('Get In Touch With Our Agents') }}</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div id="map">
            @if($contactSetting && $contactSetting->contact_maps_embed_url)
              <iframe src="{{ $contactSetting->contact_maps_embed_url }}" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
            @else
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
            @endif
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>{{ $contactSetting && $contactSetting->contact_phone ? $contactSetting->contact_phone : '010-020-0340' }}<br><span>Phone Number</span></h6>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>{{ $contactSetting && $contactSetting->contact_email ? $contactSetting->contact_email : 'info@villa.co' }}<br><span>Business Email</span></h6>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <form id="contact-form" action="{{ route('site.contact.send') }}" method="post">
            @csrf
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">{{ __('Full Name') }}</label>
                  <input type="text" name="name" id="name" placeholder="{{ __('Your Name') }}" autocomplete="on" value="{{ old('name') }}" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">{{ __('Email Address') }}</label>
                  <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="{{ __('Your E-mail') }}" value="{{ old('email') }}" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">{{ __('Subject') }}</label>
                  <input type="text" name="subject" id="subject" placeholder="{{ __('Subject') }}" autocomplete="on" value="{{ old('subject') }}">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">{{ __('Message') }}</label>
                  <textarea name="message" id="message" placeholder="{{ __('Your Message') }}" required>{{ old('message') }}</textarea>
                  <span class="error-message" id="message-error" style="color: red; font-size: 12px; display: none;"></span>
                </fieldset>
              </div>
              @if(!empty($recaptchaSiteKey))
              <div class="col-lg-12">
                <fieldset style="margin-bottom: 25px;">
                  <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}" style="margin-bottom: 10px;"></div>
                  <span class="error-message" id="recaptcha-error" style="color: red; font-size: 12px; display: none;"></span>
                </fieldset>
              </div>
              @endif
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">{{ __('Send Message') }}</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="col-lg-8">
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

  <!-- SweetAlert2 Messages -->
  @if(session('success') || session('error') || $errors->any())
  <script>
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: '{{ __('Berhasil!') }}',
        text: '{{ session('success') }}',
        confirmButtonColor: '#f35525',
        confirmButtonText: '{{ __('OK') }}',
        timer: 3000,
        timerProgressBar: true
      });
    @endif

    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: '{{ __('Error!') }}',
        text: '{{ session('error') }}',
        confirmButtonColor: '#f35525',
        confirmButtonText: '{{ __('OK') }}'
      });
    @endif

    @if($errors->any())
      Swal.fire({
        icon: 'error',
        title: '{{ __('Error Validasi!') }}',
        html: '<ul style="text-align: left; margin: 10px 0;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
        confirmButtonColor: '#f35525',
        confirmButtonText: '{{ __('OK') }}'
      });
    @endif
  </script>
  @endif

  <!-- Error Handler for Google Maps API -->
  <script>
    // Define onApiLoad callback before any Google Maps API script loads
    window.onApiLoad = window.onApiLoad || function() {
      // Silent callback for Google Maps API
      // This prevents errors when Google Maps API tries to call this function
    };

    // Handle unhandled promise rejections from Google Maps API
    window.addEventListener('unhandledrejection', function(e) {
      if (e.reason && (
        e.reason.message && (
          e.reason.message.includes('google.maps') || 
          e.reason.message.includes('onApiLoad') ||
          e.reason.message.includes('maps.googleapis.com')
        )
      )) {
        e.preventDefault();
        return false;
      }
    });

    // Handle general errors from Google Maps API
    window.addEventListener('error', function(e) {
      // Suppress Google Maps API errors if they don't affect functionality
      if (e.message && (
        e.message.includes('google.maps') || 
        e.message.includes('onApiLoad') ||
        e.message.includes('maps.googleapis.com') ||
        e.filename && e.filename.includes('maps.googleapis.com')
      )) {
        e.preventDefault();
        return false;
      }
    }, true);
  </script>

  <!-- Google reCAPTCHA Script -->
  @if(!empty($recaptchaSiteKey))
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif

  <!-- Form Validation Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('contact-form');
      const submitButton = document.getElementById('form-submit');
      
      if (form) {
        // Clear error messages on input
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
          input.addEventListener('input', function() {
            const errorId = this.id + '-error';
            const errorElement = document.getElementById(errorId);
            if (errorElement) {
              errorElement.style.display = 'none';
              errorElement.textContent = '';
            }
            this.style.borderColor = '';
          });
        });

        form.addEventListener('submit', function(e) {
          let isValid = true;
          
          // Translation strings
          const translations = {
            nameRequired: '{{ __("Name is required.") }}',
            emailRequired: '{{ __("Email is required.") }}',
            emailInvalid: '{{ __("Invalid email format.") }}',
            messageRequired: '{{ __("Message is required.") }}',
            recaptchaRequired: '{{ __("Please verify that you are not a robot.") }}',
            sending: '{{ __("Sending...") }}'
          };

          // Check if reCAPTCHA is enabled
          const recaptchaEnabled = {{ !empty($recaptchaSiteKey) ? 'true' : 'false' }};
          
          // Validate name
          const name = document.getElementById('name');
          if (!name.value.trim()) {
            showError('name', translations.nameRequired);
            isValid = false;
          }
          
          // Validate email
          const email = document.getElementById('email');
          const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!email.value.trim()) {
            showError('email', translations.emailRequired);
            isValid = false;
          } else if (!emailPattern.test(email.value)) {
            showError('email', translations.emailInvalid);
            isValid = false;
          }
          
          // Validate message
          const message = document.getElementById('message');
          if (!message.value.trim()) {
            showError('message', translations.messageRequired);
            isValid = false;
          }
          
          // Validate reCAPTCHA if enabled
          if (recaptchaEnabled && typeof grecaptcha !== 'undefined') {
            const recaptchaResponse = grecaptcha.getResponse();
            if (!recaptchaResponse) {
              const recaptchaError = document.getElementById('recaptcha-error');
              if (recaptchaError) {
                recaptchaError.textContent = translations.recaptchaRequired;
                recaptchaError.style.display = 'block';
              }
              isValid = false;
            }
          }
          
          if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = form.querySelector('.error-message[style*="block"]');
            if (firstError) {
              firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
          }
          
          // Disable submit button to prevent double submission
          if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = translations.sending;
          }
        });
        
        function showError(fieldId, message) {
          const field = document.getElementById(fieldId);
          const errorId = fieldId + '-error';
          let errorElement = document.getElementById(errorId);
          
          if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.id = errorId;
            errorElement.className = 'error-message';
            errorElement.style.cssText = 'color: red; font-size: 12px; display: block; margin-top: 5px;';
            field.parentElement.appendChild(errorElement);
          }
          
          errorElement.textContent = message;
          errorElement.style.display = 'block';
          field.style.borderColor = 'red';
        }
      }
    });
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
