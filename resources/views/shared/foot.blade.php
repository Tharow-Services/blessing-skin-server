<script src="{{ $i18n }}" crossorigin="anonymous"></script>
@include("assets.app")
@foreach ($scripts as $script)
{{ "  <script" }}@foreach ($script as $value)
 {{ $attribute }}="{{ $value }}"@endforeach
></script>
@endforeach
@if ($inline_js)
  <script>
    {!! strip_tags($inline_js, "<div><span><ul><li><p><a><img><i>") !!}
  </script>
@endif
{!! join("", $extra_foot) !!}

