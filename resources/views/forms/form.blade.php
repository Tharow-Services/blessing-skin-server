<div class="card card-{{ $type }}">
  <div class="card-header">
    <h3 class="card-title">{{ $title }} {!! $hint !!}</h3>
  </div>
  <form method="post">
    {{ csrf_field() }}
    <input type="hidden" name="option" value="{{ $id }}">
    <div class="card-body">
      @foreach ($messages as $message)
        <div class="callout callout-{{ $message['type'] }}">
          {!! $message['content'] !!}
        </div>
      @endforeach

      @foreach ($alerts as $alert)
        <div class="alert alert-{{ $alert['type'] }}">
          @if (($alert['type'] == "success"))
            <i class="fas fa-check icon"></i>
          @elseif (($alert['type'] == "info"))
            <i class="fas fa-info icon"></i>
          @elseif (($alert['type'] == "warning"))
            <i class="fas fa-exclamation-triangle icon"></i>
          @elseif (($alert['type'] == "danger"))
            <i class="fas fa-times-circle icon"></i>
          @endif
          <span>{{ $alert['content'] }}</span>
        </div>
      @endforeach

      @if ($renderWithoutTable)
        @foreach ($items as $item)

          {!! $item->render() !!}
          @if ($item->description)
            <p class="description">{!! $item->description !!}</p>
          @endif
        @endforeach
      @else
        <div class="container-fluid">
          @foreach ($items as $item)
            <div class="row {{ ((($loop->iteration == 1)) ? ("mb-3") : (((($loop->iteration == $loop->count)) ? ("mt-3") : ("my-3")))) }}">
              @if (!$renderInputTagsOnly)
                <div class="col-sm-4">
                  {{ $item->name }} {!! $item->hint !!}
                </div>
              @endif
              <div class="col-sm-{{ (($renderInputTagsOnly) ? ("12") : ("8")) }}">
                {!! $item->render() !!}
                @if ($item->description)
                  <p class="description">{!! $item->description !!}</p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
    <div class="card-footer">
      @foreach ($buttons as $button)
        @if ($button['href'])
          <a href="{{ $button['href'] }}" class="{{ join(" ", $button['class']) }}">
            {!! $button['text'] !!}
          </a>
        @else
          <button
            type="{{ $button['type'] }}"
            name="{{ $button['name'] }}"
            class="{{ join(" ", $button['class']) }}"
          >
            {!! $button['text'] !!}
          </button>
        @endif
      @endforeach
    </div>
  </form>
</div>

