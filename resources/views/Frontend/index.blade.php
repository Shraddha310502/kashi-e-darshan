<!DOCTYPE html>
<html lang="en">
<head>
   @include('Frontend.layout.link')
   <style>
    .puja {
    display: flex;
    flex-direction: column;
    height: 100%;
}
.card-body {
    display: flex;
    flex-direction: column;
    flex: 1;
}
.participate {
    margin-top: auto;
}
   </style>
</head>
<body>
    
     @include('Frontend.layout.header')


      <!-- Slider Section 1 Start  -->

    <div class="homepage">
        <div class="container">
            <div class="row">
                <!-- <div class="col-sm-1"></div> -->
                <div class="col-sm-5">
                    <h2 class="text text-break">Divine puja services performed by Vedic priests</h2>
                </div>
                <div class="col-sm-7"></div>
            </div>
        </div>
    </div>

    <div class="second-content d-flex p-2">
        <div class="container">
            <marquee behavior="" direction="" scrollamount="10">
                <p>Book Your Puja &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kashi Temple Darshan
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Virtual Pooja Services
                </p>
            </marquee>
        </div>
    </div>

    <!-- Slider section 1 end  -->

      <!-- Slider 2 start  -->


    <div class="container">
        <div class="row">
            <div class="pooja pt-5 text-center">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <h1 style="color:#AC0205">Upcoming Puja</h1>
                    <img src="frontend_images/line.webp" alt="" class="img-fluid" style="width: 350px;">
                    <p class="pooja-content">Experience divine rituals at Kashi Darshan, performed by expert priests for
                        peace and prosperity.
                        Join Aaku Puja, Rudrabhishek, and 108 Vada Mala Archanai. Book online for virtual or in-person
                        participation and receive prasad at your home. Feel the divine energy of Kashi wherever you are.
                    </p>
                </div>

            </div>

        </div>

        <div class="row">
            <div class="row pt-5">
                  @foreach($pujas as $item)
                <div class="col-xl-6 mb-3 d-flex gap-2">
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
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">{{$item->temple_title}}</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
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
                            <div align="center" class="mt-auto d-flex justify-content-center">
                                <a href="{{ route('remedy.puja', $item->id) }}" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
               @endforeach
            </div>


        </div>

        <div class="row mt-3">
            <div class="col-sm-12 d-flex" style="justify-content: space-between;">
                <div class="show">
                   <!-- <p>
 Showing {{ $pujas->firstItem() }} to {{ $pujas->lastItem() }}
 of {{ $pujas->total() }} results
</p> -->
                </div>
               <div class="d-flex justify-content-center mt-4">
    {{ $pujas->links('pagination::bootstrap-5') }}
</div>
            </div>
        </div>


    </div>

    <!-- sLider 2 end  -->


     <!-- SLider 3 start  -->

    <div class="container">
        <div class="row">
            <div class="pooja pt-5 text-center">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <h1 style="color:#AC0205">Chadhava Sewa</h1>
                    <img src="frontend_images/line.webp" alt="" class="img-fluid" style="width: 350px;">
                    <p class="pooja-content">Offer your prayers at Kashi temples through our dedicated Chadhava Sewa.
                        Choose flowers, sweets, and puja items to be offered by temple priests on your behalf.
                        Experience divine connection, peace, and blessings without being physically present. Participate
                        in age-old rituals from anywhere in the world and receive prasad at your doorstep. Book now and
                        make your spiritual offerings to Lord Shiva at the sacred ghats of Varanasi.
                    </p>

                </div>

            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="row mt-5">
                    @foreach($chadhavas as $puja)
                    <div class="col-xl-3 mb-3 gap-2">
                        <div class="puja card-shadow h-100">
                            <div class="puja-img"
                 style="background-image: url('{{ asset('chadhava_images/'.$puja->puja_image) }}');">
                <a href="#" class="heart">
                    <i class="fa-regular fa-heart fs-3"></i>
                </a>
            </div>
                            <div class="puja-blank">

                            </div>
                            <div class="card-body d-flex flex-column">
                                <h2 class="havan-name1">{{$puja->puja_name}}</h2>
                                <p class="puja-title1">{{$puja->puja_title}}</p>
                                <p class="puja-description1">
                                   {{$puja->puja_subtitle}}</p>

                                <hr>
                                <div class="puja-list1 d-flex gap-2">
                                    <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                        style="height: 30px;width: 30px;">
                                    <p class="list-2">{{$puja->temple_title}}</p>
                                </div>
                                <div class="puja-list1 d-flex gap-2">
                                    <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                        style="height: 30px;width: 30px;">
                                    <p class="list-2">{{$puja->temple_description}}</p>
                                </div>
                                <hr>

                                <div class="puja-date1">
                                    <div class="date1">
                                        <p class="dat">{{$puja->date}}</p>
                                    </div>
                                    <div class="time1">
                                        <p class="dat">{{$puja->time}}</p>
                                    </div>
                                </div>
                                <div align="center" class="mt-auto d-flex justify-content-center">
                                    <a href="{{ route('chadhava.offering', $item->id) }}" class="participate1">Participate Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                   
                   
                   

                </div>
            </div>
            <div class="row my-4">
                <div class="col-sm-12 d-flex" style="justify-content: space-between;">
                    <div class="show">
                        <!-- <p class="text-secondary">Showing <span class="fw-bold">1</span> to <span
                                class="fw-bold">2</span> of <span class="fw-bold"> 6</span> results</p> -->
                    </div>
                    <div class="d-flex justify-content-center mt-4">
    {{ $chadhavas->links('pagination::bootstrap-5') }}
