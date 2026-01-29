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

.get{
    color:#AC0205;
    text-align:center;
    font-size:1.2rem;
    font-weight:600;
}

.untect{
    
        height: 1.2px;
    width: 8rem;
    background-color: #AC0205;
    display: flex;
    margin-left: 43%;
}

.contact-input{
    width: 100%;
    height: 3rem;
    padding:1rem;
    border:2px solid gray;
    border-radius:10px;
}

.contact-area{
     width: 100%;
    padding:1rem;
    border:2px solid gray;
    border-radius:10px;
}

.contact-label{
    font-weight:bold;
    color:#590213;
    font-size:18px;
}

.contact{
    width: 17rem;
    border:1px solid rgba(241, 195, 56, 0.7);
    height: 2.5rem ;
}

.contact1{
    width: 100%;
    border:1px solid rgba(241, 195, 56, 0.7);
    height: 2.5rem ;
}
.contact2{
    width: 100%;
    padding:1rem;
    border:1px solid rgba(241, 195, 56, 0.7);
    border-radius:10px;
}

.mobile{
     width: 100%;
    padding:1rem;
    border:1px solid rgba(241, 195, 56, 0.7);
    border-radius:10px;
    height: auto;
}
.mobile-section{
    width: 100%;
    height: 2.5rem;
    padding:1rem;
     border:1px solid rgba(241, 195, 56, 0.7);
    border-radius:10px;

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
                    <li class="breadcrumb-item" aria-current="page"><a href="" class="bread">Contact Us</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Slider 1 end  -->

      <!-- Slider 2 start  -->
    <div class="contact-section mb-5">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="puja-box-one p-3">

                        <h1 style="color:#AC0205" class="p-3">Contact Us</h1>


                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="card bg-white shadow rounded rounded-3 p-5" style="border: none;">
                        <div class="justify-content-center">
                            <p class="get">Get In Touch</p>
                            <div class="untect"></div>
                        </div>
                        <div class="row">
                            <p style="color:rgba(46,46,46,1);font-weight:500;">Leave us a message</p>
                            <div class="col-md-6 mb-3">

                                <form action="">
                                    <div class="mb-4">
                                        <label for="exampleFormControlInput1" class="form-label contact-label">Name</label>
                                        <input type="text" class="form-control contact-input"
                                            id="exampleFormControlInput1" placeholder="First_Name Last_Name"
                                            name="name">
                                    </div>
                                    <div class="mb-4">
                                        <label for="exampleFormControlInput1" class="form-label contact-label">Email</label>
                                        <input type="email" class="form-control contact-input"
                                            id="exampleFormControlInput1" placeholder="Email Address" name="email">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlTextarea1" class="form-label contact-label">Your Message
                                        </label>
                                        <textarea class="form-control contact-area" id="exampleFormControlTextarea1"
                                            rows="3"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <button class="participate w-100 py-4 fw-bold fs-5">
                                            Send
                                        </button>
                                    </div>


                                </form>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex gap-3 mb-3">
                                    <i class="fa-solid fa-location-dot fs-4"></i>
                                    <p>123, Building No., Street Name, Land Mark, City Name, State Name, Pincode</p>
                                </div>
                                <div class="d-flex gap-3 mb-3">
                                    <i class="fa-solid fa-phone fs-4"></i>
                                    <p>+91-999-999-9999 <br>
                                        +91-999-999-9999</p>
                                </div>
                                <div class="d-flex gap-3 mb-3">
                                    <i class="fa-solid fa-envelope fs-4"></i>
                                    <p>info@kashidarshan.com</p>
                                </div>
                                <div class="mb-3">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115408.24588682679!2d82.90870724706915!3d25.320739742489604!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398e2db76febcf4d%3A0x68131710853ff0b5!2sVaranasi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1756048496534!5m2!1sen!2sin" width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </div>



    <!-- Slider 2 end  -->




@include('Frontend.layout.footer')

</body>
</html>
