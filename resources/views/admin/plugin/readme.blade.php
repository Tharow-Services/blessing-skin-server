@extends("admin.base")
@section('title')
{{ $title }}
@endsection
@section('content')
  <div class="card card-secondary">
    <div class="card-header">
      <h3 class="card-title">{{ trans("admin.plugins.readme") }}</h3>
    </div>
    <div class="card-body">{!! $content !!}</div>
    <div class="card-footer">
      <button class="btn bg-primary" onclick="history.back()">
        {{ trans("general.back") }}
      </button>
    </div>
  </div>
@endsection

