<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/css/poppins-fonts.css') }}" rel="stylesheet">

    <title>Villa Agency - Contact Page</title>
    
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
        .contact-page .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 25px;
        }
        .section-heading h2 {
          font-size: 22px;
        }
        .item.phone,
        .item.email {
          margin-bottom: 20px;
          padding: 15px;
        }
        .item img {
          max-width: 40px !important;
        }
        .item h6 {
          font-size: 14px;
        }
        #contact-form input,
        #contact-form textarea {
          font-size: 14px;
          padding: 10px;
        }
        #contact-form label {
          font-size: 13px;
        }
        #map {
          margin-top: 25px;
        }
        #map iframe {
          height: 300px !important;
        }
        .g-recaptcha {
          transform: scale(0.85);
          transform-origin: 0 0;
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
        .contact-page .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 30px;
        }
        .section-heading h2 {
          font-size: 26px;
        }
        .item.phone,
        .item.email {
          padding: 18px;
        }
        .item img {
          max-width: 45px !important;
        }
        #contact-form input,
        #contact-form textarea {
          font-size: 15px;
        }
        #map iframe {
          height: 350px !important;
        }
        .g-recaptcha {
          transform: scale(0.9);
          transform-origin: 0 0;
        }
      }

      /* Extra small devices (481px-575.98px) */
      @media (min-width: 481px) and (max-width: 575.98px) {
        .page-heading h3 {
          font-size: 32px;
        }
        .contact-page .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 30px;
        }
        .section-heading h2 {
          font-size: 28px;
        }
        .item.phone,
        .item.email {
          padding: 20px;
        }
        #contact-form input,
        #contact-form textarea {
          font-size: 15px;
          padding: 12px;
        }
        #map iframe {
          height: 400px !important;
        }
        .g-recaptcha {
          transform: scale(0.95);
          transform-origin: 0 0;
        }
      }

      /* Small devices (576px-767.98px) */
      @media (min-width: 576px) and (max-width: 767.98px) {
        .page-heading {
          padding: 80px 0;
        }
        .contact-page .col-lg-6 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-bottom: 35px;
        }
        .section-heading h2 {
          font-size: 30px;
        }
        .item.phone,
        .item.email {
          padding: 22px;
        }
        #contact-form fieldset {
          margin-bottom: 20px;
        }
        #map {
          margin-top: 30px;
        }
        #map iframe {
          height: 450px !important;
        }
        .g-recaptcha {
          transform: scale(1);
          transform-origin: 0 0;
        }
      }

      /* Medium devices (768px-991.98px) */
      @media (min-width: 768px) and (max-width: 991.98px) {
        .page-heading {
          padding: 100px 0;
        }
        .contact-page .col-lg-6 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        .contact-page .col-lg-12 {
          flex: 0 0 100%;
          max-width: 100%;
          margin-top: 30px;
        }
        #map iframe {
          height: 500px !important;
        }
      }

      /* Large devices (992px-1199.98px) */
      @media (min-width: 992px) and (max-width: 1199.98px) {
        .container {
          max-width: 960px;
        }
        .contact-page .col-lg-6 {
          flex: 0 0 50%;
          max-width: 50%;
        }
        #map iframe {
          height: 500px !important;
        }
      }

      /* Extra large devices (1200px-1399.98px) */
      @media (min-width: 1200px) and (max-width: 1399.98px) {
        .container {
          max-width: 1140px;
        }
        #map iframe {
          height: 500px !important;
        }
      }

      /* Extra extra large devices (≥1400px) */
      @media (min-width: 1400px) {
        .container {
          max-width: 1320px;
        }
        #map iframe {
          height: 500px !important;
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
                          <a href="{{ $item['url'] ?? '#' }}" class="{{ request()->is(trim($item['url'] ?? '', '/')) || (request()->is('/contact') && ($item['url'] ?? '') === '/contact') ? 'active' : '' }}">
                            {{ $item['label'] ?? '' }}
                          </a>
                        </li>
                      @empty
                        <li><a href="{{ route('site.home') }}">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('site.properties.index') }}">{{ __('Properties') }}</a></li>
                        <li><a href="{{ route('site.properties.details') }}">{{ __('Property Details') }}</a></li>
                        <li><a href="{{ route('site.contact') }}" class="active">{{ __('Contact Us') }}</a></li>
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

  <div class="page-heading header-text" @if($contactSetting && $contactSetting->contact_background_image) style="background-image: url('{{ $resolveStorageUrl($contactSetting->contact_background_image, asset('assets/images/page-heading-bg.jpg')) }}'); background-size: cover; background-position: center; position: relative;" @endif>
    <div class="container" style="position: relative; z-index: 2;">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="{{ route('site.home') }}">{{ __('Home') }}</a>  /  {{ __('Contact Us') }}</span>
          <h3>{{ __('Contact Us') }}</h3>
        </div>
      </div>
    </div>
    @if($contactSetting && $contactSetting->contact_background_image)
      <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.3); z-index: 1;"></div>
    @endif
  </div>

  <div class="contact-page section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <h6>{{ $contactSetting ? $contactSetting->getLocalizedText('contact_badge', __('| Contact Us')) : __('| Contact Us') }}</h6>
            <h2>{{ $contactSetting ? $contactSetting->getLocalizedText('contact_title', __('Get In Touch With Our Agents')) : __('Get In Touch With Our Agents') }}</h2>
          </div>
          @if($contactSetting && $contactSetting->getLocalizedText('contact_description'))
            <p>{{ $contactSetting->getLocalizedText('contact_description') }}</p>
          @else
            <p>{{ __('When you really need to download free CSS templates, please remember our website TemplateMo. Also, tell your friends about our website. Thank you for visiting. There is a variety of Bootstrap HTML CSS templates on our website. If you need more information, please contact us.') }}</p>
          @endif
          <div class="row">
            <div class="col-lg-12">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>{{ $contactSetting && $contactSetting->contact_phone ? $contactSetting->contact_phone : '010-020-0340' }}<br><span>{{ __('Phone Number') }}</span></h6>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>{{ $contactSetting && $contactSetting->contact_email ? $contactSetting->contact_email : 'info@villa.co' }}<br><span>{{ __('Business Email') }}</span></h6>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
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
        <div class="col-lg-12">
          <div id="map">
            @if($contactSetting && $contactSetting->contact_maps_embed_url)
              <iframe src="{{ $contactSetting->contact_maps_embed_url }}" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
            @else
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
            @endif
          </div>
        </div>
      </div>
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

  <!-- Google reCAPTCHA Script -->
  @if(!empty($recaptchaSiteKey))
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif

  <!-- SweetAlert2 JS -->
  <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  
  <!-- Form Validation Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Translation strings
      const translations = {
        nameRequired: '{{ __("Name is required.") }}',
        emailRequired: '{{ __("Email is required.") }}',
        emailInvalid: '{{ __("Invalid email format.") }}',
        messageRequired: '{{ __("Message is required.") }}',
        recaptchaRequired: '{{ __("Please verify that you are not a robot.") }}',
        sending: '{{ __("Sending...") }}'
      };

      // Check if reCAPTCHA is enabledtop
      const recaptchaEnabled = {{ !empty($recaptchaSiteKey) ? 'true' : 'false' }};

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
  <script src="assets/js/counter.js"></script>
  <script src="assets/js/custom.js"></script>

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
