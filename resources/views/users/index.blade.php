@extends('layouts.master')


@section('content')
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Users</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
          <li class="breadcrumb-item active">Users</li>
        </ol>
      </div>
    </div>
  </div>
</section>



@if ($message = Session::get('success'))
<div class="alert alert-success">
  <p>{{ $message }}</p>
</div>
@endif

<section class="content">
  <div class="card">
    <div class="card-header">
      <a class="btn btn-success" href="{{ route('users.create') }}"> Create New User</a>
      <!-- <test-component></test-component> -->
    </div>
    <div class="card-body">
      <test-component></test-component>
      <table class="table table-bordered">
        <div class="div">
            @if (!empty($data))
            <p style="font-weight: 600">Total Record : {{$data->total()}}</p>
            @endif
        </div>
        <tr>
          <th>No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Roles</th>
          <th width="280px">{{__('Action')}}</th>
        </tr>
        @forelse ($data as $key => $user)
        <tr>
          <td>{{ $data->firstItem() + $key }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->phone_number }}</td>
          <td>
            @if(!empty($user->getRoleNames()))
            @foreach($user->getRoleNames() as $v)
            <label class="badge badge-success">{{ $v }}</label>
            @endforeach
            @endif
          </td>
          <td>
            <a class="btn btn-info btn-sm" href="{{ route('users.show',$user->id) }}"><i class="fa fa-eye"></i></a>
            <a class="btn btn-primary btn-sm" href="{{ route('users.edit',$user->id) }}"><i class="fa fa-edit"></i></a>
            <form action="{{route('users.destroy',$user->id)}}" method="post" style="display:inline-block">
            @csrf
            @method('DELETE')
              <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
              <a title="Login As {{$user->name}}" class="btn btn-info btn-sm" href="{{ route('loginAsUser',$user->id) }}"><i class="fas fa fa-sign-in-alt"></i></a>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center">{{__('No data found.')}}</td>
        </tr>
        @endforelse
      </table>
      <div class="card-footer">
            <div class="pagination">
                <div>
                    {{ $data->appends(Request::all())->links('pagination::bootstrap-4') }}
                </div>
                <div class="p-2">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} items</div>
            </div>
        </div>
    </div>
  </div>
</section>
@endsection
