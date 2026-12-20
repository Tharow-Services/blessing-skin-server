@extends("auth.base")
@section('title')
{{ trans("auth.forgot.title") }}
@endsection
@section('content')
  <p class="login-box-msg">{{ trans("auth.forgot.message") }}</p>
  @if (Session::has("msg"))
    <div class="alert alert-warning">
      {{ Session::pull("msg") }}
    </div>
  @endif
  <main></main>
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

