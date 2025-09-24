<x-app-layout
    :title="__('Blog')"
    :breadcrumbs="[
        ['name' => __('Blog'), 'url' => route('admin.blog.index')],
    ]"
    :actions="[
        ['name' => __('Create Post'), 'url' => route('admin.blog.create'), 'icon' => 'plus'],
    ]"
    
>

@if(isset($title))
    <h1 class="text-2xl font-bold mb-4">{{ $title }}</h1>
@endif


       <div class="container mx-auto px-4 py-6">
            <h1 class="text-2xl font-bold mb-4">{{ __('Blog Posts') }}</h1>
        @session('success')
            <div class="mb-4">
                <div class="bg-green-100 text-green-800 p-4 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endsession

        <button class="mb-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600" onclick="window.location.href='{{ route('admin.blog.create') }}'">
            {{ __('Create New Post') }} 
        </button>

            <div="overflow-x-auto">
              
                    <table id="orders-table" class="w-full table-auto">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700">
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Author</th>
                                <th class="px-4 py-2">Title</th>
                                <th class="px-4 py-2">Slug</th>
                                <th class="px-4 py-2">Content</th>
                                <th class="px-4 py-2">Created At</th>
                                <th class="px-4 py-2">Actions</th>  
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be populated by DataTables -->
                        </tbody>
                    </table>
               
            </div>
        </div>  
</x-app-layout>

@push('scripts')
    <script 
    src="https://code.jquery.com/jquery-3.7.1.min.js" 
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" 
    crossorigin="anonymous">
</script>

<script src="https://cdn.tailwindcss.com/3.4.16"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.tailwindcss.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        "use strict";

        $('#orders-table').DataTable({
            processing: true,
            serverSide: true,
            //scrollX: true,
            ajax: '{{ route('admin.blog.datatable') }}',
            order: [[6, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'author', name: 'author' },
                { data: 'title', name: 'title' },
                { data: 'slug', name: 'slug' },
                { data: 'content', name: 'content' },  
                { data: 'created_at', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ],
            keys: !0,
        });
    });
</script>
