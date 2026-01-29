
    
 <!-- Header start section  -->
    <header class="sticky sticky-top bg-white ">
        <nav class="navbar navbar-expand-lg navbar-light bg-white pt-3">
            <div class="container" style="max-width:1340px;">
                <a class="navbar-brand" href="#">
                    <img src="{{asset('frontend_images/headerlogo.webp') }}" alt="logo" style="width: 13rem;">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class=" navbar-nav ms-auto ml-auto gap-2 ">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{url('/')}}" style="color:#FE9124">Home</a>
                            <div class="line"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/puja')}}" style="color:#FE9124">Pooja</a>
                            <div class="line"></div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/chadhava')}}" style="color:#FE9124">Chadhava Sewa</a>
                            <div class="line"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/question')}}
                            " style="color:#FE9124">Ask a Que</a>
                            <div class="line"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/temple')}}" style="color:#FE9124">Temples</a>
                            <div class="line"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/panchang')}}" style="color:#FE9124">Panchang</a>
                            <div class="line"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{url('/contact')}}" style="color:#FE9124">Contact Us</a>
                            <div class="line"></div>
                        </li>
                      
                        <li class="nav-item icon position-relative">
    <a class="nav-link" href="javascript:void(0)" id="open-cart">
        <i class="fa-solid fa-cart-shopping icon profile"></i>

        <!-- Cart Count -->
        <span id="cart-count"
              class="position-absolute top-10 translate-middle badge rounded-pill bg-danger"
              style="font-size:12px; left:80px">
            0
        </span>
    </a>
</li>


                    

                       
                        

                    </ul>
<!-- 
                         <form class="d-flex">
    
        <a href="{{url('/userlogin')}}" class="btn ms-5 px-3 py-2 nav-link" type="submit" style="background-color:#590213;color:white" >Log In</a>
      </form> -->

    @guest('register')
    <!-- Guest user -->
    <form class="d-flex ms-5">
        <a href="{{ url('/userlogin') }}"
           class="btn px-3 py-2 nav-link"
           style="background-color:#590213;color:white">
            Log In
        </a>
    </form>
@else
    <!-- Logged in user -->
    <div class="user-dropdown ms-2">
        <div class="user-toggle" id="userToggle">
            <i class="fa-solid fa-user me-2 fs-2"></i>
            <span>{{ Auth::guard('register')->user()->name }}</span>
            <i class="fa-solid fa-chevron-down ms-1"></i>
        </div>

        <div class="dropdown-menu" id="userMenu">
            <a href="#" class="nav-link">Profile Settings</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
@endguest



                </div>
            </div>
        </nav>
    </header>

    <!-- Header end section  -->

    <!-- SIDE CART -->
<div id="side-cart" class="side-cart">

    <!-- Header -->
    <div class="side-cart-header">
        <h4>Your Cart</h4>
        <button id="close-cart">&times;</button>
    </div>

    <!-- Cart Items -->
    <div id="side-cart-body" class="side-cart-body">
        <p class="empty-cart">Your cart is empty</p>
    </div>

    <!-- Footer -->
    <div class="side-cart-footer">
        <h5>Total: ₹ <span id="cart-total">0</span></h5>
        <a href="{{ url('/checkout') }}" class="checkout-btn">
            Proceed to Checkout
        </a>
    </div>

</div>






