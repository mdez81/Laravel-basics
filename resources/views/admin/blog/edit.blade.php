@extends    ('layouts.guest')
@section('content')
    <div class="container mt-5">
        <div class="row">

            <div class="col-md-9">
                <h1 class="text-center mb-4">Create New Post</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.blog.update', $post->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <select name="category" id="category">

                            @foreach($categories as $category)
                                <option value="{{ $category === 'selected' ? $category : '' }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" value="{{ $post->author }}">
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $post->title }}"">
                        </div>


                         <div class=" mb-3">
                        <label for="slug" class="form-label">Url</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ $post->slug }}">
                    </div>


                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5">{{ $post->content }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Post</button>
                </form>
            </div>
        </div>
    </div>
@endsection