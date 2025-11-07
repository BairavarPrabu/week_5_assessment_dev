@foreach (['success','error','warning','info'] as $msg)
  @if(session($msg))
    <div class="alert alert-{{ $msg === 'error' ? 'danger' : $msg }} mb-3">
      {{ session($msg) }}
    </div>
  @endif
@endforeach
