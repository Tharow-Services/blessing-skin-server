@extends("admin.base")
@section('title')
{{ trans("general.options") }}
@endsection
@section('content')
  <div class="row">
    <div class="col-md-6">
      {!! $forms['general']->render() !!}
    </div>
    <div class="col-md-6">
      {!! $forms['announ']->render() !!}
      {!! $forms['meta']->render() !!}
      {!! $forms['recaptcha']->render() !!}
    </div>
  </div>
@endsection

