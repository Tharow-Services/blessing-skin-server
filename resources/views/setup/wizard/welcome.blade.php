@extends("setup.base")
@section('subtitle')
{{ trans("setup.wizard.welcome.title") }}
@endsection
@section('content')
  <p>{{ trans("setup.wizard.welcome.text", ["version" => config("app.version")]) }}</p>
  <p class="step">
    <a href="{{ url("setup/database") }}" class="btn btn-primary">
      {{ trans("setup.wizard.welcome.button") }}
    </a>
  </p>
@endsection

