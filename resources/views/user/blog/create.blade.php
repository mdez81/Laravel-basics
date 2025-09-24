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
                <form action="{{ route('user.blog.store') }}" method="POST" enctype="multipart/form-data" >
                    @csrf

                    <div class="mb-3">
                       <select name="category" id="category">
                            <option value="" disabled selected>Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                       </select>
                    </div>

                      <div class="mb-3">
                        <label for="title" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" >
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" >
                    </div>


                     <div class="mb-3">
                        <label for="slug" class="form-label">Url</label>
                        <input type="text" class="form-control" id="slug" name="slug" >
                    </div>


                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" ></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" >
                    
                    <button type="submit" class="btn btn-primary">Create Post</button>
                </form>
            </div>
        </div>
    </div>
@endsection