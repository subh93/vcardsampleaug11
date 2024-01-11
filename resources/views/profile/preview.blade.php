@php

$comp = session('group_id');
@endphp
<div style="display: flex; justify-content:space-between; align-items:center">
    <h4 class="btn  btn-dark">Live Preview</h4>
    <span style="cursor: pointer;" title="Preview">
        <a href="{{ route('visiting.card', ['id'=>Auth::user()->id,'groupid' => $comp,'name'=>$user->slug]) }}" target="_blank" class="btn  btn-dark"><i class="fa fa-eye"></i> Visiting Card</a>
    </span>
</div>
<div class="card">
    <div class="card-header">
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
            </button>
        </div>
        @if(!empty($comp))
        <div class="card-body">
            <iframe src="{{ route('visiting.card', ['id' => $user->id,'groupid'=>$comp,'name' => $user->slug,'preview'=>'prev']) }}" width="100%" height="700" frameborder="0" allowfullscreen></iframe>
        </div>
        @endif
    </div>
</div>