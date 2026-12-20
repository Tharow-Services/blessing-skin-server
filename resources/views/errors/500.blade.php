@extends("errors.base")
@section('title', "500 Internal Server Error")
@section('message')
  <p>
      {!! trans("errors.exception.detail", ["msg" => (!blank($exception->getMessage()) ? $exception->getMessage() : (trans("errors.http.msg-404")))]) !!}
  </p>
@endsection

