@extends("setup.base")
@section('subtitle')
{{ trans("setup.locked.title") }}
@endsection
@section('content')
  <p>{{ trans("setup.locked.text") }}</p>
  <p>
    <a href="{{ url("/") }}" class="btn btn-primary">
      {{ trans("setup.locked.button") }}
    </a>
  </p>
@endsection

