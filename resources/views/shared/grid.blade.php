@foreach ($grid['widgets'] as $row)
  <div class="row">
    @php
$layout = $grid['layout'][$loop->index];
@endphp
    @foreach ($row as $col)
      <div class="col-{{ $layout[$loop->index] }}">
        @foreach ($col as $widget)
           @include($widget)
        @endforeach
      </div>
    @endforeach
  </div>
@endforeach

