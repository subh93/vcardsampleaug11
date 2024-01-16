@php
$profile = App\Models\User::where('id',auth()->user()->id)->first();
$media_base_url = config('constants.media_base_url');
$session = session('group_id');
$desigination = App\Models\Desigination::select('desigination')->where('user_id', auth()->user()->id)->where('group_id', $session)->first();
$pro = App\Models\ProfileGroup::where('id',$session)->first();

$temp = App\Models\Template::select('template')->where('id',$pro->temp_id)->first();
$comp = App\Models\CompanyAssignUser::where('user_id', auth()->user()->id)->pluck('company_id');
$company = App\Models\Company::whereIn('id', $comp)->get();
@endphp


@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="div profile">
    <div style="display: flex;float: right;">
        <span onclick="editfunction()"> <i id="edit" class="fas fa-edit"></i></span>

    </div>

    <div class="row mb-3 mt-2">
        <div class="col-12">
            <img src="{{!empty($profile->image) ? $media_base_url.$profile->image : asset('user.png') }}" class="img-fluid img-thumbnail" style="height: 150px; width:150px; border-radius:50%">
        </div>
    </div>
    <hr>
    <div class="row mt-3" style="justify-content: space-between;">
        <div class="col-4 text-left">Name</div>
        <div class="col-8 text-left">{{ucwords($profile->name??"")}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Email</div>
        <div class="col-8 text-left">{{$profile->email??""}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Phone</div>
        <div class="col-8 text-left">{{$profile->phone_number??""}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Designation</div>
        <div class="col-8 text-left">{{ucwords($desigination->desigination??"")}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Profile Name</div>
        <div class="col-8 text-left">{{ucwords($pro->profile_name ??"")}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Template</div>
        <div class="col-4 text-left" id="temp">{{ucwords($temp->template ??"")}}</div>
        <div class="col-4 text-left">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                Change
            </button>
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Select Template</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1" alt="" style="width:100%; height:200px;" id="" data-toggle="modal" data-target="#myModal" />
                                                </div>
                                                <div class="card-footer">
                                                    <div style="text-align: center;">
                                                        <input type="radio" class="template-radio" id="template1" name="template" value="basic" {{ ($temp->template =="basic") ? "checked" : "" }} data-modal-target="#myModal">
                                                        <label for="template1">
                                                            <h5>Basic</h5>
                                                        </label><br>
                                                    </div>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <img src="{{ asset('img/templete/customized-field.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal1" id="" />
                                                </div>
                                                <div class="card-footer">
                                                    <div style="text-align: center;">
                                                        <input type="radio" class="template-radio" id="template2" name="template" value="customized-field" {{ ($temp->template =="customized-field") ? "checked" : "" }} data-modal-target="#myModal1">
                                                        <label for="template2">
                                                            <h5>Basic Customized-field</h5>
                                                        </label><br>
                                                    </div>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <img src="{{ asset('img/templete/customized-field.png') }}" class="img-fluid img-thumbnail mt-1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <img src="{{ asset('img/templete/template.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal2" id="" />
                                                </div>
                                                <div class="card-footer">
                                                    <div style="text-align: center;">
                                                        <input type="radio" class="template-radio" id="template3" name="template" value="create-template" {{ ($temp->template =="create-template") ? "checked" : "" }} data-modal-target="#myModal2">
                                                        <label for="template3">
                                                            <h5>Create Template</h5>
                                                        </label><br>
                                                    </div>
                                                </div>
                                                <!-- Modal -->
                                                <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <img src="{{ asset('img/templete/template.png') }}" class="img-fluid img-thumbnail mt-1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--end model-->
        </div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Url Name</div>
        <div class="col-8 text-left">{{ucwords($pro->profile_slug ??"")}}</div>
    </div>
    <hr>
    <div class="row" style="justify-content: space-between;">
        <div class="col-4 text-left">Status</div>
        <div class="col-8 text-left"> @if ($pro->status == 1)
            <span class="badge badge-success">Active</span>
            @else
            <span class="badge badge-danger">Inactive</span>
            @endif
        </div>
    </div>
    <hr>

</div>
<div class="div edit" style="display: none;">
    <form action="{{ route('update.user') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row mb-3 mt-2">
            <div class="col-12">
                <label for="file-ip-1"><img id="file-ip-1-preview" class="img-fluid img-thumbnail" src="{{!empty($profile->image) ? $media_base_url.$profile->image : asset('user.png') }}" alt="" style="height: 150px; width:150px; border-radius:50%"></label>
                <input type="file" id="file-ip-1" class="editimage" name="image" accept="image/*" onchange="showPreview(event);">
            </div>
        </div>
        <hr>

        <div class="row text-left mt-3">
            <div class="col-4">Name</div>
            <input type="text" name="name" id="name" placeholder="Name" value="{{old('name')?? $profile->name??""}}" class="form-control col-8">
        </div>
        <hr>
        <div class="row text-left">
            <div class="col-4">Email</div>
            <input type="text" name="email" id="email" placeholder="Email" value="{{old('email')??$profile->email??""}}" class="form-control col-8">
        </div>
        <hr>
        <div class="row text-left">
            <div class="col-4">Phone</div>
            <input type="tel" name="phone" id="phone" placeholder="Phone" value="{{old('phone')??$profile->phone_number??""}}" class="form-control col-8">
        </div>
        <hr>
        <div class="row text-left">
            <div class="col-4">Designation</div>
            <input type="text" name="designation" id="designation" placeholder="Designation" value="{{old('designation')??$desigination->desigination??""}}" class="form-control col-8">

        </div>
        <input type="hidden" name="profileId" value="{{$profile->id??""}}">
        <hr>
        <div class="row text-left">
            <div class="col-4">Profile Name</div>
            <input type="text" name="profile_name" id="name" placeholder="Name" value="{{ old('profile_name') ?? $pro->profile_name }}" class="form-control col-8">
        </div>
        <hr>
        <div class="row text-left mt-3">
            <div class="col-4">Url Name</div>
            <input type="text" name="profile_slug" id="name" placeholder="URL Name" value="{{old('profile_slug')?? $pro->profile_slug??""}}" class="form-control col-8">
            @error('profile_slug')
    <div class="error">{{ $errors->first('profile_slug')}}</div>
@enderror
        </div>
        <hr>
        <div class="row text-left">
            <div class="col-5 mb-1">Select Company </div>
            <select name='company_id[]' id="company" class="form-control col-8  select2" multiple>
                <option value="">Select Company</option>
                @foreach($company as $comp)
                <option value="{{$comp->id}}" {{in_array($comp->id,explode(',',$pro->company_id))?"selected":""}}>{{$comp->name}}</option>
                @endforeach
            </select>
        </div>
        <hr>
        <div class="row text-left">
            <div class="col-4">Status</div>
            <select name="status" id="status" class="form-control col-8">
                <option value="">Select Status</option>
                <option value="1" {{ $pro->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="2" {{ $pro->status == 2 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <hr>
        <div style="display: flex;float: right;">
            <button class="mt-2 btn btn-primary">submit</button>
        </div>
    </form>
</div>
<script>
    function editfunction() {
        $(".profile").hide();
        $(".edit").css("display", "block");
        $(".editimage").hide();
    }

    function showPreview(event) {
        if (event.target.files.length > 0) {
            var src = URL.createObjectURL(event.target.files[0]);
            var preview = document.getElementById("file-ip-1-preview");
            preview.src = src;
            preview.style.display = "block";

        }
    }
</script>