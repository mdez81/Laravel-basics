<div class="btn-group">
    <a href="{{route('user.blog.edit',$blog->id)}}" class="btn btn-sm btn-warning">✏️</a>

    <form action="{{route('user.blog.destroy', $blog->id)}}" method="POST" onsubmit="return confirm('Biztosan törlöd?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger">🗑️</button>
    </form>
</div>
