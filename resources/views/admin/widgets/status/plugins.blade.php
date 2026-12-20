<div class="card card-green">
  <div class="card-header">
    <h3 class="card-title">
      {{ trans("admin.status.plugins", ["amount" => count($plugins)]) }}
    </h3>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <tbody>
        @foreach ($plugins as $plugin)
          <tr>
            <td>{{ $plugin->title }}</td>
            <td>{{ $plugin->version }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

