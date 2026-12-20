<div class="card card-info">
  <div class="card-header">
    <h3 class="card-title">{{ trans("admin.status.info") }}</h3>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <tbody>
        @foreach ($detail as $category => $info)
          <tr>
            <th colspan="2">{{ trans((("admin.status." . $category) . ".name")) }}</th>
          </tr>
          @foreach ($info as $key => $value)
            <tr>
              <td>{{ trans(((("admin.status." . $category) . ".") . $key)) }}</td>
              <td>{{ $value }}</td>
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>
  </div>
</div>

