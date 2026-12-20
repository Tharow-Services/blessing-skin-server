@extends("auth.base")
@section('title')
{{ trans("auth.register.title") }}
@endsection
@section('content')
  @foreach ($rows as $row)
    {{ include($row) }}
  @endforeach
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

