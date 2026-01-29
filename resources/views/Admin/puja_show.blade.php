<!DOCTYPE html>
<html lang="en">

<head>
 @include('admin.layout.link');

 <style>
  .search-puja{
    border:none;
    padding:10px;
    border-radius:12px;
    
  }

  .puja-card{
  background:#fff;
  border-radius:15px;
  overflow:hidden;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  transition:0.3s;
    display:flex;              /* ✅ ADD */
  flex-direction:column;     /* ✅ ADD */
}

.puja-card:hover{
  transform:translateY(-5px);
}

.puja-img img{
  width:100%;
  height:220px;
  object-fit:cover;
}

.puja-body{
  padding:15px;
  display:flex;
  flex-direction:column;
  flex:1;                    /* 🔥 IMPORTANT */
}



.puja-name{
  font-weight:700;
  color:#844fc1;
}

.puja-title{
  font-size:14px;
  margin-bottom:5px;
}

.puja-subtitle{
  font-size:13px;
  color:#777;
}

.puja-icon{
  display:flex;
  align-items:center;
  gap:10px;
  margin:10px 0;
}

.puja-icon img{
  width:40px;
  height:40px;
}

.puja-meta{
  display:flex;
  justify-content:space-between;
  font-size:13px;
  margin-bottom:10px;
}

.puja-actions{
  margin-top:auto;        /* 🔥 THIS IS THE KEY */
  display:flex;
  justify-content:center;
}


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
    <!-- LEFT IMAGE SECTION -->
    <div class="col-md-4">
      <div class="card mb-4">
        <img src="{{ asset('pujaimages/'.$puja->puja_file) }}"
             class="img-fluid rounded-top"
             alt="Puja Image">
      </div>

      <div class="card p-3 d-flex justify-content-center align-items-center">
        <img src="{{ asset('pujaimages/'.$puja->temple_icon) }}" width="60" class="mb-2" >
        <h6>{{ $puja->temple_title }}</h6>
        <p class="text-muted small">{{ $puja->temple_description }}</p>
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="col-md-8">
      <div class="card p-4">

        <h3 class="text-primary">{{ $puja->puja_name }}</h3>
        <h5>{{ $puja->puja_title }}</h5>
        <p class="text-muted">{{ $puja->puja_subtitle }}</p>

        <hr>

        <!-- ABOUT PUJA -->
        <h5 class="mb-2">📿 About Puja</h5>
        <p>{{ $puja->about_puja }}</p>

        <hr>

        <!-- PUJA DESCRIPTION -->
        <h5 class="mb-2">🕉 Puja Description</h5>
        <p>{{ $puja->puja_description }}</p>

        <hr>

        <!-- BENEFITS -->
        <h5 class="mb-3">✨ Puja Benefits</h5>

        <div class="row">
          <div class="col-md-4">
            <h6>{{ $puja->benefit_title_1 }}</h6>
            <p class="small text-muted">{{ $puja->benefit_description_1 }}</p>
          </div>

          <div class="col-md-4">
            <h6>{{ $puja->benefit_title_2 }}</h6>
            <p class="small text-muted">{{ $puja->benefit_description_2 }}</p>
          </div>

          <div class="col-md-4">
            <h6>{{ $puja->benefit_title_3 }}</h6>
            <p class="small text-muted">{{ $puja->benefit_description_3 }}</p>
          </div>
        </div>

        <hr>

        <!-- DATE & TIME -->
        <div class="row">
          <div class="col-md-6">
            <p><strong>📅 Date:</strong> {{ $puja->date }}</p>
          </div>
          <div class="col-md-6">
            <p><strong>⏰ Time:</strong> {{ $puja->time }}</p>
          </div>
        </div>

        <hr>

       

        <!-- ACTIONS -->
        <div class="mt-4 d-flex">
  <a href="{{ url('/pujamanage') }}" class="btn btn-secondary mr-2">
    ← Back
  </a>

  <a href="{{ url('/editpuja/'.$puja->id) }}" class="btn btn-primary">
    ✏ Edit Puja
  </a>
</div>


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

