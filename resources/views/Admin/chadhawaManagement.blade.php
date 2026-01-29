<!DOCTYPE html>
<html lang="en">

<head>
 @include('admin.layout.link');

 
  <style>
      .search-puja{
    border:none;
    padding:10px;
    border-radius:12px;
    width: 400px;
    
  }

.chadhava-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow:hidden;
    border-radius:20px;
    
}

.card-body-custom {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.chadhava-card img.main-img {
    height: 220px;
    object-fit: cover;
    width: 100%;
}
.red-strip {
    background: #b30000;
    color: #fff;
    text-align: center;
    font-weight: 600;
    padding: 8px;
    font-size: 13px;
    text-transform: uppercase;
}
.card-body-custom {
    padding: 18px;
}
.puja-title {
    font-weight: 700;
    font-size: 19px;
    color: #b30000;
    margin-bottom: 6px;
    text-align:center;
     min-height: 48px;
}
.puja-desc {
    font-size: 16px;
    /* color: #b30000; */
    margin-bottom: 10px;
    text-align:justify;
}
.icon-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    margin-bottom: 8px;
     min-height: 42px;
}
.icon-row img {
    width: 18px;
}
.date-time {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-top: 12px;
    font-weight: 600;
}

.action-box {
    display: flex;
    justify-content: center;
    gap: 14px;
    padding: 16px 0;
    border-top: 1px solid #f0f0f0;
    margin-top: 10px;
}

.action-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.25s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

.action-btn i {
    font-size: 18px;
    color: #fff;
}

/* Edit */
.action-edit {
    background: linear-gradient(135deg, #28a745, #5ddf88);
}
.action-edit:hover {
    transform: translateY(-2px) scale(1.05);
}

/* Delete */
.action-delete {
    background: linear-gradient(135deg, #dc3545, #ff6b6b);
}
.action-delete:hover {
    transform: translateY(-2px) scale(1.05);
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
    <div class="col-sm-2">

    </div>
    <div class="col-sm-8">
 <div class="d-flex justify-content-between gap-5">
           <div class="mb-3">
            <input type="text" name="search" placeholder="Search" class="search-puja">
             <button class="btn btn-primary">Search</button>
           </div>

        <button class="btn btn-primary"><a href="{{url('/addchadhawa')}}" class="nav-link text-white" style="margin-right:20px">Add Chadhawa</a></button>
       </div>
    </div>

    <div class="col-sm-2"></div>
   </div>

      
      
      <br>
      

         <div class="row align-items-stretch">
@foreach($chadhavas as $chadhava)
    <div class="col-md-4 mb-4">
        <div class="card chadhava-card shadow-sm">

            <!-- Main Image -->
            <img src="{{ asset('chadhava_images/'.$chadhava->puja_image) }}"
                 class="main-img"
                 alt="Puja Image">

            <!-- Red Strip -->
            <div class="red-strip">
                {{ strtoupper($chadhava->puja_subtitle) }}
            </div>

            <!-- Body -->
            <div class="card-body-custom">

                <div class="puja-title">
                    {{ $chadhava->puja_name }}
                </div>

                <div class="puja-desc">
                    {{ $chadhava->puja_title }}
                </div>


                <!-- Temple Icon -->
                <div class="icon-row">
                    <img src="{{ asset('chadhava_images/'.$chadhava->temple_icon) }}">
                    <span>{{ $chadhava->temple_title }}</span>
                </div>

                <!-- Calendar Icon -->
                
                    <div class="icon-row">
                    <img src="{{ asset('chadhava_images/'.$chadhava->calendar_icon) }}">
                    <span>{{ $chadhava->temple_title }}</span>
                </div>
                

                <!-- Date Time -->
                <div class="date-time">
                    <span>{{ $chadhava->date }}</span>
                    <span>{{ $chadhava->time }}</span>
                </div>
            </div>

            <!-- Actions -->
           <div class="action-box">

    <!-- Edit -->
    <a href="{{url('/editchadhava/'.$chadhava->id)}}"
       class="action-btn action-edit"
       title="Edit Chadhava">
        <i class="typcn typcn-edit"></i>
    </a>

    <!-- Delete -->
  
     <a href="{{ url('/deletechadhava/'.$chadhava->id) }}" 
    class="action-btn action-delete" 
     title="Delete"
     onclick="return confirm('Are you sure you want to delete this puja?')">
    <i class="typcn typcn-trash"></i>
  </a>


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

