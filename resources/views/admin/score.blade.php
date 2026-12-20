@extends("admin.base")
@section('title')
{{ trans("general.score-options") }}
@endsection
@section('content')
  <div class="row">
    <div class="col-md-6">
      {!! $forms['rate']->render() !!}
      {!! $forms['report']->render() !!}
    </div>
    <div class="col-md-6">
      {!! $forms['sign']->render() !!}
      {!! $forms['sharing']->render() !!}
    </div>
  </div>
@endsection

