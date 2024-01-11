@extends('backend::layouts.master')


@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Add New Product</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('products.index')}}">Products</a></li>
                    <li class="breadcrumb-item active">Add New Product</li>
                </ol>
            </div>
        </div>
    </div>
</section>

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

<section class="content">
    <div class="card p-3">
        <form action="{{ route('product_import') }}" class="p-2" method="post" enctype="multipart/form-data">
            @csrf
            <h2>Upload Excel File Here</h2>
            <input type="file" name="file" accept="" class="form-control col">
            <input class="btn btn-success m-1" type="submit" value="Import">
        </form>
    </div>
</section>
@endsection