</div>
                </div>
            </div>
        </div>



    </div>

    <!-- Slider 3 end  -->

     <!-- Slider 4 start  -->
    <div class="devotional">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12 p-5">
                    <div class="devo-head">
                        <p>The Most Trusted Devotional Platform in <br> India</p>
                    </div>
                    <div class="devo-para">
                        <p> We are dedicated to establishing the most reliable destination for millions of devotees in
                            India
                            and abroad, ensuring they receive the access they have always desired. Committed to serving
                            the
                            devotional needs of millions worldwide, we strive to build the most trusted platform, giving
                            devotees the access they’ve always wanted.</p>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12 p-5">
                    <div class="row">
                        <div class="col-sm-6 col-sm-12 col-md-6 d-flex align-items-center flex-column">
                            <div class="first bg-light">
                                <img src="frontend_images/hand.webp" alt="" style="height: 4.5rem;width: 4.5rem;"
                                    class="img-fluid p-2">
                            </div>
                            <p class="first-para">Uncountable Devotees</p>
                        </div>
                        <div class="col-sm-6 col-sm-12 col-md-6 d-flex align-items-center flex-column">
                            <div class="first bg-light">
                                <img src="frontend_images/star.webp" alt="" style="height: 4.5rem;width: 4.5rem;"
                                    class="img-fluid p-2">
                            </div>
                            <p class="first-para">4.7 Star Rating</p>
                        </div>
                        <div class="col-sm-6 col-sm-12 col-md-6 d-flex align-items-center flex-column">
                            <div class="first bg-light">
                                <img src="frontend_images/country.webp" alt="" style="height: 4.5rem;width: 4.5rem;"
                                    class="img-fluid p-2">
                            </div>
                            <p class="first-para">20+ Countries</p>
                        </div>
                        <div class="col-sm-6 col-sm-12 col-md-6 d-flex align-items-center flex-column">
                            <div class="first bg-light">
                                <img src="frontend_images/agni-pooja.webp" alt="" style="height: 4.5rem;width: 4.5rem;"
                                    class="img-fluid p-2">
                            </div>
                            <p class="first-para">Services

                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slider 4 end  -->

     <!-- Slider 5 start  -->
    <div class="puja-package">
        <div class="container">
            <div class="row">
                <div class="pooja pt-5 text-center">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <h1 style="color:#AC0205">Select Puja Package</h1>
                        <img src="frontend_images/line.webp" alt="" class="img-fluid" style="width: 350px;">
                    </div>

                </div>
            </div>


            <div class="row mt-5">
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="pack">
                        <div class="package-content1">
                            <div class="pack-head">
                                <h1>Individual Puja</h1>
                            </div>
                            <div class="pack-img">
                                <img src="frontend_images/indivisualpuja.webp" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Choose from a variety of sacred puja packages performed by experienced Vedic priests at
                                holy temples in Kashi. Each individual puja is tailored to your needs—whether it’s for
                                health, prosperity, marriage, or spiritual growth.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Experience rituals like Rudrabhishek, Laghu Rudra, and Mahamrityunjaya Jaap with proper
                                vidhi. Book online and witness live rituals or receive video and prasad at home.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Perform personal pujas without being physically present in Varanasi. Your name, gotra,
                                and sankalpam are recited during the rituals as per tradition
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Secure your spiritual fulfillment by selecting the right puja package today and
                                experience the divine energy of Kashi from anywhere.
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
                            </div>
                            <div class="pack-img">
                                <img src="frontend_images/parnerpuja.webp" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Strengthen your bond and invite divine blessings with our Partner Puja services at Kashi
                                Darshan. Designed for couples, this puja aims to bring harmony, love, and prosperity in
                                your relationship through powerful Vedic rituals.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Performed by experienced priests at sacred temples in Varanasi, these rituals include
                                special Sankalpam with both partner names and live streaming options.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Ideal for anniversaries, new beginnings, or spiritual alignment, Partner Puja helps
                                attract positive energies and divine grace into your life.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Book online from anywhere and participate virtually in this sacred ceremony from the
                                comfort of your home. Embrace the blessings of Kashi together.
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
                            </div>
                            <div class="pack-img">
                                <img src="frontend_images/familypuja.webp" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                        </div>
                        <ul class="nav flex-column p-4 ">
                            <li class="nav-item">
                                <label for="" class="ni"></label>
                                Bring divine blessings and peace to your entire family with our special Family Puja
                                services at Kashi Darshan. Conducted by expert priests in Varanasi, these rituals are
                                perfect for health, harmony, and overall prosperity.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Performed with the names and gotras of each family member, the puja follows strict Vedic
                                traditions for maximum spiritual benefit.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Family Puja is ideal for auspicious occasions, ancestral offerings, and family
                                well-being. Each ceremony is streamed live for full transparency and engagement.
                            </li>
                            <li class="nav-item pt-3">
                                <label for="" class="ni"></label>
                                Book now to invoke divine protection and positive energy for your loved ones. Let the
                                sacred power of Kashi guide your family toward happiness and success.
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


    <!-- Slider 5 end  -->


    <!-- Slider live start  -->


 <div class="live-broadcast py-5">


 <div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-6">
            <div class="live-head p-5">
                <h1 style="color:#AC0205">Live Watch Broadcast</h1>
                <img src="frontend_images/line.webp" alt="" class="img-fluid" style="width: 350px;">
                <p class="live-para mt-4 text-break ">Experience the Divine Energy with Our Live Puja & Hawan Streaming Join devotees from around the world through live-streamed pujas and sacred hawans conducted at renowned temples across India. Whether it's a special festival, weekly ritual, or personalized offering, Shrine Darshan brings you closer to the spiritual realm — wherever you are. Participate in live aarti, mantra chanting, and sacred fire offerings performed by learned priests in real-time. Strengthen your spiritual connection, seek divine blessings, 
                    and feel the energy of the rituals from the comfort of your home.</p>

                    <div class="live-button d-flex mt-4 justify-content-end">
                        <button><a href="" class="participate">Live Watch</a></button>
                    </div>
            </div>
        </div>
         <div class="col-sm-12 col-md-6 col-lg-6 text-center">
             <img src="{{asset('frontend_images/temples5.png')}}" class="img-fluid mt-3" alt="" style="height:400px;width:500px;border:1px solid black;border-radius:12px;">
         </div>
    </div>
 </div>
 </div>













    <!-- Sliderlive end  -->

     <!-- Slider 6 start  -->

    <div class="puja-reviews">
        <div class="container pb-4">
            <div class="row">
                <div class="pooja pt-5 text-center">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <h1 style="color:#AC0205">Devotees Reviews</h1>
                        <img src="frontend_images/line.webp" alt="" class="img-fluid" style="width: 350px;">
                    </div>

                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-4 mb-3">
                    <div class="box bg-light pt-4 px-4">
                        <div class="review-img d-flex align-items-center justify-content-center">
                            <img src="frontend_images/devotes.webp" alt="" class="img-fluid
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
                                <img src="frontend_images/devotes.webp" alt="" class="img-fluid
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
                                <img src="frontend_images/devotes.webp" alt="" class="img-fluid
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
    <!-- Slider 6 end  -->

      <!-- Slider 7 start  -->

    <div class="ask bg-warning py-4">
        <div class="container">
            <div class="row">

                <div class="col-sm-6">
                    <div class="ask-head">
                        <h2 class="fw-bold" style="color: #59021;">Ask a Question</h2>
                        <p style="color:#59021;font-size:18px">Get answers to your spiritual queries, puja bookings, temple rituals,
                            and Kashi Darshan services with expert guidance.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="butt">
                        <a href="" class="participate">Ask Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- SLider 7 end  -->






     @include('Frontend.layout.footer')

</body>
</html>