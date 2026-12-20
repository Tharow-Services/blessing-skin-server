@extends("errors.base")
@section('title')
{{ trans("errors.general.title") }}
@endsection
@section('message')
  <p>{{ trans("errors.exception.code", ["code" => $code]) }}</p>
  <p>{{ nl2br(escape(trans("errors.exception.detail", ["msg" => $message]), "html", null, true)) }}</p>
@endsection

