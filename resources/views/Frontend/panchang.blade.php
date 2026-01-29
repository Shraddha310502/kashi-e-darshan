<!DOCTYPE html>
<html lang="en">
<head>
    @include('Frontend.layout.link')
        <style>
             .second-content {
            background-color: #FE9124;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            font-size: 18px;
        }

        .bread{
    color:white;
    font-weight:bold;
    text-decoration:none;
    font-size:18px;
}

.bread:hover{
color:#ffffff;
text-decoration:none;
}

.inputpuja {
    height: 3rem;
    border-radius: 12px;
    border: 1px solid rgba(46, 46, 46, 1);
    color: rgba(46, 46, 46, 1);
    width: 100%;
    padding-left: 1rem;
    padding-right: 1rem;
}

.filterbtn {
    height: 3rem;
    width: 100%;
    background-color: #AC0205;
    border-radius: 12px;
    border: none;
    text-decoration: none;
    color: rgba(255, 255, 255, 1);
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    justify-content: center;
    align-items: center;
}

.panchang-section{
    background-color:#eac0c0;
}

.holiday-list{
    background-color:#ffffff;
    padding:10px;
    font-size:14pt;
    height: 500px;
    overflow-y:scroll;
}

.animate-spin {
    animation: spin 5s 
linear infinite;
}

@keyframes spin {
    100% {
    transform: rotate(360deg);
}
0% {
    transform: rotate(0deg);
}
}

.panchang-time {
    background-color: #8C01A8;
    border-radius: 10px;
}

