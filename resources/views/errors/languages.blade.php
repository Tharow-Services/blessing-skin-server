<div class="text-right m-2 p-2">
  @foreach ($langs as $lang)
    <a href="{{ $lang['url'] }}"
      class="mx-2 p-1 label {{ ((($lang['name'] == $current)) ? ("label-primary") : ("label-secondary")) }}"
    >{{ $lang['name'] }}</a>
  @endforeach
</div>

