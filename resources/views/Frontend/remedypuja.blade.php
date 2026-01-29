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
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Remedy Puja</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->


    <!-- Slider 2 start  -->

    <div class="puja-selection mt-5">

        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-5 col-lg-5">

                    <div>
                        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset('pujaimages/'.$item->puja_file) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('pujaimages/'.$item->puja_file) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('pujaimages/'.$item->puja_file) }}" class="d-block w-100"
                                        alt="...">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>

                    <div class="participateimg d-flex">
                            <img class="img-fluid imagepart" src="{{asset('pujaimages/'.$item->puja_file)}}" alt="">
                            <img class="img-fluid imagepart" src="{{asset('pujaimages/'.$item->puja_file)}}" alt="">
                            <img class="img-fluid imagepart" src="{{asset('pujaimages/'.$item->puja_file)}}" alt="">
                            <img class="img-fluid imagepart" src="{{asset('pujaimages/'.$item->puja_file)}}" alt="">
                        </div>


                </div>
                <div class="col-sm-12 col-md-7 col-lg-7 px-5">
                    <h2 style="color:#AC0205;">{{$item->puja_name}}</h2>
                    <p class="my-4" style="text-align:justify;">{{$item->puja_description}}</p>

                    <hr>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">

                            <h6 class="tem-sel">Temple</h6>
                            <select name="" id="" class="inputpuja" placeholder="Select a temple">
                                <option value="" selected="">Select a temple</option>
                                <option value="">OMKARESHWAR TEMPLE</option>
                                <option value="">BHIMASHANKAR TEMPLE</option>
                                <option value="">NAAGESHWAR TEMPLE</option>
                                <option value="">GRISHNESHWAR TEMPLE</option>
                                <option value="">TARAKESHWAR TEMPLE</option>

                            </select>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-6 ">
                            <h6 class="tem-sel">Select Puja Package</h6>
                            <select name="" id="" class="inputpuja" placeholder="Select a Package">
                                <option value="" selected="">Select a package</option>
                                <option value="">Individual Puja - 1 /-</option>
                                <option value="">Partner Puja - 1251 /-</option>
                                <option value="">Famiy Puja - 2001 /-</option>


                            </select>

                        </div>

                    </div>
                    <br>
                    <hr>

                    <div class="d-flex justify-content-end gap-3">

                    <a href="" type="button" class="rempuja1" >Add Puja</a>
                    <a href="" type="button" class="rempuja2" >Book Now</a>

                    </div>
                </div>








            </div>




</div>














            <!-- Slider 2 end  -->



            <!-- Slider 3 start  -->




            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12">

                    <hr>

                  <div class="anchors d-flex flex-wrap justify-content-between pb-1">
 <a href="#" class="nav-link anchor active1" onclick="openTab(event, &quot;about-puja&quot;)">About Puja</a>
<a href="#" class="nav-link anchor" onclick="openTab(event, &quot;puja-benefits&quot;)">Benefits</a>
<a href="#" class="nav-link anchor" onclick="openTab(event, &quot;puja-process&quot;)">Process</a>
<a href="#" class="nav-link anchor" onclick="openTab(event, &quot;temple-details&quot;)">Temple Detail</a>
<a href="#" class="nav-link anchor" onclick="openTab(event, &quot;puja-package&quot;)">Package</a>
<a href="#" class="nav-link anchor" onclick="openTab(event, &quot;review-puja&quot;)">Review</a>


</div>




                     <hr>

                  
                    </div>
                </div>
            </div>

            <div class="container pb-4">
        
                <div class="row">
                         <!-- About puja section starts  -->

                         <div  id="about-puja" style="display:block;" class="tab-content" >
                              <p class="abt">About</p>
                              <p class="abt-para">{{$item->about_puja}}</p>
                         </div>

                         <!-- Puja section start  -->


                         <div id="puja-benefits" style="display:none;" class="tab-content">
                              <h1 class="text-center" style="color:#AC0205;">Puja Benefits</h1>
                              <div class=" benefits-wrapper cards d-flex gap-3 my-5">
                                <div class="benefit-card card-one shadow p-4 mb-3" style="background-color:#e6cfe7;border-radius:20px;">
                                     <div class="round text-center">
                                        <img src="{{asset('frontend_images/bag (1).png')}}" alt="" class="img-fluid">
                                     </div>

                                     <h5 class="text-center fw-bold">{{$item->benefit_title_1}}</h5>
                                     <p class="card-para">{{$item->benefit_description_1}}</p>
                                </div>
                                <div class="benefit-card card-two shadow p-4 mb-3" style="background-color:#cfdbe7;border-radius:20px;" >
                                    <div class="round">
                                        <img src="{{asset('frontend_images/bag2.png')}}" alt="" class="img-fluid ">
                                     </div>

                                     
                                     <h5 class="text-center fw-bold">{{$item->benefit_title_2}}</h5>
                                     <p class="card-para">{{$item->benefit_description_2}}
