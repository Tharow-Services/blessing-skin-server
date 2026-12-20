@extends("errors.base")
@section('title', "403 Forbidden")
@section('message')
  <p>
    {{ trans("errors.exception.detail", ["msg" => (($exception->message) ? ($exception->message) : (trans("errors.http.msg-403")))]) }}
  </p>
@endsection

