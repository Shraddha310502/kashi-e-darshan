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

.bg-purple {
    background-color: #844fc1;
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

        <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Order #{{ $order->id }}</h3>
        <a href="{{ url('/ordermanage') }}" class="btn btn-outline-primary">
            ← All Orders
        </a>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Customer</small>
                    <h6 class="fw-bold">{{ $order->name }}</h6>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Phone</small>
                    <h6 class="fw-bold">{{ $order->phone }}</h6>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Total Amount</small>
                    <h6 class="fw-bold text-success">₹ {{ $order->total }}</h6>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Status</small>
                    <span class="badge bg-purple px-3 py-2">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ADDRESS -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-2">Delivery Address</h6>
            <p class="mb-0 text-muted">{{ $order->address }}</p>
        </div>
    </div>

    <!-- ORDER ITEMS -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-purple text-white">
            <h6 class="mb-0">Order Items</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>₹ {{ $item->price }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>₹ {{ $item->price * $item->qty }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- UPDATE STATUS -->
    <div class="card shadow-sm border-0">
        <div class="card-body d-flex align-items-end gap-3">
            <form method="POST" action="{{ route('orders.status', $order->id) }}" class="d-flex gap-3">
                @csrf
                <div>
                    <label class="form-label fw-bold">Update Status</label>
                    <select name="status" class="form-select">
                        <option value="placed" {{ $order->status=='placed'?'selected':'' }}>Placed</option>
                        <option value="paid" {{ $order->status=='paid'?'selected':'' }}>Paid</option>
                        <option value="completed" {{ $order->status=='completed'?'selected':'' }}>Completed</option>
                        <option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Cancelled</option>
                    </select>
                </div>

                <button class="btn btn-success px-4">
                    Update
                </button>
            </form>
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

