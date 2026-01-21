<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @endif
</head>

<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <header class="border-bottom bg-white position-sticky top-0 shadow-sm" style="z-index: 1020;">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <h4 class="mb-0 fw-bold">ShopEase</h4>

            @if (Route::has('login'))
                <nav class="d-flex align-items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-dark btn-sm">Dashboard</a>
                    @else
                        <a href="" class="btn btn-outline-success position-relative">
                            <i class="fa-solid fa-cart-arrow-down"></i>
                            <span id="cart-count"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ session('cart') ? count(session('cart')) : 0 }}
                            </span>
                        </a>

                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-dark">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-dark btn-sm">Register</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow-1 d-flex justify-content-center align-items-start py-5">
        <section class="w-100" style="max-width: 1200px;">
            <!-- Category: Bags -->
            <div class="mb-5">
                <h2 class="fw-bold text-center mb-4">Bags</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 justify-content-center">

                    <!-- Bags-->
                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill add-to-cart"
                                        data-id="4">
                                        Add to Cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category: Shoes -->
            <div class="mb-5">
                <h2 class="fw-bold text-center mb-4">Shoes</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 justify-content-center">

                    <!-- Shoes-->
                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category: Furniture -->
            <div class="mb-5">
                <h2 class="fw-bold text-center mb-4">Furniture</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 justify-content-center">

                    <!-- Bags-->
                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex">
                        <div class="card shadow-sm w-100">
                            <!-- Set image height and cover it nicely -->
                            <img src="" class="card-img-top" alt="Handmade Tote" loading="lazy"
                                style="height: 150px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">Handmade Tote</h3>
                                <p class="card-text text-muted mb-2">$55.00</p>
                                <div class="d-flex gap-2 mt-auto">
                                    <a href="#" class="btn btn-primary flex-fill">Buy Now</a>
                                    <a href="#" class="btn btn-outline-success flex-fill">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </main>



    <!-- Footer -->
    <footer class="bg-white border-top mt-auto">
        <div class="container py-4">
            <div class="row text-center text-md-start">

                <!-- Brand -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <h6 class="fw-bold">ShopEase</h6>
                    <p class="small text-muted mb-0">
                        Your trusted online shopping destination.
                    </p>
                </div>

                <!-- Shop Links -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <h6 class="fw-bold">Shop</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-decoration-none text-muted">Products</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Categories</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Offers</a></li>
                    </ul>
                </div>

                <!-- Support Links -->
                <div class="col-md-4">
                    <h6 class="fw-bold">Support</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-decoration-none text-muted">Help Center</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Contact Us</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Privacy Policy</a></li>
                    </ul>
                </div>

            </div>
            <div class="text-center small text-muted">
                © {{ date('Y') }} ShopEase. All rights reserved.
            </div>
        </div>
    </footer>


</body>

</html>