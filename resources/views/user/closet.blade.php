@extends("user.base")
@section('title')
{{ trans("general.my-closet") }}
@endsection
@section('content')
    @include("shared.grid")

  <div id="modals"></div>
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