</p>
                                </div>
                                <div class="benefit-card card-three shadow p-4 mb-3" style="background-color:#eecccd;border-radius:20px;">
 <div class="round">
                                        <img src="{{asset('frontend_images/bag3.png')}}" alt="" class="img-fluid">
                                     </div>

                                    
                                     <h5 class="text-center fw-bold">
{{$item->benefit_title_3}}
</h5>
                                     <p  class="card-para">{{$item->benefit_description_3}}</p>
                                </div>
                              </div>
                            </div>

                            <!-- Puja Process start  -->

                            <div id="puja-process" style="display:none;" class="tab-content">
                                   
                            <h1 class="abt">Puja Process</h1>

                            <img src="{{asset('frontend_images/pujaprocess.svg')}}" alt="" class="img-fluid">


                            </div>

                            <!-- temples details start  -->

                            <div  id="temple-details" style="display: none;"  class="tab-content">
                <div class="puja-process">
                    <div class="container">
                        <div class="row">
                            <p class="abt">Temple Details</p>
                        </div>
                    </div>
                    <div class="row d-flex p-3">
                        <div class="col-lg-5 col-md-12 col-sm-12">
                            <img src="{{asset('frontend_images/1748691972_templeimage.webp')}}" class="img-fluid" alt="">
                        </div>
                        <div class="col-lg-7 col-md-12 col-sm-12 px-5">
                            <h1>Omkareshwar Temple, Madhya Pradesh</h1>
                            <p class="temple-description" style="font-size: 0.8rem;text-align:justify;">
                                Omkareshwar Temple is one of the 12 sacred Jyotirlingas of Lord Shiva, located on the serene
                                Mandhata island in Madhya Pradesh. Surrounded by the holy Narmada River, it is a spiritual
                                hub where thousands of devotees seek divine blessings, peace, and inner healing through
                                sacred rituals.
                            </p>
                            <p class="temple-description" style="font-size: 0.8rem;text-align:justify;">
                                The temple is known for its powerful energy and ancient architecture. It attracts pilgrims
                                from all over India who come here to perform Rudrabhishek, Maha Mrityunjay Jaap, and other
                                Shiva pujas for health, prosperity, and salvation.
                            </p>
                            <p class="temple-description" style="font-size: 0.8rem;text-align:justify;">
                                Whether you are visiting physically or participating online, your puja is conducted with
                                full devotion by temple priests, ensuring authenticity and spiritual fulfillment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>



            <!-- puja package start  -->

            <div  id="puja-package" style="display:none" class="tab-content">
                  
             <div class="puja-package">
        <div class="container-fluid">
            <div class="row">
                <div class="pooja pt-5 text-center">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <h1 style="color:#AC0205">Select Puja Package</h1>
                        <img src="{{asset('frontend_images/line.webp')}}" alt="" class="img-fluid" style="width: 350px;">
                    </div>

                </div>
            </div>


            <div class="row mt-5">
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="pack">
                        <div class="package-content1">
                            <div class="pack-head">
                                <h1>Individual Puja</h1>
                                <div class="blank"></div>
                                <p class="rupees">1/-</p>
                            </div>
                            <div class="pack-img">
                                <img src="{{asset('frontend_images/indivisualpuja.webp')}}" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Choose from a variety of sacred puja packages performed by experienced Vedic priests at
                                holy temples in Kashi. Each individual puja is tailored to your needs—whether it’s for
                                health, prosperity, marriage, or spiritual growth.
                            </li>
                           
                          
                           
                        </ul>
                        <div align="center" class="mt-auto mb-4 d-flex justify-content-center">
                            <a href="" class="participate">Participate</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="pack">
                        <div class="package-content2">
                            <div class="pack-head" style="padding: 20px;">
                                <h1>Partner <br> Puja</h1>
                                 <div class="blank"></div>
                                 <p class="rupees">1251/-</p>
                            </div>
                            <div class="pack-img">
                                <img src="{{asset('frontend_images/parnerpuja.webp')}}" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Strengthen your bond and invite divine blessings with our Partner Puja services at Kashi
                                Darshan. Designed for couples, this puja aims to bring harmony, love, and prosperity in
                                your relationship through powerful Vedic rituals.
                            </li>
                           
                           
                          
                        </ul>
                        <div align="center" class="mt-auto mb-4 d-flex justify-content-center">
                            <a href="" class="participate">Participate</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="pack">
                        <div class="package-content3">
                            <div class="pack-head">
                                <h1>Family <br> Puja</h1>
                                 <div class="blank"></div>
                                 <p class="rupees">2001/-</p>
                            </div>
                            <div class="pack-img">
                                <img src="{{asset('frontend_images/familypuja.webp')}}" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4 ">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Bring divine blessings and peace to your entire family with our special Family Puja
                                services at Kashi Darshan. Conducted by expert priests in Varanasi, these rituals are
                                perfect for health, harmony, and overall prosperity.
                            </li>
                           
                           
                           
                        </ul>
                        <div align="center" class="mt-auto mb-4 d-flex justify-content-center">
                            <a href="" class="participate">Participate</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

            </div>

    <!-- review start  -->

    <div  id="review-puja" style="display:none;" class="tab-content">
      <div class="puja-reviews">
        <div class="container pb-4">
            <div class="row">
                <div class="pooja pt-5 text-center">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <h1 style="color:#AC0205">Devotees Reviews</h1>
                        <img src="{{asset('frontend_images/line.webp')}}" alt="" class="img-fluid" style="width: 350px;">
                    </div>

                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-4 mb-3">
                    <div class="box bg-light pt-4 px-4">
                        <div class="review-img d-flex align-items-center justify-content-center">
                            <img src="{{asset('frontend_images/devotes.webp')}}" alt="" class="img-fluid
                       " style="height: 100px;width: 100px;">
                        </div>
                        <div class="review-head p-2 text-center">
                            <h3>Amit Sharma</h3>
                            <h6>Delhi, India</h6>
                            <p style="text-align: justify;">The virtual Rudrabhishek was beautifully conducted. Felt
                                spiritually connected to Kashi from home. Highly recommended for anyone seeking inner
                                peace.</p>
                        </div>


                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="box bg-light">
                        <div class="box bg-light p-4">
                            <div class="review-img d-flex align-items-center justify-content-center">
                                <img src="{{asset('frontend_images/devotes.webp')}}" alt="" class="img-fluid
                       " style="height: 100px;width: 100px;">
                            </div>
                            <div class="review-head p-2 text-center">
                                <h3>Sneha Rao</h3>
                                <h6>Bangalore, India</h6>
                                <p style="text-align: justify;">Participated in the Laghu Rudra Puja. The live-streamed
                                    rituals and timely prasad delivery made it a soulful experience. Will join again!
                                </p>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="box bg-light">
                        <div class="box bg-light p-4">
                            <div class="review-img d-flex align-items-center justify-content-center">
                                <img src="{{asset('frontend_images/devotes.webp')}}" alt="" class="img-fluid
                       " style="height: 100px;width: 100px;">
                            </div>
                            <div class="review-head p-2 text-center">
                                <h3>Rajesh Mehta</h3>
                                <h6>Mumbai, India</h6>
                                <p style="text-align: justify;">Easy booking, authentic rituals, and excellent support
                                    from the Kashi Darshan team. The puja brought immense positivity to my family.</p>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
     

    <!-- related pujas  -->

  

    



                </div>
               
            </div>

            <!-- Slider 3 end  -->


@include('Frontend.layout.footer')









 <script>
function openTab(e, tabId) {
  e.preventDefault();   // anchor click par page refresh na ho

  // hide all sections
  document.querySelectorAll(".tab-content").forEach(x => x.style.display = "none");

  // show selected section
  document.getElementById(tabId).style.display = "block";

  // remove active class from all anchors
  document.querySelectorAll(".anchor").forEach(a => a.classList.remove("active1"));

  // add active to clicked anchor
  e.target.classList.add("active1");
}
</script>


</body>

</html>
