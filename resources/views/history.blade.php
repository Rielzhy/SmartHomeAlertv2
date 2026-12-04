@extends('layouts.app')
@section('title', 'Riwayat')

@section('top')
<section class="band">
  <div class="in">
    <h1>Riwayat</h1>
    <p>Kejadian sebelumnya.</p>
    <div class="status"><x-icon n="check"/><span>{{ $monthCount }} kejadian bulan ini</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet">
  <div class="panel">
    @php($tz = config('app.display_timezone'))
    @forelse ($alerts as $alert)
      @php($at = $alert->created_at->copy()->timezone($tz))
      <div class="item">
        <span class="ico {{ $alert->status === 'active' ? 'bad' : ($alert->type === 'fire' ? 'ok' : 'warn') }}"><x-icon :n="$alert->type === 'fire' && $alert->status !== 'active' ? 'thermo' : 'warn'"/></span>
        <div>
          <b>{{ $alert->title() }} di {{ $alert->device->location }}</b>
          <small>{{ $alert->detail() }} · {{ $alert->statusLabel() }}</small>
        </div>
        <span class="time">{{ $at->format('d/m/Y H.i') }}</span>
      </div>
    @empty
      <p class="mute">Belum ada kejadian.</p>
    @endforelse

    <div class="pager">
      @if ($alerts->previousPageUrl())<a class="btn ghost sm" href="{{ $alerts->previousPageUrl() }}">Lebih baru</a>@endif
      @if ($alerts->nextPageUrl())<a class="btn ghost sm" href="{{ $alerts->nextPageUrl() }}">Lebih lama</a>@endif
    </div>
  </div>
</div>
@endsection
