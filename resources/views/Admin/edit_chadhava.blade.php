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
                    <h3>Update Chadhawa Details</h3>
                    <button class="btn btn-primary"  style="background-color:#844fc1;border-radius:15px;"><a href="{{url('/chadhawamanage')}}" class="nav-link text-white" >View Chadhawa</a></button>
                  </div>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{url('/updatechadhava/'.$chadhava->id)}}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Row 1 : Puja Image & Name -->
    <div class="row">
        <div class="col-sm-6 mb-3">
            <label class="form-label">Chadhava Image</label>
            <input type="file" class="form-control" name="puja_image">
        </div>

        <div class="col-sm-6 mb-3">
            <label class="form-label">Chadhava Name</label>
            <input type="text" class="form-control" name="puja_name" placeholder="Enter Puja Name" value="{{ $chadhava->puja_name }}">
        </div>
    </div>

    <!-- Row 2 : Puja Title & Subtitle -->
    <div class="row">
        <div class="col-sm-6 mb-3">
            <label class="form-label">Puja Title</label>
            <input type="text" class="form-control" name="puja_title" placeholder="Enter Puja Title" value="{{ $chadhava->puja_title }}">
        </div>

        <div class="col-sm-6 mb-3">
            <label class="form-label">Puja Subtitle</label>
            <input type="text" class="form-control" name="puja_subtitle" placeholder="Enter Puja Subtitle" value="{{ $chadhava->puja_subtitle }}">
        </div>
    </div>

    <!-- Row 3 : Temple Icon & Title -->
    <div class="row">
        <div class="col-sm-6 mb-3">
            <label class="form-label">Temple Icon</label>
            <input type="file" class="form-control" name="temple_icon" >
        </div>

        <div class="col-sm-6 mb-3">
            <label class="form-label">Temple Title</label>
            <input type="text" class="form-control" name="temple_title" placeholder="Enter Temple Title" value="{{ $chadhava->temple_title }}">
        </div>
    </div>

    <!-- Row 4 : Calendar Icon & Temple Description -->
    <div class="row">
        <div class="col-sm-6 mb-3">
            <label class="form-label">Calendar Icon</label>
            <input type="file" class="form-control" name="calendar_icon">
        </div>

        <div class="col-sm-6 mb-3">
            <label class="form-label">Temple Description</label>
            <input type="text" class="form-control" name="temple_description" placeholder="Short Temple Description"  value="{{ $chadhava->temple_description }}">
        </div>
    </div>

    <!-- Row 5 : Date & Time -->
    <div class="row">
        <div class="col-sm-6 mb-3">
            <label class="form-label">Puja Date</label>
            <input type="date" class="form-control" name="date" value="{{ $chadhava->date }}">
        </div>

        <div class="col-sm-6 mb-3">
            <label class="form-label">Puja Time</label>
            <input type="time" class="form-control" name="time" value="{{ $chadhava->time }}" >
        </div>
    </div>

    <!-- Row 6 : Puja / Chadhava Description -->
    <div class="row">
        <div class="col-sm-12 mb-3">
            <label class="form-label">Puja / Chadhava Description</label>
            <textarea
                class="form-control"
                rows="4"
               name="puja_chadhava_description">{{ $chadhava->puja_chadhava_description }}</textarea>
        </div>
    </div>

    <!-- Submit -->
    <div class="text-center mt-4">
        <button type="submit" class="btn priest">Update</button>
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

