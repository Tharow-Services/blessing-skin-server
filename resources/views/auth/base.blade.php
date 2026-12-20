<!DOCTYPE html>
<html lang="{{ $locale }}">
  <head>
    {{ include("shared.head") }}
    <title>@section('title')
@show
 - {{ $site_name }}</title>
  </head>

  <body class="hold-transition login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="{{ url("/") }}">{{ $site_name }}</a>
      </div>

      <div class="card">
        <div class="card-body login-card-body">
          @section('content')
@show
        </div>
      </div>
    </div>

    @section('before_foot')
@show
    {{ include("shared.foot") }}
  </body>
</html>

