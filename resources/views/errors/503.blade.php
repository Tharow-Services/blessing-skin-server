@extends("errors.base")
@section('title', "503 Service Unavailable")
@section('message')
  <p>
    {{ trans("errors.exception.detail", ["msg" => (($exception->message) ? ($exception->message) : (trans("errors.http.msg-503")))]) }}
  </p>
@endsection

