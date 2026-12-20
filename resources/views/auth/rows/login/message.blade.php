@if (Session::has("msg"))
  <div class="alert alert-warning">
    {{ Session::pull("msg") }}
  </div>
@endif

