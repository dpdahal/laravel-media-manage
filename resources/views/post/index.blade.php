@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h1>Post List  <a href="{{ route('manage-post.create') }}">Create Post</a></h1>
                   <table class="table table-bordered">
                       <thead>
                           <tr>
                               <th>ID</th>
                               <th>Title</th>
                               <th>Image</th>
                               <th>Actions</th>
                           </tr>
                       </thead>
                       <tbody>
                           @foreach($posts as $post)
                           <tr>
                               <td>{{ $post->id }}</td>
                               <td>{{ $post->title }}</td>
                               <td>
                                 @include('layouts.display-media', ['page' => $post])
                               </td>
                               <td>
                                   <a href="{{ route('manage-post.edit', $post->id) }}" class="btn btn-primary">Edit</a>
                                   <form action="{{ route('manage-post.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" class="btn btn-danger">Delete</button>
                                   </form>
                               </td>
                           </tr>
                           @endforeach
                       </tbody>
                   </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
