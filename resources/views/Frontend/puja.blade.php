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
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Puja</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->

     <!-- Slider 2 start  -->

    <div class="puja-section">
        <div class="container">
            <div class="row">

                <div class="col-sm-5">
                    <h2 class="text1">Connect Spiritually with India’s Holiest Temples</h2>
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
                        <h2 style="font-size:35px;" class="p-3">Conduct Puja following Vedic rituals at renowned Hindu
                            temples in India.</h2>
                        <h1 style="color:#AC0205" class="p-3">Upcoming Puja</h1>
                        <img src="{{asset('frontend_images/line.webp')}}" alt="" style="width: 17rem;" class="px-3 mb-3">
                        <h4 class=" fs-4">Book a puja online with your name and gotra, receive the puja video, and
                            receive divine
                            blessings</h4>
                    </div>

                </div>
            </div>

            <div class="row">
              

                <div class="row my-4">
                    <div class="col-sm-12 col-lg-1 col-md-1"></div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                    <form action="">
                        <div class="row">
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Deity</option>
                                    <option value="">Lord Shiva</option>
                                    <option value="">Lord Vishnu</option>
                                    <option value="">Goddess Lakshmi</option>
                                    <option value="">Goddess Durga</option>
                                    <option value="">Lord Ganesha</option>

                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Tithis</option>
                                    <option value="">Pratipada</option>
                                    <option value="">Dwitiya</option>
                                    <option value="">Tritiya</option>
                                    <option value="">Chaturthi</option>
                                    <option value="">Panchami</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Doshas</option>
                                    <option value="">Mangal Dosh (Manglik)</option>
                                    <option value="">Kaal Sarp Dosh</option>
                                    <option value="">Pitru Dosh</option>
                                    <option value="">Nadi Dosh</option>
                                    <option value="">Shani Dosh</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Benefits</option>
                                    <option value="">Inner Peace and Mental Calm</option>
                                    <option value="">Spiritual Growth and Enlightenment</option>
                                    <option value="">Health and Wellbeing</option>
                                    <option value="">Removal of Obstacles and Challenges</option>
                                    <option value="">Prosperity and Success</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Locations</option>
                                    <option value="">Varanasi</option>
                                    <option value="">Ayodhya</option>
                                    <option value="">Prayagraj</option>
                                    <option value="">Mathura</option>
                                    <option value="">Lucknow</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                <button class="filterbtn">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="col-sm-12 col-md-1 col-lg-1"></div>
                </div>
            </div>

             <div class="row my-4">
                @foreach($puja as $item)
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow">
                         <div class="puja-img"
                 style="background-image: url('{{ asset('pujaimages/'.$item->puja_file) }}');">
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
                                <img src="{{asset('frontend_images/1742807920_templeimage.webp')}}" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">{{$item->temple_title}}</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="{{asset('frontend_images/uiw_date.webp')}}" alt="" class="img-fluid"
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
                                <a href="{{ route('remedy.puja', $item->id) }}" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
               
            </div> 



           
          

        </div>
    </div>



    <!-- Slider 3 end   -->



@include('Frontend.layout.footer')






    
</body>
</html>