.Auspicious-Timings {
    background-color: #a941be;
    border-radius: 10px;
    justify-content: center;
    margin: 0 auto;
    width: 40%;
}
        </style>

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
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Panchang</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->

    <!-- Slider 2 start  -->

    <div class="puja-box">
        <div class="container mb-5">
            <div class="row">
                <div class="col-sm-12">
                    <div class="puja-box-one p-3">

                        <h1 style="color:#AC0205" class="p-3">Temples</h1>
                        <img src="frontend_images/line.webp" alt="" style="width: 11rem;" class="px-3 mb-3">

                    </div>

                </div>
            </div>

            <div class="row">






                <div class="row my-4">
                    <div class="col-sm-12 col-lg-1 col-md-1"></div>
                    <div class="col-lg-10 col-md-10 col-sm-12">
                        <form action="">
                            <div class="row">
                                <div class="col-lg-5 col-md-5 col-sm-12 mb-3">
                                    <div class="mb-3">

                                        <input type="date" class="form-control inputpuja" id="exampleInputEmail1"
                                            aria-describedby="emailHelp">

                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-12 mb-3">
                                    <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                        <option value="" selected="">Choose a Location</option>
                                        <option value="">Pratipada</option>
                                        <option value="">Dwitiya</option>
                                        <option value="">Tritiya</option>
                                        <option value="">Chaturthi</option>
                                        <option value="">Panchami</option>
                                    </select>
                                </div>



                                <div class="col-lg-2 col-md-2 col-sm-12 mb-3">
                                    <button class="filterbtn">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-12 col-md-1 col-lg-1"></div>
                </div>
            </div>

            <!-- <div class="row">
                <div class="col-md-4 col-lg-4 col-sm-12">
                    <h3>1 February, 2025</h3>
                    <div class="tithi d-flex gap-5 py-4">
                        <div class="moon">
                            <img src="images/tritiya-moon.webp" alt="" class="img-fluid ms-4"
                                style="width: 150px;height: 150px;">
                        </div>
                        <div class="descrip">
                            <h4>Tritiyaa Shukla- Paksha,Saturday</h4>
                            <hr style="color: #ffffff;">
                            <h4>Magha Month Shishir,Peengal 2081</h4>
                        </div>


                    </div>

                </div>
                <div class="col-md-8 col-lg-8 col-sm-12">
                    <h3>Auspicious-Inauspicious Timings</h3>

                    <div class="timings gap-3 py-4 px-5">
                        <div class="first-row d-flex gap-3" style="margin: 0px auto;">
                            <div class="pan-time d-flex gap-2">
                                <div class="time-1 p-3" style="width: 20rem;">
                                    <p class="fs-5">Auspicious Timings</p>
                                    <div class="watch d-flex">
                                        <i class="fa-solid fa-clock pt-1 pe-4"></i>
                                        <p>12:01 PM - 12:47 PM</p>
                                    </div>
                                </div>
                            </div>
                            <div class="pan-time d-flex gap-2">
                                <div class="time-1 p-3" style="width: 20rem;">
                                    <p class="fs-5">Gulik kaal</p>
                                    <div class="watch d-flex">
                                        <i class="fa-solid fa-clock pt-1 pe-4"></i>
                                        <p>06:37 AM - 08:04 AM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="second-row d-flex gap-3 mt-4" style="margin: 0px auto;">
                            <div class="pan-time d-flex gap-2">
                                <div class="time-1 p-3" style="width: 20rem;">
                                    <p class="fs-5">Rahu kaal</p>
                                    <div class="watch d-flex">
                                        <i class="fa-solid fa-clock pt-1 pe-4"></i>
                                        <p>09:30 AM - 10:57 AM</p>
                                    </div>
                                </div>
                            </div>
                            <div class="pan-time d-flex gap-2">
                                <div class="time-1 p-3" style="width: 20rem;">
                                    <p class="fs-5">Yamghant kaal</p>
                                    <div class="watch d-flex">
                                        <i class="fa-solid fa-clock pt-1 pe-4"></i>
                                        <p>01:50 PM - 03:17 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="container pt-3">
            <div class="row">
                <!-- Panchang Summary -->
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <h4>1 December, 2025</h4>
                    <div class="tritiya d-flex pt-3 pb-3" style="background-color:#1650a6; border-radius:10px;">
                        <img src="https://kashiedarshan.com/asset/images/tritiya-moon.png" class="img-fluid justify-content-center pt-3 animate-spin" style="height: 150px; width: 150px;" alt="">
                        <div class="tritiya-para">
                            <div class="shula-panchang">
                                <p class="shukla" style="font-size: 1.5rem;color:#ffffff">
                                    Tritiyaa Shukla-Paksha, Saturday
                                </p>
                            </div>
                            <div class="panchangline">
                                <img src="https://kashiedarshan.com/asset/images/panchang-line.png" class="img-fluid pb-2 w-75" alt="">
                            </div>
                            <div class="magha-panchang">
                                <p class="magha" style="font-size: 1.3rem;color:#ffffff">
                                    Magha Month Shishir, Peengal 2081
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auspicious Timings -->
                <div class="col-lg-8 col-md-8 col-sm-12">
                    <h4>Auspicious-Inauspicious Timings</h4>
                    <div class="panchang-time">
                        <div class="time-row1">
                            <div class="kal-first d-flex pt-3">
                                <div class="Auspicious-Timings" style="color:#ffffff">
                                    <div class="kalchakra" style="padding-top: 0.5rem; padding-left:1rem">
                                        <p>Auspicious Timings</p>
                                        <div class="wattch-icon d-flex">
                                         <i class="fa-regular fa-clock"></i>
                                            <p>12:01 PM -
                                                12:47 PM</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="Auspicious-Timings" style="color:#ffffff">
                                    <div class="kalchakra" style="padding-top: 0.5rem; padding-left:1rem">
                                        <p>Gulik kaal</p>
                                        <div class="wattch-icon d-flex">
                                           <i class="fa-regular fa-clock"></i>
                                            <p>06:37 AM -
                                                08:04 AM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="time-row2">
                            <div class="kal-first d-flex pt-3 pb-3">
                                <div class="Auspicious-Timings" style="color:#ffffff">
                                    <div class="kalchakra" style="padding-top: 0.5rem; padding-left:1rem">
                                        <p>Rahu kaal</p>
                                        <div class="wattch-icon d-flex">
                                           <i class="fa-regular fa-clock"></i>
                                            <p>09:30 AM -
                                                10:57 AM</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="Auspicious-Timings" style="color:#ffffff">
                                    <div class="kalchakra" style="padding-top: 0.5rem; padding-left:1rem">
                                        <p>Yamghant kaal</p>
                                        <div class="wattch-icon d-flex">
                                            <i class="fa-regular fa-clock"></i>
                                            <p>01:50 PM -
                                                03:17 PM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Auspicious Timings -->
            </div>
        </div>


        </div>
    </div>

    <!-- Slider 2 end  -->


     <!-- Slider 3 start  -->

    <div class="panchang-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-8 col-sm-12 pt-5">
                    <p style="color:#AC0205" class="fs-2 fw-bold">Aaj ka Panchang</p>
                    <p style="color:#FE9124">Location</p>
                    <img src="frontend_images/panchang1.webp" alt="" class="img-fluid">
                    <div class="row py-4">
                        <div class="col-md-3 col-sm-12 col-lg-3 mb-2">
                            <img src="frontend_images/sunrise.webp" alt="" class="img-fluid">
                        </div>
                        <div class="col-md-3 col-sm-12 col-lg-3 mb-2">
                            <img src="frontend_images/sunset.webp" alt="" class="img-fluid">
                        </div>
                        <div class="col-md-3 col-sm-12 col-lg-3 mb-2">
                            <img src="frontend_images/moonrise.webp" alt="" class="img-fluid">
                        </div>
                        <div class="col-md-3 col-sm-12 col-lg-3 mb-2">
                            <img src="frontend_images/moonset.webp" alt="" class="img-fluid">
                        </div>
                    </div>
                    <img src="frontend_images/panchang1.webp" alt="" class="img-fluid">
                </div>
                <div class="col-md-12 col-lg-4 col-sm-12 pt-5">
                    <p style="color:#AC0205" class="fs-2 fw-bold">Upcoming Festival</p>
                    <div class="holiday-list">
                        <ul class="list-unstyled">
                            <li>2 February, 2025
                                <b> Ganesha Jayanti</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>3 February, 2025
                                <b> Vinayaka Chaturthi</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>4 February, 2025
                                <b> Skanda Sashti</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>5 February, 2025
                                <b>
                                    Ratha Saptami</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>6 February, 2025
                                <b>
                                    World Cander Day</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>7 February, 2025
                                <b>
                                    Bhishma Ashtami</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                             <li>7 February, 2025
                                <b>
                                   Masik Durgashtami</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                            <li>8 February, 2025
                                <b>
                                    
Brahma SAvarni Manvadi</b>
                            </li>
                            <img src="frontend_images/panchang2.webp" alt=" " class="img-fluid">
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <!-- Slider 3 end  -->

@include('Frontend.layout.footer')

</body>
</html>