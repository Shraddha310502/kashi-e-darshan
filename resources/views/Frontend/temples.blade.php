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

.pooja-img-first1{
    background-image:url('frontend_images/1748691972_templeimage.webp');
            height: 300px;
            width:100%;
            background-size:100% 100%;
            position: relative;
}
.pooja-img-second2{
    background-image:url('frontend_images/1748692152_templeimage.webp');
            height: 300px;
            width:100%;
            background-size:100% 100%;
            position: relative;
}

.pooja-img-third{
     background-image:url('frontend_images/1748692548_templeimage.webp');
            height: 300px;
            width:100%;
            background-size:100% 100%;
            position: relative;
}

.pooja-img-forth{
    background-image:url('frontend_images/1748692689_templeimage.webp');
            height: 300px;
            width:100%;
            background-size:100% 100%;
            position: relative;


        }

        
.pooja-img-fifth{
     background-image:url('frontend_images/1748692953_templeimage.webp');
            height: 300px;
            width:100%;
            background-size:100% 100%;
            position: relative;
}

.puja{
            border:1px solid black;
            background-color:#FFFFFF;
            width: 100%;
            height: auto;
            border-radius:5px;
            cursor: pointer;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

          .heart{
            position: absolute;
            top:10%;
            left:85%;
            color:white;
        }

        .participate{
    height: 2rem;
    width: 11rem;
    background-color: #AC0205;
    border-radius: 5px;
    border: none;
    text-decoration: none;
    color: rgba(255, 255, 255, 1);
    font-size: 0.9rem;
    display: flex;
    justify-content: center;
    align-items: center;
}

.havan-name{
    text-align:center;
    color:rgba(89, 2, 19, 1);
    font-size:13pt;
}
.puja-title{
    font-weight:bold;
    font-size:22px;
    padding-top:15px;
}
.puja-description{
    text-align:justify;
    font-size:12pt;
    color: rgba(0, 0, 0, 1);
}
.list-1{
    font-size:11pt;
}

.participate:hover{
   background-color:#FE9124 !important;
    transform: scale(1.05);
    color: white;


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
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Temples</a></li>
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
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Select Gods</option>
                                    <option value="">Lord Shiva</option>
                                    <option value="">Lord Vishnu</option>
                                    <option value="">Goddess Lakshmi</option>
                                    <option value="">Goddess Durga</option>
                                    <option value="">Lord Ganesha</option>

                                </select>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-12 mb-3">
                                <select name="" id="" class="inputpuja" placeholder="Please Select a Remedy">
                                    <option value="" selected="">Locations</option>
                                    <option value="">Pratipada</option>
                                    <option value="">Dwitiya</option>
                                    <option value="">Tritiya</option>
                                    <option value="">Chaturthi</option>
                                    <option value="">Panchami</option>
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
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja puja1 card-shadow">
                        <div class="pooja-img-first1 img-bg">
                            <a href="" class="heart"><i class="fa-regular fa-heart fs-1"></i></a>
                        </div>
                        <div class="puja-blank">
                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">OMKARESHWAR TEMPLE</h2>
                            <p class="puja-title">Omkareshwar Temple, Madhya Pradesh</p>
                            <p class="puja-description">
                                Sacred Jyotirlinga shrine on the Narmada River, revered for divine blessings.</p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">Pilgrims visit for spiritual peace and to perform traditional pujas.</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Book online rituals or prasad delivery with verified Omkareshwar priests.</p>
                            </div>
                            
                            
                            <div align="center" class="mt-3 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow">
                        <div class="pooja-img-second2 img-bg">

                            <a href="" class="heart"><i class="fa-regular fa-heart fs-1"></i></a>
                        </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">BHIMASHANKAR TEMPLE</h2>
                            <p class="puja-title">Bhimashankar Temple Maharastra</p>
                            <p class="puja-description">A sacred Jyotirlinga temple nestled in the Sahyadri hills, known for divine energy.
                            </p>
                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">Devotees perform pujas for health, prosperity, and spiritual growth.</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Book Bhimashankar pujas online with prasad delivery to your doorstep.</p>
                            </div>
                            
                            
                            <div align="center" class="mt-5 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow h-100">
                        <div class="pooja-img-third img-bg">

                            <a href="" class="heart"><i class="fa-regular fa-heart fs-3"></i></a>
                        </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">NAAGESHWAR TEMPLE</h2>
                            <p class="puja-title">Naageshwar Temple, Gujrat</p>
                            <p class="puja-description">
                                Naageshwar Jyotirlinga is a powerful temple dedicated to Lord Shiva, near Dwarka.</p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1 pt-2">Devotees visit for protection from negativity and spiritual awakening.</p>
                            </div>
                            <div class="puja-list d-flex gap-2 pt-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Book online puja services at Naageshwar Temple with home prasad delivery.</p>
                            </div>
                            

                           
                            <div align="center" class="mt-5 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow h-100">
                        <div class="pooja-img-forth img-bg">


                            <a href="" class="heart"><i class="fa-regular fa-heart fs-3"></i></a>
                        </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">GRISHNESHWAR TEMPLE</h2>
                            <p class="puja-title">Grishneshwar Temple, Maharashtra</p>
                            <p class="puja-description">
                                Grishneshwar Jyotirlinga is one of the 12 sacred shrines dedicated to Lord Shiva in India. Located near Ellora Caves, it draws countless devotees each year.
                            </p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Experience divine blessings with online puja bookings, special rituals, and prasad delivery from this holy site.</p>
                            </div>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Connect with Grishneshwar Temple through Kashi E-Darshan for a spiritually fulfilling journey.</p>
                            </div>
                            

                           
                            <div align="center" class="mt-5 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    <div class="puja card-shadow h-100">
                        <div class="pooja-img-fifth img-bg">

                            <a href="" class="heart"><i class="fa-regular fa-heart fs-3"></i></a>
                        </div>
                        <div class="puja-blank">

                        </div>
                        <div class="card-body">
                            <h2 class="havan-name">TARAKESHWAR TEMPLE</h2>
                            <p class="puja-title">Tarakeshwar Temple, West Bengal
                            </p>
                            <p class="puja-description">
                               Tarakeshwar is a revered Shiva temple attracting devotees for its spiritual significance and serene surroundings.
                            </p>

                            <hr>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/1742807920_templeimage.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Join online puja services and experience blessings from this sacred site.</p>
                            </div>
                            <div class="puja-list d-flex gap-2">
                                <img src="frontend_images/uiw_date.webp" alt="" class="img-fluid"
                                    style="height: 30px;width: 30px;">
                                <p class="list-1">Book your Tarakeshwar puja through Kashi E-Darshan for divine grace and peace.</p>
                            </div>
                            

                            
                            <div align="center" class="mt-5 d-flex justify-content-center">
                                <a href="" class="participate">Participate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mb-3 d-flex gap-2">
                    
                </div>
            </div>
        </div>
    </div>
<!-- Slider 2 end  -->



@include('Frontend.layout.footer')




</body>
</html>