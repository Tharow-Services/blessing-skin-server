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
    @include("assets.spectre")

  </head>

  <body class="bg-gray">
    @include("errors.languages")
    <div class="hero d-flex">
      <div class="hero-body text-center">
        <h1><a class="text-primary" href="{{ url("/") }}">{{ $site_name }}</a></h1>
        <div class="divider"></div>
        <h3 style="margin-top: 15vh;">@section('subtitle')
@show
</h3>
        @section('message')
@show
        <div class="divider"></div>
        @if (Auth::user()->isAdmin())
          <a class="btn btn-link" href="https://wiki.blessingskin.com/bs-server/faq.html" target="_blank">FAQ</a>
        @endif
      </div>
    </div>
  </body>
</html>

