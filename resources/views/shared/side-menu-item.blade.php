<li class="nav-item {{ join(" ", $item['classes']) }}">
  @if (isset($item['children']))
    <a class="nav-link {{ (isset($item['active']) ? ("active") : ("")) }}" href="#">
      <i class="nav-icon fas {{ $item['icon'] }}"></i>
      <p class="ml-1">{{ trans($item['title']) }}</p>
      <i class="right fas fa-angle-left"></i>
    </a>
    <ul class="nav nav-treeview">
      @foreach ($item['children'] as $child)
        @include("shared.side-menu-item", ["item" => $child])
      @endforeach
    </ul>
  @else
    <a
      href="{{ url($item['link']) }}"
      class="nav-link {{ (isset($item['active']) ? ("active") : ("")) }}"
      @if (isset($item['new-tab']))
        target="_blank"
        rel="noopener noreferrer"
      @endif
    >
      <i class="nav-icon {{ ((($item['icon'] == "fa-circle")) ? ("far") : ("fas")) }} {{ $item['icon'] }}"></i>
      <p class="ml-1">{{ trans($item['title']) }}</p>
    </a>
  @endif
</li>

