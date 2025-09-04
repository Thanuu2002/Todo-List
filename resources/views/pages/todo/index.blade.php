@extends('layouts.app')

@section('content')
<div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="page-title">My Todo List</h1>
            </div>
            <div class="col-lg-12 mt-5 " >
                <form action="{{ route('todo.store') }}" method="post" enctype="multipart/form">
                    @csrf
                <div class="row">
                    <div class="col-lg-8">
                        <div class="form-group">
                            <input class="form-control" type="text" name="title" placeholder="Enter Task">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-12 mt-5 " >
            <div>
                <table class="table table-success table-striped table-bordered text-center">
  <thead class="table-dark">
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Title</th>
      <th scope="col">Status</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($tasks as  $key => $task)
    <tr>
        <th scope="row">{{ ++$key }}</th>
        <td>{{ $task->title }}</td>
        <td>

            @if ($task->done == 0 )
                <span>Not Completed</span>
            @else
                <span>Completed</span>
            @endif
        </td>
        <td>
            <a href="{{ route('todo.delete',$task->id) }}" class="btn btn-danger" style="margin-right: 5px;" > <i class="fa fa-trash" aria-hidden="true"></i></a>
            <a href="{{ route('todo.done',$task->id) }}" class="btn btn-success"> <i class="fa fa-check" aria-hidden="true"></i></a>
        </td>
    </tr>
    @endforeach
  </tbody>
</table>
            </div>

        </div>
    </div>
</div>
@endsection


@push('name')
    <style>
    .page-title{
        padding: top 10vh;
        font-size:5rem;
        color:rgb(0, 255, 76);
    }
    </style>
@endpush
