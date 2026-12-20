@foreach ($items as $item)
  @include("shared.side-menu-item", ["item" => $item])
@endforeach

