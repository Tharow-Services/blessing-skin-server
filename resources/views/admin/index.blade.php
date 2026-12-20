@extends("admin.base")
@section('title')
{{ trans("general.dashboard") }}
@endsection
@section('content')
  @include("shared.grid")
@endsection

