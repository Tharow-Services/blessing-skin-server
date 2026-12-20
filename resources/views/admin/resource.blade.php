@extends("admin.base")
@section('title')
{{ trans("general.res-options") }}
@endsection
@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="callout callout-warning">
        {{ trans("options.res-warning") }}
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      {!! $forms['resources']->render() !!}
    </div>
    <div class="col-md-6">
      {!! $forms['cache']->render() !!}
    </div>
  </div>
@endsection

