@extends("skinlib.base")
@section('title')
{{ $texture->name }}
@endsection
@section('content')
  <div class="content-wrapper">
    <div class="container">
      <div class="content-header">
        <div class="container-fluid">
          <div class="d-flex justify-content-between flex-wrap">
            <div>
              <h1 class="m-0">{{ trans("skinlib.show.title") }}</h1>
            </div>
            <div>
              <div class="breadcrumb"></div>
            </div>
          </div>
        </div>
      </div>

      <section class="content">
        <div class="container-fluid">
          @include("shared.grid")
        </div>
      </section>
    </div>
  </div>

  <div id="modals"></div>
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

