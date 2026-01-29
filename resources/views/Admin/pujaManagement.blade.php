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


.action-icons{
  margin-top:auto;
  display:flex;
  justify-content:center;
  gap:12px;
}

.action-btn{
  width:42px;
  height:42px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:#fff;
  transition:0.3s ease;
  text-decoration:none;
}

/* View */
.action-btn.view{
  background:#844fc1;
}
.action-btn.view:hover{
  background:#6f3db5;
}

/* Edit */
.action-btn.edit{
  background:#28a745;
}
.action-btn.edit:hover{
  background:#218838;
}

/* Delete */
.action-btn.delete{
  background:#dc3545;
}
.action-btn.delete:hover{
  background:#c82333;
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
  <div class="row align-items-center">
    
    <!-- Search Input + Button (col-9) -->
    <div class="col-sm-8">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search">
            <button class="btn btn-primary">Search</button>
        </div>
    </div>

    <div class="col-sm-1"></div>

    <!-- Add Puja Button (col-2) -->
    <div class="col-sm-2">
        <a href="{{ url('/addpuja') }}" class="btn btn-primary w-100 py-3">
            Add Puja
        </a>
    </div>

    <!-- Empty column (optional for spacing) -->
    <div class="col-sm-1"></div>

</div>


      
      
      <br>
      

          <div class="row">
@forelse($pujas as $puja)
  <div class="col-md-6 col-lg-4 mb-4">
    <div class="puja-card h-100">
      
      <!-- Puja Image -->
      <div class="puja-img">
        <img src="{{ asset('pujaimages/' . $puja->puja_file) }}" alt="Puja Image">
      </div>

      <!-- Puja Content -->
      <div class="puja-body">
        <h5 class="puja-name">{{ $puja->puja_name }}</h5>

        <p class="puja-title">{{ $puja->puja_title }}</p>
        <p class="puja-subtitle">{{ $puja->puja_subtitle }}</p>

        <div class="puja-icon">
          <img src="{{ asset('pujaimages/' . $puja->temple_icon) }}">
          <span>{{ $puja->temple_description }}</span>
        </div>

        <div class="puja-meta">
          <span>📅 {{ $puja->date }}</span>
          <span>⏰ {{ $puja->time }}</span>
        </div>
<div class="puja-actions action-icons">
  
  <!-- VIEW -->
  <a href="{{ route('puja.show', $puja->id) }}" 
     class="action-btn view" 
     title="View">
    <i class="typcn typcn-eye-outline"></i>
  </a>

  <!-- EDIT -->
  <a href="{{ url('/editpuja/'.$puja->id) }}" 
     class="action-btn edit" 
     title="Edit">
    <i class="typcn typcn-edit"></i>
  </a>

  <!-- DELETE -->
  <a href="{{ url('/deletepuja/'.$puja->id) }}" 
     class="action-btn delete" 
     title="Delete"
     onclick="return confirm('Are you sure you want to delete this puja?')">
    <i class="typcn typcn-trash"></i>
  </a>

</div>



      </div>
    </div>
  </div>
@empty
  <div class="col-12 text-center">
    <p>No Puja Found</p>
  </div>
@endforelse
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

