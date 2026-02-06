{{-- Language Switcher Component --}}
<li class="language-switcher">
  <div class="language-switcher-wrapper">
    <a href="{{ route('site.lang.switch', ['locale' => 'en']) }}" 
       class="{{ app()->getLocale() === 'en' ? 'active' : '' }}"
       onclick="event.preventDefault(); window.location.href='{{ route('site.lang.switch', ['locale' => 'en']) }}';">
      EN
    </a>
    <span>|</span>
    <a href="{{ route('site.lang.switch', ['locale' => 'id']) }}" 
       class="{{ app()->getLocale() === 'id' ? 'active' : '' }}"
       onclick="event.preventDefault(); window.location.href='{{ route('site.lang.switch', ['locale' => 'id']) }}';">
      ID
    </a>
  </div>
</li>



