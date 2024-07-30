<!-- Cover Images -->
<header class="cover-img-sec">
    @if (!empty($visibility) && $visibility->logo_visibility == 1 && !empty($home))
    <img src="{{$media_base_url . $home->banner ?? ''}}" alt="Cover Image" class="cover-img">
    @else

    <div style="margin-top: 250px"></div>
    @endif
    <div class="container absolute-container">
        <div class="overlay-content">
            <div class="title-wrap">
                <h1>{{ucwords($user_2->name) ??''}}</h1>
                @if (!empty($visibility) && $visibility->desigination_visibility == 1)
                @if(!empty($desigination->desigination))
                <h2>( {{ucwords($desigination->desigination) ??''}} )</h2>
                @endif
                @endif
            </div>
            <div class="autho-thumb">
                <img src="{{$media_base_url.$user_2->image??""}}" alt="" style="width: 100%;height:100%">
            </div>
        </div>
    </div>
</header>
<!-- Cover Images -->
