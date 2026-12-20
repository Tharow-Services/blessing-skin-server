@extends("user.base")
@section('title')
{{ trans("general.dashboard") }}
@endsection
@section('content')

  @include("shared.grid")

  <div id="modal-score-instruction" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ trans("user.score-intro.title") }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          {!! nl2br($score_intro) !!}
          <hr />
          <div class="row">
            @foreach ($rates as $value)
              <div class="col-md-4">
                <p class="text-center">

                </p>
              </div>
            @endforeach
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-default" data-dismiss="modal">{{ trans("general.close") }}</button>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('before_foot')
  <script id="blessing-extra" type="application/json">
    {!! json_encode($extra) !!}
  </script>
@endsection

