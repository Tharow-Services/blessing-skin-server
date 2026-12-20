@extends("auth.base")
@section('title')
{{ trans("auth.reset.title") }}
@endsection
@section('content')
  <p class="login-box-msg">
    {{ trans("auth.reset.message", ["username" => $user->nickname]) }}
  </p>
  <main></main>
@endsection

