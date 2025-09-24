<div class="btn-group">
    <a href="{{route('admin.blog.edit', $blog->id)}}" class="btn btn-sm btn-warning"><i class="fas fa-edit text-blue-500 fa-2x"></i></a>

    <form action="{{route('admin.blog.destroy', $blog->id)}}" method="POST" onsubmit="return confirm('Biztosan törlöd?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger"><i class="fas fa-trash text-red-600 fa-lg"></i></button>
    </form>
</div>

