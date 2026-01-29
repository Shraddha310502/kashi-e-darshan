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
                    <h3>Only Admin Create Priest</h3>
                    <button class="btn btn-primary"  style="background-color:#844fc1;border-radius:15px;"><a href="{{url('/priestmanage')}}" class="nav-link text-white" >View Priest</a></button>
                  </div>

                  <form action="{{ route('priestinvite.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class=" row ">
                      <div class="col-sm-6">
                          <div class="mb-3">
                         <label  class="form-label">Priest Name</label>
                         <input type="text" class="form-control" name="priest_name"  >
                         </div>
                      </div>
                       <div class="col-sm-6">
                         <div class="mb-3">
                           <label  class="form-label">Priest Email</label>
                            <input type="email" class="form-control" name="priest_email"  >
                      </div>
                      </div>
                     
                    
                    </div>



                  <div class=" row ">
                      <div class="col-sm-6">
                         <div class="mb-3">
                         <label  class="form-label">Priest Phone (for SMS)</label>
                         <input type="text" class="form-control" name="priest_phone"  >
                      </div>
                      </div>
                       <div class="col-sm-6">
                         <div class="mb-3">
                      <label  class="form-label">Puja Name</label>
                      <input type="text" class="form-control" name="puja_name"  >
                    </div>
                      </div>
                     
                    
                    </div>

                     <div class=" row ">
                      <div class="col-sm-6">
                      <div class="mb-3">
                         <label  class="form-label">Date</label>
                         <input type="date" class="form-control" name="puja_date"  >
                      </div>
                      </div>
                       <div class="col-sm-6">
                        <div class="mb-3">
                      <label  class="form-label">Time</label>
                      <input type="time" class="form-control" name="puja_time"  >
                    </div>
                      </div>
                     
                    
                    </div>                   
                      <div class="mb-3">
                      <label  class="form-label">Address</label>
                     <textarea class="form-control"  rows="3" name="address"></textarea>
                    </div>
            <div class="mb-3 text-center">
              <button class="btn priest" >Submit</button>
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

