@extends("errors.base")
@section('title', "500 Internal Server Error")
@section('message')
  <p>
    {{ trans("errors.exception.detail", ["msg" => (($exception->message) ? ($exception->message) : (trans("errors.http.msg-500")))]) }}
  </p>
@endsection

