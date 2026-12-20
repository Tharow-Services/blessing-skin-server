@extends("user.base")
@section('title')
{{ trans("general.my-reports") }}
@endsection
@section('content')
  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>{{ trans("front-end.report.tid") }}</th>
            <th>{{ trans("front-end.report.reason") }}</th>
            <th>{{ trans("front-end.report.status-title") }}</th>
            <th>{{ trans("front-end.report.time") }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($reports as $report)
            <tr>
              <td>
                {{ $report->tid }}&nbsp;
                <a href="{{ route("skinlib.show", ["texture" => $report->tid], false) }}" target="_blank">
                  <i class="fas fa-share"></i>
                </a>
              </td>
              <td>{{ $report->reason }}</td>
              <td>{{ trans("front-end.report.status")[$report->status] }}</td>
              <td>{{ $report->report_at }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      <div class="float-right">
        {!! $reports['links'] !!}
      </div>
    </div>
  </div>
@endsection

