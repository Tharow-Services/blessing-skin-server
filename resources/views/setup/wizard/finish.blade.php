@extends("setup.base")
@section('subtitle')
{{ trans("setup.wizard.finish.title") }}
@endsection
@section('content')
  <p>{{ trans("setup.wizard.finish.text") }}</p>
  <p>
    <a href="{{ url("/") }}" class="btn btn-primary">
      {{ trans("general.index") }}
    </a>
  </p>
@endsection

