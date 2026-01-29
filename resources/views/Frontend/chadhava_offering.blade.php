<!DOCTYPE html>
<html lang="en">

<head>
   @include('Frontend.layout.link')


    
</head>

<body>
    @include('Frontend.layout.header')

    <!-- Slider 1 start -->
    <div class="second-content d-flex p-2">
        <div class="container">
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="bread">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Puja</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Remedy Puja</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->


    <!-- Slider 2 start  -->

    <div class="puja-selection mt-5">

        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-5 col-lg-5">

                    <div>
                        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset('chadhava_images/'.$chadhava->puja_image) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('chadhava_images/'.$chadhava->puja_image) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('chadhava_images/'.$chadhava->puja_image) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>

                    


                </div>
                <div class="col-sm-12 col-md-7 col-lg-7 px-5">
                    <h2 style="color:#AC0205;">{{$chadhava->puja_name}}</h2>
                    <p class="my-4" style="text-align:justify;">{{$chadhava->puja_chadhava_description}}</p>

                    
                    
                   

                   
                </div>








            </div>




</div>














            <!-- Slider 2 end  -->



            <!-- Slider 3 start  -->




            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 mt-5">

                    

                
                       
 <h1 style="color:#AC0205" class="p-3">Choose Chadhava Offerings</h1>
  <img src="{{asset('frontend_images/line.webp')}}" alt="" style="width: 22rem;" class="px-3 mb-3">


                     

                  
                    </div>
                </div>
            </div>

           <div class="container my-5">
    <div class="row g-4">

        @foreach($products as $product)
       <div class="col-md-4 mb-4">
    <div class="card product-card h-100 shadow-sm">

        <!-- Product Image -->
        <div class="product-img-box">
            <img src="{{ asset('chadhava_product_images/'.$product->product_image) }}"
                 alt="{{ $product->heading }}">

            <span class="price-badge">₹ {{ $product->price }}</span>
        </div>

        <!-- Body -->
        <div class="card-body d-flex flex-column">
            <h5 class="product-title">
                {{ $product->heading }}
            </h5>

            <p class="product-desc">
                {{ $product->description }}
            </p>

            <!-- Add to Cart -->
            <div class="mt-auto text-center">
                <a href="javascript:void(0)"
                   class="add-cart-btn"  data-id="{{ $product->id }}">
                    <i class="fa fa-cart-plus"></i> Add to Cart
                </a>
            </div>
        </div>

    </div>
</div>

        @endforeach

    </div>
</div>

               
            </div>

            <!-- Slider 3 end  -->


@include('Frontend.layout.footer')









 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.add-cart-btn').click(function () {

    let productId = $(this).data('id');

    $.ajax({
        url: "{{ route('cart.add') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            product_id: productId
        },
        success: function (res) {

            // cart count update
            $('#cart-count').text(res.count);

            // side cart reload
            loadCart();

            // open cart
            $('#cartSidebar').addClass('open');
        }
    });
});
</script>



</body>

</html>
