<!DOCTYPE html>
<html lang="en">
<head>
   @include('Frontend.layout.link')
       
</head>
<body>
    
@include('Frontend.layout.header')

 <!-- Slider 1 start -->
    <div class="second-content d-flex p-2">
        <div class="container">
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="bread">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Chadhava Sewa</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->


     <!-- Slider 2 start  -->

    <div class="chadhava-section">
        <div class="container">
            <div class="row">

                <div class="col-sm-5">
                    <h2 class="text1">Offer sacred flowers, fruits, and divine sewa,</h2>
                </div>
                <div class="col-sm-7"></div>
            </div>
        </div>
    </div>

    <!-- Slider 2 end  -->

    <!-- SLider 3 start  -->
    <div class="puja-box">
        <div class="container mb-5">
            <div class="row">
                <div class="col-sm-12">
                    <div class="puja-box-one p-3">
                        <h2 style="font-size:35px;" class="p-3">Upcoming Chadhava Offerings on Kashi E-Darshan</h2>
                        <h1 style="color:#AC0205" class="p-3">Chadhava Sewa</h1>
                        <img src="{{asset('frontend_images/line.webp')}}" alt="" style="width: 17rem;" class="px-3 mb-3">
                        <h4 class=" fs-4">Immerse yourself in the sacred Chadhava Seva. Make offerings at renowned
                            temples across India and receive blessings along with a video recording of the ceremony
                            performed by our Purohit ji on your behalf.</h4>
                    </div>

                </div>
            </div>

           

            <div class="row my-4">
                @foreach($chadhava as $item)
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow">
                       <div class="puja-img"
                 style="background-image: url('{{ asset('chadhava_images/'.$item->puja_image) }}');">
                <a href="#" class="heart">
                    <i class="fa-regular fa-heart fs-3"></i>
                </a>
            </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">{{$item->puja_name}}</h2>
                            <p class="puja-title">{{$item->puja_title}}</p>
                            <p class="puja-description">
                                {{$item->puja_subtitle}}</p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="{{asset('/chadhava_images/'.$item->temple_icon)}}" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">{{$item->temple_title}}</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="{{asset('/chadhava_images/'.$item->calendar_icon)}}" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">{{$item->temple_description}}</p>
                            </div>
                            <hr>

                            <div class="puja-date">
                                <div class="date">
                                    <p class="dat">{{$item->date}}</p>
                                </div>
                                <div class="time">
                                    <p class="dat">{{$item->time}}</p>
                                </div>
                            </div>
                            <div align="center" class="mt-4 d-flex justify-content-center">
                                <a href="{{ route('chadhava.offering', $item->id) }}" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                
               @endforeach
            </div>



           
        </div>
    </div>



    <!-- Slider 3 end   -->

    <!-- Slider 4 start  -->

    <div class="event-selection">

  <div class="container py-5">
    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-6">

        <div class="container">
            <div class="row">
                
                <div class="col-lg-10">
                     <div class="event m-auto">
                
               <div class="event-box p-4">
                
                       <h1 style="color:#114988">Select the event</h1>
                       <p style="color:#212530;font-size:16px;">Select your Chadhava offering at your preferred temple.</p>
            
                <div class="event-img1 p-1">
                    <img src="{{asset('frontend_images/event.webp')}}" alt="" class="img-fluid" style="height:45px;width:45px;">
                </div>
                 
               </div>
               <div class="event-box p-4 ">
                <h1 style="color:#fe9124">Your Name</h1>
                  <p style="color:#212530;font-size:16px;" class="text-break">After choosing the Chadhava, enter your name in the required field.</p>

                    <div class="event-img2 p-1">
                    <img src="{{asset('../frontend_images/name.webp')}}" alt="" class="img-fluid" style="height:45px;width:45px;">
                </div>
               </div>
               <div class="event-box p-4 ">
                 <h1 style="color:#998013">Chadhava Video</h1>
                  <p style="color:#212530;font-size:16px;" class="text-break">The video of your Chadhava, performed in your name, <br>  will be shared here.</p>
                   <div class="event-img3 p-1">
                    <img src="{{asset('../frontend_images/video-player.webp')}}" alt="" class="img-fluid" style="height:45px;width:45px;">
                </div>
               </div>
                     
               </div>
                </div>
            </div>
        </div>
              
        </div>
         <div class="col-sm-12 col-md-6 col-lg-6">
                 <div class="event-box-two card-shadow shadow rounded p-4">

                      <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
                         <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <!-- <img src="..." class="d-block w-100" alt="..."> -->
       <div class="first-slide py-5 ">
         <h1 class="text-center">Select the Event</h1>
            
                    <div class="puja card-shadow ">
                        <div class="getpuja img-bg">

                            <a href="" class="heart"><i class="fa-regular fa-heart fs-1"></i></a>
                        </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">MAHA MRITUNJAY PUJA SPECIAL</h2>
                            <p class="puja-title">Maha Mrityunjay Puja, 108 Vada Mala Archanai & Aaku Puja</p>
                            <p class="puja-description">
                                Invoke Lord Shiva's blessings through sacred chants and powerful Vedic rituals.</p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">Live puja from ancient temple with 108 Vada Mala Archana and Aaku
                                    Puja offerings.</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Receive your personalized prasad, video, and divine blessings to your
                                    home.</p>
                            </div>
                            <hr>

                            <div class="puja-date">
                                <div class="date">
                                    <p class="dat">2025-03-12</p>
                                </div>
                                <div class="time">
                                    <p class="dat">14:52:00 AM</p>
                                </div>
                            </div>
                            <div align="center" class="mt-4 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>

       
    </div>
    <div class="carousel-item">
      <div class="first-slide py-5" style="height:700px;">
           <h1 class="text-center">Enter Your Member details</h1>
           <div class="member bg-light p-4 rounded card-shadow shadow  m-5">
                   <div class="d-flex justify-content-between gap-3" style="color:#af0b07;">
                    <p class="fs-5">Name of members participating <br> in Puja</p>
                    <a href="" class="text-decoration-none" style="color: #af0b07">+ Add Members</a>
                   </div>
                   <div class="mem text-center" >
                        <form action="">
                            <div class="mb-3">
                                 <label for="" class="fs-3 fw-bold " style="color:rgba(89, 2, 19, 1)";>Member Name :</label>
                <input type="text" class="form-control mb-3 mt-4" placeholder="Member Name">

                            </div>
               
                 <div class="d-flex justify-content-center mt-4">
                            <a href="" class="participate">Next</a>
                 </div>
               
                 </form>
                   </div>
               
           </div>
           
      </div>
    </div>
    <div class="carousel-item">
        <div class="first-slide py-5" style="height:700px;">
            <h1 class="text-center">Chadhava Video</h1>
             <img src="{{asset('frontend_images/chadha-video.png')}}" class="d-block w-100" alt="..." style="height:600px;">
        </div>
     
    </div>
  </div>
  <!-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button> -->
</div>
                  
               </div>
        </div>
    </div>
  </div>




    </div>






    <!-- Slider 4 end  -->




@include('Frontend.layout.footer')


</body>
</html>