@extends("errors.base")
@section('title')
{{ trans("errors.general.title") }}
@endsection
@section('message')
  <p>{{ $message }}</p>
  <p>{{ nl2br(escape(trans("errors.exception.message"), "html", null, true)) }}</p>
@endsection

