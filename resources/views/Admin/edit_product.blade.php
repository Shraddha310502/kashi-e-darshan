<!DOCTYPE html>
<html lang="en">

<head>
 @include('admin.layout.link');
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
 <style>
  .priest {
  position: relative;
  padding: 12px 35px;
  font-size: 16px;
  font-weight: 600;
  color: #844fc1;          /* Bootstrap primary blue */
  background: transparent;
  border: 2px solid #844fc1;
  overflow: hidden;
  z-index: 1;
  transition: color 0.3s ease;
}

/* Fill layer */
.priest::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background-color: #844fc1;
  z-index: -1;
  transition: all 0.4s ease;
}

/* Hover effect */
.priest:hover {
  color: #fff;
}

.priest:hover::before {
  left: 0;
}

/* Isko tab un comment karna jab bootstrap ka class conflict krega*/ 
/*
.priest.btn {
  background-color: transparent !important;
}
*/ 
 </style>
</head>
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

    

          <div class="row">
            <div class="col-md-12">
              <div class="card shadow p-5" style="border-radius:20px">
                  <div class="d-flex bg-light justify-content-between gap-5 p-3 mb-4">
                    <h3>Chadhava Product </h3>
                    <button class="btn btn-primary"  style="background-color:#844fc1;border-radius:15px;"><a href="{{url('/productmanage')}}" class="nav-link text-white" >View Product</a></button>
                  </div>
                  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
                 <form action="{{ url('/updateproduct/'.$product->id) }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    <div class="row">

        <!-- Product Heading -->
        <div class="col-sm-6">
            <div class="mb-3">
                <label class="form-label">Product Heading</label>
                <input type="text"
                       class="form-control @error('heading') is-invalid @enderror"
                       name="heading"
                      
                       placeholder="Enter product name" value="{{$product->heading}}">
               
            </div>
        </div>

        <!-- Price -->
        <div class="col-sm-6">
            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number"
                       step="0.01"
                       class="form-control @error('price') is-invalid @enderror"
                       name="price"
                      
                       placeholder="Enter price" value="{{$product->price}}">
           
            </div>
        </div>

    </div>

    <div class="row">

        <!-- Product Image -->
        <div class="col-sm-6">
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file"
                       class="form-control @error('image') is-invalid @enderror"
                       name="product_image">
              
            </div>
        </div>

    </div>

    <div class="row">

        <!-- Description -->
        <div class="col-sm-12">
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          name="description"
                          rows="4"
                         >{{$product->description}}</textarea>
              
            </div>
        </div>

    </div>

    <!-- Submit -->
    <div class="text-center mt-4">
        <button type="submit" class="btn priest px-5">
            Update
        </button>
    </div>

</form>


              </div>
            </div>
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

