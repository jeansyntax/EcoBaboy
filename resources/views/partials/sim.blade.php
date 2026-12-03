<div id="simroot" data-l="{{ $l }}" data-w="{{ $w }}" data-stage="{{ $stage }}" data-space="{{ $space }}" data-count="{{ $count }}" data-reset="{{ $reset ?? $count }}" data-standards="{{ json_encode($standards) }}">
  <div class="simview" id="simview"></div>
  <div class="simstats">
    <div><b id="sArea">-</b><span>Pen floor area</span></div>
    <div><b id="sCount">-</b><span>Pigs in pen</span></div>
    <div><b id="sPer">-</b><span>Space per pig</span></div>
    <div><b id="sCap">-</b><span>Max recommended</span></div>
    <div><b><span id="sStatus" class="badge">-</span></b><span>Fit status</span></div>
    <div><b id="sMove" style="font-size:14px">-</b><span>How they move</span></div>
  </div>
</div>
@push('scripts')
<script src="{{ asset('vendor/three.min.js') }}"></script>
<script src="{{ asset('js/pen-sim.js') }}?v={{ @filemtime(public_path('js/pen-sim.js')) }}"></script>
<script src="{{ asset('js/sim-ui.js') }}?v={{ @filemtime(public_path('js/sim-ui.js')) }}"></script>
@endpush
