@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h1>Create Post</h1>
                    <form action="{{ route('manage-post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="title">Title:
                                <span class="text-danger">{{ $errors->first('title') }}</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control" id="title">
                        </div>

                        <div class="form-group">
                            <label for="content">Content:
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </label>
                            <textarea name="description" class="form-control" id="content">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group mt-3">
                            <label for="image">Image:
                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </label>
                            <input type="file" name="image" class="form-control" id="image">
                        </div>

                        <button class="btn btn-primary mt-3">Create Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Wait for DOMContentLoaded in case scripts execute before element exists
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof ClassicEditor === 'undefined') {
            console.error('ClassicEditor is not defined on the page — app.js did not load.');
            return;
        }

        ClassicEditor
            .create(document.querySelector('#content'), {
                ckfinder: {
                    uploadUrl: "{{ route('ckeditor-image-upload').'?_token='.csrf_token() }}"
                }
            })
            .catch(error => console.error(error));
    });
</script>
@endpush
