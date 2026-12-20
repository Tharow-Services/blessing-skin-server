<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="{{ $theme_color }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<meta name="description" content="{{ $seo['description'] }}">
{!! strip_tags($seo['extra'], "<meta>") !!}
@if ($custom_cdn_host)
  <link rel="preconnect" href="{{ $custom_cdn_host }}" id="cdn-host" crossorigin>
@endif
<script>window.blessing = {!! json_encode($blessing) !!}</script>
@include("assets.style")
@foreach ($links as $link)
{{ "  <link" }}@foreach ($link as $value)
 {{ $attribute }}="{!! $value !!}"@endforeach
>
@endforeach
<link rel="shortcut icon" href="{{ $favicon }}">
<link rel="icon" type="image/png" href="{{ $favicon }}" sizes="192x192">
<link rel="apple-touch-icon" href="{{ $favicon }}" sizes="180x180">
@if ($inline_css)
  <style>{!! strip_tags($inline_css) !!}</style>
@endif
{!! join("", $extra_head) !!}

