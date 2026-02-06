<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">
    <title>{{ $news->title }} - {{ $siteSetting && $siteSetting->brand_text ? $siteSetting->brand_text : 'Villa Agency' }}</title>
    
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
      /* Modern Animations */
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
      
      @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
      }
      
      @keyframes slideInLeft {
        from {
          opacity: 0;
          transform: translateX(-50px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      
      @keyframes slideInRight {
        from {
          opacity: 0;
          transform: translateX(50px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      
      @keyframes scaleIn {
        from {
          opacity: 0;
          transform: scale(0.9);
        }
        to {
          opacity: 1;
          transform: scale(1);
        }
      }
      
      @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
      }
      
      .animate-on-scroll {
        opacity: 0;
        transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
      }
      
      .animate-on-scroll.animated {
        opacity: 1;
      }
      
      .fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
      }
      
      .fade-in {
        animation: fadeIn 1s ease-out forwards;
      }
      
      .slide-in-left {
        animation: slideInLeft 0.8s ease-out forwards;
      }
      
      .slide-in-right {
        animation: slideInRight 0.8s ease-out forwards;
      }
      
      .scale-in {
        animation: scaleIn 0.6s ease-out forwards;
      }
      
      /* Modern Card Styles */
      .modern-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        overflow: hidden;
      }
      
      .modern-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      }
      
      /* Image Frame Modern */
      .image-frame {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 30px;
        border-radius: 12px;
        border: 3px solid #e8e8e8;
        box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.4s ease;
      }
      
      .image-frame:hover {
        border-color: #f35525;
        box-shadow: inset 0 2px 10px rgba(243, 85, 37, 0.1), 0 8px 30px rgba(243, 85, 37, 0.15);
      }
      
      .image-frame img {
        border: 2px solid #d0d0d0;
        border-radius: 8px;
        transition: all 0.4s ease;
      }
      
      .image-frame:hover img {
        border-color: #f35525;
        transform: scale(1.02);
      }
      
      /* Modern Badge */
      .meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 25px;
        border: 1px solid #e8e8e8;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      }
      
      .meta-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(243, 85, 37, 0.2);
        border-color: #f35525;
      }
      
      /* Gradient Text */
      .gradient-text {
        background: linear-gradient(135deg, #f35525 0%, #ff6b4a 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }
      
      /* Modern Button */
      .modern-btn {
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      }
      
      .modern-btn::before {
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
      
      .modern-btn:hover::before {
        width: 300px;
        height: 300px;
      }
      
      /* Smooth Scroll */
      html {
        scroll-behavior: smooth;
      }
      
      /* Loading Animation for Images */
      .image-loading {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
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
              <a href="{{ route('site.home') }}">{{ __('Home') }}</a> / 
              <a href="{{ route('site.news.index') }}">{{ __('News') }}</a> / 
              {{ $news->getLocalizedText('title', $news->title) }}
            </span>
            <h3>{{ $news->getLocalizedText('title', $news->title) }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="single-property section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); min-height: 100vh;">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <!-- Featured Image -->
          <div class="main-image modern-card animate-on-scroll fade-in-up" style="margin-bottom: 50px; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.12);">
            @php
              $imageUrl = $resolveStorageUrl($news->featured_image, asset('assets/images/single-property.jpg'));
            @endphp
            <img src="{{ $imageUrl }}" alt="{{ $news->getLocalizedText('title', $news->title) }}" style="width: 100%; height: auto; display: block;" class="scale-in">
          </div>
          
          <!-- Main Content -->
          <div class="main-content modern-card animate-on-scroll fade-in-up" style="padding: 55px; margin-bottom: 50px;">
            <!-- Meta Information -->
            <div style="margin-bottom: 35px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0;">
              <div style="display: flex; flex-wrap: wrap; gap: 15px; align-items: center;">
              @if($news->published_at)
                  <div class="meta-badge slide-in-left" style="animation-delay: 0.1s;">
                    <i class="fa fa-calendar" style="color: #f35525; font-size: 15px;"></i> 
                    <span style="font-size: 14px; color: #555; font-weight: 600;">{{ $news->published_at->translatedFormat('d M Y') }}</span>
                  </div>
              @else
                  <div class="meta-badge slide-in-left" style="animation-delay: 0.1s;">
                    <i class="fa fa-calendar" style="color: #f35525; font-size: 15px;"></i> 
                    <span style="font-size: 14px; color: #555; font-weight: 600;">{{ $news->created_at->translatedFormat('d M Y') }}</span>
                  </div>
              @endif
              @if($news->author)
                  <div class="meta-badge slide-in-left" style="animation-delay: 0.2s;">
                    <i class="fa fa-user" style="color: #f35525; font-size: 15px;"></i> 
                    <span style="font-size: 14px; color: #555; font-weight: 600;">{{ $news->author }}</span>
                  </div>
              @endif
                <div class="meta-badge slide-in-left" style="animation-delay: 0.3s;">
                  <i class="fa fa-eye" style="color: #f35525; font-size: 15px;"></i> 
                  <span style="font-size: 14px; color: #555; font-weight: 600;">{{ $news->views ?? 0 }} {{ __('Views') }}</span>
                </div>
              </div>
            </div>
            
            <!-- Description -->
            @if($news->description)
              <div class="animate-on-scroll fade-in-up" style="margin-bottom: 40px; padding: 30px; background: linear-gradient(135deg, #fff5f2 0%, #ffffff 100%); border-left: 5px solid #f35525; border-radius: 12px; box-shadow: 0 4px 15px rgba(243, 85, 37, 0.1);">
                <p style="font-size: 21px; line-height: 1.9; color: #2c3e50; margin: 0; font-weight: 500;">
                {{ $news->getLocalizedText('description', $news->description) }}
              </p>
              </div>
            @endif
            
            <!-- Content -->
            @if($news->content)
              <div class="animate-on-scroll fade-in-up" style="font-size: 16px; line-height: 1.95; color: #4a5568; margin-top: 30px;">
                <div style="text-align: justify;">
                {!! $news->getLocalizedText('content', $news->content) !!}
                </div>
              </div>
            @endif
          </div>
          
          <!-- Like Section -->
          <div class="modern-card animate-on-scroll fade-in-up" style="padding: 28px; margin-bottom: 35px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
              <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #fff5f2 0%, #fff 100%); display: flex; align-items: center; justify-content: center; border: 1px solid #ffe0d6; box-shadow: inset 0 1px 4px rgba(0,0,0,0.04);">
                  <i class="fa fa-heart" style="color: #f35525; font-size: 20px;"></i>
                </div>
                <div>
                  <div style="font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Appreciate this article?') }}</div>
                  <div style="font-size: 22px; font-weight: 700; color: #1e1e1e;">
                    <span id="likesCountText">{{ $likesCount ?? 0 }}</span> {{ __('Likes') }}
                  </div>
                </div>
              </div>
              @auth
                <button id="likeBtn" class="modern-btn" style="background: {{ ($isLiked ?? false) ? 'linear-gradient(135deg, #f35525 0%, #e04a1f 100%)' : 'linear-gradient(135deg, #fff 0%, #f8f9fa 100%)' }}; color: {{ ($isLiked ?? false) ? '#fff' : '#f35525' }}; padding: 13px 28px; border-radius: 14px; border: 1px solid #f35525; font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.25s ease; box-shadow: 0 6px 18px rgba(243, 85, 37, 0.18);" onclick="toggleLike()">
                  <i class="fa {{ ($isLiked ?? false) ? 'fa-heart' : 'fa-heart-o' }}" id="likeIcon" style="margin-right: 8px;"></i>
                  <span id="likeText">{{ ($isLiked ?? false) ? __('Liked') : __('Like') }}</span>
                </button>
              @else
                <a href="{{ route('login') }}" class="modern-btn" style="background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%); color: #f35525; padding: 13px 28px; border-radius: 14px; border: 1px solid #f35525; font-weight: 700; font-size: 15px; text-decoration: none; transition: all 0.25s ease; box-shadow: 0 6px 18px rgba(243, 85, 37, 0.18); display: inline-flex; align-items: center; gap: 8px;">
                  <i class="fa fa-sign-in"></i>
                  <span>{{ __('Login to Like') }}</span>
                </a>
              @endauth
            </div>
          </div>
          
          <!-- Comments Section -->
          <div class="modern-card animate-on-scroll fade-in-up" style="padding: 45px; margin-bottom: 40px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 25px;">
              <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0; padding-bottom: 12px; border-bottom: 3px solid #f35525;">
                <i class="fa fa-comments" style="margin-right: 10px; color: #f35525;"></i>{{ __('Comments') }}
                <span style="color: #999; font-size: 16px;">({{ count($comments ?? []) }})</span>
              </h4>
              <div style="font-size: 13px; color: #888;">{{ __('Your email will not be published.') }}</div>
            </div>
            
            <!-- Comment Form -->
            @auth
              <div style="margin-bottom: 35px; padding: 24px; background: #f8f9fa; border-radius: 12px; border: 1px solid #e8e8e8;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding: 12px; background: #fff; border-radius: 8px; border: 1px solid #e0e0e0;">
                  <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                  </div>
                  <div>
                    <div style="font-size: 14px; font-weight: 600; color: #1e1e1e;">{{ auth()->user()->name }}</div>
                    <div style="font-size: 12px; color: #999;">{{ auth()->user()->email }}</div>
                  </div>
                </div>
                <form id="commentForm" onsubmit="submitComment(event)">
                  <div class="mb-3">
                    <label for="commentText" style="font-size: 13px; color: #666; margin-bottom: 6px; display: block;">{{ __('Comment') }} *</label>
                    <textarea name="comment" id="commentText" class="form-control" rows="5" placeholder="{{ __('Write your comment here...') }}" required maxlength="100" style="padding: 12px 14px; border-radius: 10px; border: 1px solid #e0e0e0; font-size: 14px; resize: vertical;"></textarea>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                      <small style="color: #999; font-size: 12px;">{{ __('Minimum 10 characters, maximum 100 characters') }}</small>
                      <small id="commentCharCount" style="color: #999; font-size: 12px; text-align: right;">0 / 100</small>
                    </div>
                  </div>
                  <button type="submit" class="modern-btn" style="background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%); color: #fff; padding: 12px 26px; border-radius: 12px; border: none; font-weight: 700; cursor: pointer; transition: all 0.25s ease; box-shadow: 0 6px 16px rgba(243, 85, 37, 0.35);">
                    <i class="fa fa-paper-plane" style="margin-right: 8px;"></i>{{ __('Submit Comment') }}
                  </button>
                </form>
              </div>
            @else
              <div style="margin-bottom: 35px; padding: 30px; background: linear-gradient(135deg, #fff5f2 0%, #fff 100%); border-radius: 12px; border: 2px dashed #f35525; text-align: center;">
                <i class="fa fa-lock" style="font-size: 48px; color: #f35525; margin-bottom: 15px; opacity: 0.7;"></i>
                <h5 style="color: #333; margin-bottom: 10px; font-size: 18px; font-weight: 600;">{{ __('Login Required') }}</h5>
                <p style="color: #666; margin-bottom: 20px; font-size: 14px;">{{ __('Please login to post a comment') }}</p>
                <a href="{{ route('login') }}" class="modern-btn" style="background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%); color: #fff; padding: 12px 30px; border-radius: 12px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 6px 16px rgba(243, 85, 37, 0.35);">
                  <i class="fa fa-sign-in"></i>{{ __('Login') }}
                </a>
              </div>
            @endauth
            
            <!-- Comments List -->
            <div id="commentsList" style="display: grid; gap: 16px;">
              @forelse($comments ?? [] as $comment)
                @php
                  $initial = strtoupper(substr($comment->name, 0, 1));
                @endphp
                <div style="padding: 20px; background: #fff; border: 1px solid #efefef; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); display: grid; grid-template-columns: auto 1fr; gap: 12px; align-items: start;">
                  <div style="width: 44px; height: 44px; border-radius: 12px; background: #fff5f2; border: 1px solid #ffd9ce; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #f35525; font-size: 16px;">
                    {{ $initial }}
                  </div>
                  <div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 6px;">
                      <strong style="color: #1e1e1e; font-size: 16px;">{{ $comment->name }}</strong>
                      <span style="color: #999; font-size: 12px;">
                        <i class="fa fa-clock-o" style="margin-right: 5px;"></i>{{ $comment->created_at->translatedFormat('d M Y, H:i') }}
                      </span>
                    </div>
                    <p style="margin: 0; color: #4a5568; line-height: 1.7; font-size: 15px;">{{ $comment->comment }}</p>
                  </div>
                </div>
              @empty
                <div style="text-align: center; padding: 40px 20px; color: #999;">
                  <i class="fa fa-comment-o" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                  <p style="margin: 0;">{{ __('No comments yet. Be the first to comment!') }}</p>
                </div>
              @endforelse
            </div>
          </div>
          
          <!-- Related News -->
          @if(isset($relatedNews) && $relatedNews->count() > 0)
            <div class="animate-on-scroll fade-in-up" style="margin-top: 70px; padding-top: 50px; border-top: 3px solid #e8e8e8;">
              <div style="margin-bottom: 45px;">
                <h4 style="font-size: 32px; font-weight: 700; margin: 0; color: #1e1e1e; padding-bottom: 18px; border-bottom: 4px solid #f35525; display: inline-block;">
                  <i class="fa fa-newspaper-o" style="margin-right: 12px; color: #f35525;"></i><span class="gradient-text">{{ __('Related News') }}</span>
                </h4>
              </div>
              <div class="row">
                @foreach($relatedNews as $index => $related)
                  @php
                    $relatedImageUrl = $resolveStorageUrl($related->featured_image, asset('assets/images/property-01.jpg'));
                    $relatedDate = $related->published_at ? $related->published_at->translatedFormat('d M Y') : $related->created_at->translatedFormat('d M Y');
                  @endphp
                  <div class="col-lg-6 col-md-6 mb-4">
                    <div class="item modern-card animate-on-scroll fade-in-up" style="height: 100%; display: flex; flex-direction: column; animation-delay: {{ $index * 0.1 }}s; overflow: hidden;">
                      <a href="{{ route('site.news.show', $related->slug) }}" style="display: block; overflow: hidden; text-decoration: none;">
                        <img src="{{ $relatedImageUrl }}" alt="{{ $related->getLocalizedText('title', $related->title) }}" style="width: 100%; height: 200px; object-fit: cover; display: block; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                      </a>
                      <div style="padding: 30px; flex: 1; display: flex; flex-direction: column; background: #fff;">
                        <span class="category" style="font-size: 11px; color: #f35525; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px;">{{ $relatedDate }}</span>
                        <h4 style="margin: 0 0 18px 0; flex: 1;">
                          <a href="{{ route('site.news.show', $related->slug) }}" style="color: #1e1e1e; text-decoration: none; font-size: 19px; font-weight: 600; line-height: 1.5; display: block; transition: all 0.3s ease;">
                            {{ $related->getLocalizedText('title', $related->title) }}
                          </a>
                        </h4>
                        @if($related->description)
                          <p style="color: #666; font-size: 14px; margin: 0; line-height: 1.8;">
                            {{ \Illuminate\Support\Str::limit($related->getLocalizedText('description', $related->description), 120) }}
                          </p>
                        @endif
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
          <div class="info-table modern-card animate-on-scroll slide-in-right" style="padding: 45px; position: sticky; top: 120px;">
            <h4 style="color: #1e1e1e; font-size: 26px; font-weight: 700; margin: 0 0 35px 0; padding-bottom: 22px; border-bottom: 4px solid #f35525;">
              <i class="fa fa-info-circle" style="margin-right: 12px; color: #f35525;"></i>{{ __('News Information') }}
            </h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
              <li style="padding: 22px 0; border-bottom: 1px solid #f0f0f0; transition: all 0.3s ease;" onmouseover="this.style.paddingLeft='10px'" onmouseout="this.style.paddingLeft='0'">
                <strong style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1.2px; display: block; margin-bottom: 12px; font-weight: 600;">{{ __('Published Date') }}</strong>
                <span style="color: #1e1e1e; font-size: 18px; font-weight: 600;">
                  <i class="fa fa-calendar" style="color: #f35525; margin-right: 10px;"></i>
                  {{ $news->published_at ? $news->published_at->translatedFormat('d M Y') : $news->created_at->translatedFormat('d M Y') }}
                </span>
              </li>
              @if($news->author)
                <li style="padding: 22px 0; border-bottom: 1px solid #f0f0f0; transition: all 0.3s ease;" onmouseover="this.style.paddingLeft='10px'" onmouseout="this.style.paddingLeft='0'">
                  <strong style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1.2px; display: block; margin-bottom: 12px; font-weight: 600;">{{ __('Author') }}</strong>
                  <span style="color: #1e1e1e; font-size: 18px; font-weight: 600;">
                    <i class="fa fa-user" style="color: #f35525; margin-right: 10px;"></i>{{ $news->author }}
                  </span>
                </li>
              @endif
              <li style="padding: 22px 0; border-bottom: none; transition: all 0.3s ease;" onmouseover="this.style.paddingLeft='10px'" onmouseout="this.style.paddingLeft='0'">
                <strong style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1.2px; display: block; margin-bottom: 12px; font-weight: 600;">{{ __('Views') }}</strong>
                <span style="color: #f35525; font-size: 36px; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                  <i class="fa fa-eye"></i>{{ $news->views ?? 0 }}
                </span>
              </li>
              <li style="padding: 30px 0 0 0; border-top: 2px solid #e8e8e8; margin-top: 25px;">
                <a href="{{ route('site.news.index') }}" class="modern-btn" style="display: block; background: linear-gradient(135deg, #f35525 0%, #e04a1f 100%); color: #fff; padding: 18px 30px; border-radius: 12px; text-decoration: none; font-weight: 600; text-align: center; box-shadow: 0 6px 20px rgba(243, 85, 37, 0.4); border: 2px solid transparent; position: relative; overflow: hidden;">
                  <span style="position: relative; z-index: 1;">
                    <i class="fa fa-arrow-left" style="margin-right: 10px;"></i>{{ __('Back to News') }}
                  </span>
                </a>
              </li>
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

  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/counter.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>
  
  <!-- SweetAlert2 JS -->
  <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
  
  <script>
    // Scroll Animation
    document.addEventListener('DOMContentLoaded', function() {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animated');
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);

      // Observe all elements with animate-on-scroll class
      document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
      });

      // Image loading animation
      const images = document.querySelectorAll('img');
      images.forEach(img => {
        img.addEventListener('load', function() {
          this.style.opacity = '0';
          this.style.transition = 'opacity 0.5s ease-in';
          setTimeout(() => {
            this.style.opacity = '1';
          }, 100);
        });
      });

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });

      // Parallax effect for header
      window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('.page-heading');
        if (header) {
          header.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
      });

      // Counter animation for views
      const viewsElement = document.querySelector('.info-table span[style*="color: #f35525"]');
      if (viewsElement) {
        const finalValue = parseInt(viewsElement.textContent.trim());
        let currentValue = 0;
        const increment = finalValue / 50;
        const timer = setInterval(() => {
          currentValue += increment;
          if (currentValue >= finalValue) {
            viewsElement.innerHTML = viewsElement.innerHTML.replace(/\d+/, finalValue);
            clearInterval(timer);
          } else {
            viewsElement.innerHTML = viewsElement.innerHTML.replace(/\d+/, Math.floor(currentValue));
          }
        }, 30);
      }

      // Add hover effect to related news cards
      document.querySelectorAll('.item.modern-card').forEach(card => {
        const link = card.querySelector('a');
        if (link) {
          link.addEventListener('mouseenter', function() {
            card.style.transform = 'translateY(-10px) scale(1.02)';
          });
          link.addEventListener('mouseleave', function() {
            card.style.transform = 'translateY(0) scale(1)';
          });
        }
      });

      // Add ripple effect to buttons
      document.querySelectorAll('.modern-btn').forEach(button => {
        button.addEventListener('click', function(e) {
          const ripple = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;
          
          ripple.style.width = ripple.style.height = size + 'px';
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';
          ripple.classList.add('ripple');
          
          this.appendChild(ripple);
          
          setTimeout(() => {
            ripple.remove();
          }, 600);
        });
      });
    });

    // Add CSS for ripple effect
    const style = document.createElement('style');
    style.textContent = `
      .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
      }
      
      @keyframes ripple-animation {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
      
      .modern-card a {
        transition: all 0.3s ease;
      }
      
      .modern-card a:hover {
        color: #f35525 !important;
      }
    `;
    document.head.appendChild(style);

    // Toggle Like Function
    function toggleLike() {
      const btn = document.getElementById('likeBtn');
      const icon = document.getElementById('likeIcon');
      const text = document.getElementById('likeText');
      const count = document.getElementById('likesCountText');
      
      if (!btn) return;
      
      btn.disabled = true;
      
      fetch('{{ route("site.news.like.toggle", $news->slug) }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(response => {
        if (response.status === 401) {
          return response.json().then(data => {
            if (data.requires_login) {
              Swal.fire({
                icon: 'info',
                title: '{{ __("Login Required") }}',
                text: data.message + ' {{ __("Do you want to login now?") }}',
                showCancelButton: true,
                confirmButtonColor: '#f35525',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __("Yes, Login") }}',
                cancelButtonText: '{{ __("Cancel") }}',
                reverseButtons: true
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
                }
              });
              throw new Error('Unauthorized');
            }
            throw new Error(data.message || 'Unauthorized');
          });
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          if (data.liked) {
            btn.style.background = 'linear-gradient(135deg, #f35525 0%, #e04a1f 100%)';
            btn.style.color = '#fff';
            icon.className = 'fa fa-heart';
            text.textContent = '{{ __("Liked") }}';
          } else {
            btn.style.background = 'linear-gradient(135deg, #fff 0%, #f8f9fa 100%)';
            btn.style.color = '#f35525';
            icon.className = 'fa fa-heart-o';
            text.textContent = '{{ __("Like") }}';
          }
          if (count) {
            count.textContent = data.likes_count;
          }
        }
        btn.disabled = false;
      })
      .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        if (error.message !== 'Unauthorized') {
          Swal.fire({
            icon: 'error',
            title: '{{ __("Error") }}',
            text: '{{ __("An error occurred. Please try again.") }}',
            confirmButtonColor: '#f35525',
            confirmButtonText: '{{ __("OK") }}'
          });
        }
      });
    }

    // Character counter for comment textarea
    const commentTextarea = document.getElementById('commentText');
    const commentCharCount = document.getElementById('commentCharCount');
    
    if (commentTextarea && commentCharCount) {
      commentTextarea.addEventListener('input', function() {
        const length = this.value.length;
        const maxLength = 100;
        commentCharCount.textContent = length + ' / ' + maxLength;
        
        // Change color based on length
        if (length < 10) {
          commentCharCount.style.color = '#f35525';
        } else if (length > maxLength * 0.9) {
          commentCharCount.style.color = '#f35525';
        } else {
          commentCharCount.style.color = '#999';
        }
      });
      
      // Initial count
      commentTextarea.dispatchEvent(new Event('input'));
    }

    // Sanitize function for frontend
    function sanitizeInput(text) {
      if (!text) return '';
      
      // Create a temporary div element
      const div = document.createElement('div');
      div.textContent = text;
      
      // Get text content (this removes HTML tags)
      let sanitized = div.textContent || div.innerText || '';
      
      // Remove control characters
      sanitized = sanitized.replace(/[\x00-\x1F\x7F]/g, '');
      
      // Trim whitespace
      sanitized = sanitized.trim();
      
      // Replace multiple spaces with single space
      sanitized = sanitized.replace(/\s+/g, ' ');
      
      return sanitized;
    }

    // Escape HTML function for safe output
    function escapeHtml(text) {
      if (!text) return '';
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    // Submit Comment Function
    function submitComment(event) {
      event.preventDefault();
      
      const form = document.getElementById('commentForm');
      if (!form) return;
      
      const commentTextarea = document.getElementById('commentText');
      if (!commentTextarea) return;
      
      // Sanitize comment input
      const originalValue = commentTextarea.value;
      const sanitizedValue = sanitizeInput(originalValue);
      
      // Update textarea with sanitized value
      commentTextarea.value = sanitizedValue;
      
      // Validate length
      if (sanitizedValue.length < 10) {
        Swal.fire({
          icon: 'warning',
          title: '{{ __("Validation Error") }}',
          text: '{{ __("Comment must be at least 10 characters.") }}',
          confirmButtonColor: '#f35525',
          confirmButtonText: '{{ __("OK") }}'
        }).then(() => {
          commentTextarea.focus();
        });
        return;
      }
      
      if (sanitizedValue.length > 100) {
        Swal.fire({
          icon: 'warning',
          title: '{{ __("Validation Error") }}',
          text: '{{ __("Comment must not exceed 100 characters.") }}',
          confirmButtonColor: '#f35525',
          confirmButtonText: '{{ __("OK") }}'
        }).then(() => {
          commentTextarea.focus();
        });
        return;
      }
      
      const formData = new FormData(form);
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> {{ __("Submitting...") }}';
      
      fetch('{{ route("site.news.comment.store", $news->slug) }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
      })
      .then(response => {
        if (response.status === 401) {
          return response.json().then(data => {
            if (data.requires_login) {
              Swal.fire({
                icon: 'info',
                title: '{{ __("Login Required") }}',
                text: data.message + ' {{ __("Do you want to login now?") }}',
                showCancelButton: true,
                confirmButtonColor: '#f35525',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __("Yes, Login") }}',
                cancelButtonText: '{{ __("Cancel") }}',
                reverseButtons: true
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
                }
              });
              throw new Error('Unauthorized');
            }
            throw new Error(data.message || 'Unauthorized');
          });
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          // Add new comment to list
          const commentsList = document.getElementById('commentsList');
          const emptyMsg = commentsList.querySelector('div[style*="text-align: center"]');
          if (emptyMsg) {
            emptyMsg.remove();
          }
          
          const initial = data.comment.name.charAt(0).toUpperCase();
          const commentHtml = `
            <div style="padding: 20px; background: #fff; border: 1px solid #efefef; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); display: grid; grid-template-columns: auto 1fr; gap: 12px; align-items: start;">
              <div style="width: 44px; height: 44px; border-radius: 12px; background: #fff5f2; border: 1px solid #ffd9ce; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #f35525; font-size: 16px;">
                ${initial}
              </div>
              <div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 6px;">
                  <strong style="color: #1e1e1e; font-size: 16px;">${data.comment.name}</strong>
                  <span style="color: #999; font-size: 12px;">
                    <i class="fa fa-clock-o" style="margin-right: 5px;"></i>${data.comment.created_at}
                  </span>
                </div>
                <p style="margin: 0; color: #4a5568; line-height: 1.7; font-size: 15px;">${escapeHtml(data.comment.comment)}</p>
              </div>
            </div>
          `;
          
          commentsList.insertAdjacentHTML('afterbegin', commentHtml);
          
          // Reset form
          form.reset();
          
          // Reset character counter
          if (commentCharCount) {
            commentCharCount.textContent = '0 / 100';
            commentCharCount.style.color = '#999';
          }
          
          // Update comment count
          const commentCount = document.querySelector('h4 span');
          if (commentCount) {
            const currentCount = parseInt(commentCount.textContent.match(/\d+/)[0]) || 0;
            commentCount.textContent = '(' + (currentCount + 1) + ')';
          }
          
          Swal.fire({
            icon: 'success',
            title: '{{ __("Success!") }}',
            text: data.message,
            confirmButtonColor: '#f35525',
            confirmButtonText: '{{ __("OK") }}',
            timer: 3000,
            timerProgressBar: true
          });
        } else {
          if (data.errors) {
            let errorMsg = '<ul style="text-align: left; margin: 10px 0;">';
            for (let field in data.errors) {
              errorMsg += '<li>' + data.errors[field][0] + '</li>';
            }
            errorMsg += '</ul>';
            Swal.fire({
              icon: 'error',
              title: '{{ __("Validation Error") }}',
              html: errorMsg,
              confirmButtonColor: '#f35525',
              confirmButtonText: '{{ __("OK") }}'
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("Error") }}',
              text: data.message || '{{ __("An error occurred. Please try again.") }}',
              confirmButtonColor: '#f35525',
              confirmButtonText: '{{ __("OK") }}'
            });
          }
        }
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      })
      .catch(error => {
        console.error('Error:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        if (error.message !== 'Unauthorized') {
          Swal.fire({
            icon: 'error',
            title: '{{ __("Error") }}',
            text: '{{ __("An error occurred. Please try again.") }}',
            confirmButtonColor: '#f35525',
            confirmButtonText: '{{ __("OK") }}'
          });
        }
      });
    }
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

