<!DOCTYPE html>
<html lang="en">

<head>
 @include('admin.layout.link');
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


       <div class="d-flex justify-content-between gap-5">
        <h3>Priest Profile</h3>

        <button class="btn btn-primary"><a href="{{url('/addpriest')}}" class="nav-link text-white">Add Priest</a></button>
       </div>
      
      <br>
      

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="table-responsive pt-3">
                  <table class="table table-striped project-orders-table">
                    <thead style="background-color:#844fc1" class="text-white">
                      <tr>
                        <th class="ml-5">Id</th>
                      <th>Priest Name</th>
                        <th>Email</th>
                        <th>Mobile No.</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                       
                      </tr>
                    </thead>
                    @forelse($priests as $priest)

                    <tbody>
                      <tr>
                                               <td>{{ $priest->id }}</td>
                        <td>{{ $priest->fullname }} </td>
                        <td>{{ $priest->email }}</td>
                        <td>{{ $priest->mobile }} </td>
 <td>{{ $priest->date }}</td>
                        <td>{{ $priest->time }} </td>
                        <td>
                          <div class="d-flex align-items-center">
                            <a href="{{url('edit-priest/'.$priest->id)}}" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>                          
                                </a>
                            <a href="{{url('delete-priest/'.$priest->id)}}" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>                          
                            </a>
                             

                          </div>
                        </td>
                      </tr>
                     
                     
                    
                    </tbody>
                    @empty
                    @endforelse
                  </table>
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

