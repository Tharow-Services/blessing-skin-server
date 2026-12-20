@extends("admin.base")
@section('title')
{{ trans("general.user-manage") }}
@endsection
@section('before_foot')
  @php
$extra = ["currentUser" => Auth::user()];
@endphp
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

