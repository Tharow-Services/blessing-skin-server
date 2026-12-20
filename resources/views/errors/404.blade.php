@extends("errors.base")
@section('title', "404 Not Found")
@section('message')
  <p>
    {{ trans("errors.exception.detail", ["msg" => (($exception->message) ? ($exception->message) : (trans("errors.http.msg-404")))]) }}
  </p>
@endsection

