@extends('layouts.guest')
@section('content')

    <div class="container">

        <div class="row">

            <div class="col-md-3">
                {{--<x-sidebar />--}}
            </div>

            <div class="col-md-9">
                <h1 class="text-center mb-4">Posts</h1>
                @if ($posts->isEmpty())
                    <p class="text-center">No posts available.</p>
                @else
                    <div class="row">

                        @foreach ($posts as $post)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        @php
                                            $isUrl = Str::startsWith($post->image, ['http://', 'https://']);
                                        @endphp

                                        <img src="{{ $post->image ? ($isUrl ? $post->image : asset('storage/' . $post->image))
                                            : 'https://placehold.co/600x400?text=Alapértelmezett+Kép' }}"
                                            alt="Bejegyzés képe" class="w-full rounded shadow" />

                                        <div class="card-body">
                                            <h3 class="card-title">{{ $post->author }}</h3>
                                            <h5 class="card-title">{{ $post->title }}</h5>
                                            <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                                            <a href="{{--route('posts.show', $post->id)--}}" class="btn btn-primary">Read More</a>
                                        </div>
                                    </div>

                                </div>
                        @endforeach

                    </div>
                    {{ $posts->links() }}
                @endif
            </div>

        </div>

    </div>

@endsection
@push('styles')
    @vite(['resources/css/products.css'])
@endpush