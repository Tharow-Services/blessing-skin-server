<li class="nav-item dropdown user-menu">
  <a href="#" class="nav-link d-flex align-items-center" data-toggle="dropdown">
    <picture>
      <source srcset="{{ $avatar }}" type="image/webp">
      <img src="{{ $avatar_png }}" class="bs-avatar mr-2" alt="User Image">
    </picture>
    <span class="d-none d-md-inline d-sm-block" data-mark="nickname">
      {{ ($user->nickname ?? $user->email) }}
    </span>
  </a>

  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
    @foreach ($menu as $item)
      @if (($item['link'] == "#divider"))
        <div class="dropdown-divider"></div>
      @else
        <a class="dropdown-item" href="{{ $item['link'] }}">{{ $item['label'] }}</a>
      @endif
    @endforeach
    <div class="dropdown-divider"></div>
    {% if user.email =="SuperAdmin@localhost" %}
    <a class="dropdown-item" href="#" id="logout-button">
      {{ trans("general.logout") }}
    </a>
    {% endif %}
  </div>
</li>

