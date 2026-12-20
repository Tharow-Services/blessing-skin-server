@extends("skinlib.base")
@section('title')
{{ trans("general.skinlib") }}
@endsection
@section('content')
  <div class="content-wrapper"></div>
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode(["currentUid" => Auth::user()->getAuthIdentifier()]) !!}
  </script>
@endsection

