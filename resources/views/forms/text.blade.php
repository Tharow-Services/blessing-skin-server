<input
  type="text"
  class="form-control"
  name="{{ $id }}"
{{ (isset($disabled) ? ("disabled=disabled") : ("")) }}
value="{{ $value }}"
placeholder="{{ $placeholder }}"
>

