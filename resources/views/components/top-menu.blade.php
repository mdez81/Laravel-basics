<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                @foreach ($leftItems as $item)
                    <li class="nav-item">
                        <a class ="nav-link" href=" {{ $item['url'] }}"> {{ $item['name'] }} </a>
                    </li>
                @endforeach
            </ul>

            <ul class="navbar-nav ms-auto">

                @foreach ($rightItems as $item)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $item['url'] }}">

                            @isset($item['icon'])
                                <i class="{{ $item['icon'] }}"></i>
                            @endisset
                            @isset($item['name'])
                                {{ $item['name'] }}
                            @endisset
                            @isset($item['badge'])
                                <span class="badge bg-secondary"></span>
                            @endisset


                        </a>
                    </li>
                @endforeach
            </ul>

        </div>
    </div>
</nav>



@push('styles')
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <style>
        .navbar-nav .nav-item {
            margin-right: 15px;
        }

        .navbar-nav .nav-link {
            color: #000;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }
        .navbar-nav .nav-link i {
            margin-right: 5px;
        }
        .navbar-nav .nav-link .badge {
            margin-left: 5px;
        }
    </style>
@endpush