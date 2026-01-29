<!DOCTYPE html>
<html lang="en">

<head>
 @include('admin.layout.link');
</head>

<style>
    .product-card {
    border-radius: 18px;
    overflow: hidden;
    border: none;
    background: #fff;
}

/* Image */
.product-img-box {
    position: relative;
    height: 220px;
    background: #fff;           /* clean background */
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

.product-img-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;        /* IMPORTANT FIX */
    transition: transform 0.3s ease;
}

/* Optional hover zoom (safe) */
.product-card:hover .product-img-box img {
    transform: scale(1.05);
}

/* Price Badge */
.price-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #b30000;
    color: #fff;
    padding: 6px 12px;
    border-radius: 18px;
    font-size: 13px;
    font-weight: 600;
    z-index: 2;
}


/* Title */
.product-title {
    font-weight: 700;
    font-size: 18px;
    color: #b30000;
    margin-bottom: 6px;
}

/* Description */
.product-desc {
    font-size: 14px;
    color: #555;
    line-height: 1.5;
}

/* Action buttons */
.action-box {
    display: flex;
    justify-content: center;
    gap: 14px;
    margin-top: 18px;
}

.action-btn {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: 0.25s ease;
}

.action-btn i {
    color: #fff;
    font-size: 18px;
}

/* Edit */
.action-edit {
    background: linear-gradient(135deg, #28a745, #6fe29a);
}
.action-edit:hover {
    transform: scale(1.08);
}

/* Delete */
.action-delete {
    background: linear-gradient(135deg, #dc3545, #ff6b6b);
}
.action-delete:hover {
    transform: scale(1.08);
}

</style>
<body>



 <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
      @include('admin.layout.header');
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      <div class="theme-setting-wrapper">
        <div id="settings-trigger"><i class="typcn typcn-cog-outline"></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close typcn typcn-times"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
          <p class="settings-heading mt-2">HEADER SKINS</p>
          <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
          </div>
        </div>
      </div>
  @include('admin.layout.sidebar');
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">


       <div class="d-flex justify-content-between gap-5">
        <h3>Chadhava Product</h3>

        <button class="btn btn-primary"><a href="{{url('/addproduct')}}" class="nav-link text-white">Add Product</a></button>
       </div>
      
      <br>
      

         <div class="row">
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

                <!-- Actions -->
                <div class="mt-auto action-box">
                    <a href="{{url('/editproduct/'.$product->id)}}"
                       class="action-btn action-edit"
                       title="Edit">
                        <i class="typcn typcn-edit"></i>
                    </a>

                     <a href="{{url('/deleteproduct/'.$product->id)}}"
                       class="action-btn action-delete"
                       title="Delete">
                        <i class="typcn typcn-delete"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endforeach
</div>


        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
         @include('admin.layout.footer');
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- base:js -->
 
  <!-- End custom js for this page-->
</body>

</html>

