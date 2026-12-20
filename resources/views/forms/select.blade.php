<select class="form-control" name="{{ $id }}" {{ (($disabled) ? ("disabled=disabled") : ("")) }}>
  @foreach ($options as $option)
    <option
      value="{{ $option['value'] }}"
      {{ ((($selected == $option['value'])) ? ("selected=selected") : ("")) }}
    >
      {{ $option['name'] }}
    </option>
  @endforeach
</select>

