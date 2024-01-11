<select class="form-control" name="action">
    <option class="form-control" value="">{{ __('Select Action') }}</option>
    @foreach ($actions as $act)
        <option class="form-control" {{ $action == $act?'selected':'' }} value="{{ $act }}">{{$act}}</option>
    @endforeach
</select>