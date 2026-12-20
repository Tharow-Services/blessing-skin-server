<!DOCTYPE html>
<html lang="{{ $locale }}">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="robots" content="noindex,nofollow">
    <title>@section('title')
@show
 - {{ $site_name }}</title>
    {{ include("assets.spectre", true) }}
    @foreach ($styles as $style)
      <link rel="stylesheet" href="{{ $style }}">
    @endforeach
  </head>

  <body class="bg-gray">
    {{ include("errors.languages") }}
    <div class="hero d-flex">
      <div class="hero-body text-center">
        <h1><a class="text-primary" href="{{ url("/") }}">{{ $site_name }}</a></h1>
        <div class="divider"></div>
        <h3 style="margin-top: 15vh;">@section('subtitle')
"title"
@show
</h3>
        @section('message')
@show
        <div class="divider"></div>
        @if (auth_user()->admin)
          <a class="btn btn-link" href="https://blessing.netlify.com/faq.html" target="_blank">FAQ</a>
        @endif
      </div>
    </div>
    @foreach ($scripts as $script)
      <script src="{{ $script }}"></script>
    @endforeach
  </body>
</html>

