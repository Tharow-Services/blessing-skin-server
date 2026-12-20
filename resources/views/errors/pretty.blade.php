@extends("errors.base")
@section('title')
{{ trans("errors.general.title") }}
@endsection
@section('message')
  <p>{{ trans("errors.exception.code", ["code" => $code]) }}</p>
  <p>{{ nl2br(trans("errors.exception.detail", ["msg" => $message])) }}</p>
@endsection

