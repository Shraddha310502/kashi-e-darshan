<!DOCTYPE html>
<html lang="en">
<head>
    

@include('Frontend.layout.link')
 

 <script>
$(document).ready(function(){
    $('.faq-header').click(function(){
        $(this).parent('.faq').toggleClass('active');
    });
});
</script>

</head>
<body>
    
@include('Frontend.layout.header')

 <!-- Slider 1 start  -->
    <div class="ask-section">
        <div class="container">
            <div class="row">

                <div class="col-sm-5">
                    <h2 class="text3">Ask Kashi Pandit</h2>
                    <h2 class="text4">Spiritual guidance from
                        authentic Varanasi priests.</h2>
                </div>
                <div class="col-sm-7"></div>
            </div>
        </div>
    </div>


    <!-- Slider 1 end  -->


 <!-- Slider 2 start  -->

    <div class="ques">
        <div class="container">
            <div class="row">
                <div class="col-md-6 pt-2">
                    <div class="ask-content" align="center">
                        <h2 style="color: #ffffff;">₹99 (for 1 Question)</h2>
                    </div>

                </div>
                <div class="col-md-2"></div>
                <div class="col-md-4 pt-2">
                    <div class="ask-btn" align="center">
                        <button class="btn text-light" style="background-color:  #FFE23B;">Ask Now</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Slider 2 end  -->

  <!-- SLider 3 start  -->

    <div class="ask-banner">
        <div class="p-5 ask-container">
            <div class="row">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3 text-end">
                            <h2 style="color: #ffffff;">Ask Question</h2>
                        </div>
                        <div class="col-md-8">
                            <hr>
                        </div>
                        <div class="col-md-1"></div>
                    </div>

                    <div class="row mt-4">
                        <!-- <div class="col-md-1"></div> -->
                        <div class="col-md-12">
                            <div class="card bg-white rounded rounded-3 p-5" style="border: none;">

                                <div class="row">

                                    <div class="col-md-8 mb-3">

                                        <form action="">
                                            <div class="d-flex gap-4">
                                                <div class="mb-4">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label contact-label">Name</label>
                                                    <input type="text" class="form-control contact-input contact"
                                                        id="exampleFormControlInput1" placeholder="Enter Your full name"
                                                        name="name">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label contact-label">Birth Time</label>
                                                    <input type="time" class="form-control contact-input contact"
                                                        id="exampleFormControlInput1" placeholder="Enter Your full name"
                                                        name="name">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label contact-label">Birth Date</label>
                                                    <input type="date" class="form-control contact-input contact"
                                                        id="exampleFormControlInput1" placeholder="Enter Your full name"
                                                        name="name">
                                                </div>


                                            </div>

                                            <div class="mb-4">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label contact-label">Enter Birth Place</label>
                                                <input type="email" class="form-control contact-input contact1"
                                                    id="exampleFormControlInput1" placeholder="Enter Your birth place"
                                                    name="email" >
                                            </div>
                                            <div class="mb-4">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label contact-label">Email Address</label>
                                                <input type="email" class="form-control contact-input contact1"
                                                    id="exampleFormControlInput1" placeholder="Enter Your email"
                                                    name="email">
                                            </div>

                                            <div class="mb-3">
                                                <label for="exampleFormControlTextarea1"
                                                    class="form-label contact-label">Type a Question Here
                                                </label>
                                                <textarea class="form-control contact-area contact2"
                                                    id="exampleFormControlTextarea1" rows="3"></textarea>
                                            </div>
                                            <div class="mb-2 mt-4 d-flex justify-content-center">
                                                <button class="participate py-2 fs-5 text-warning"
                                                    style="background-color: #590213;">
                                                    Ask Now
                                                </button>
                                            </div>


                                        </form>
                                    </div>
                                    <div class="col-md-4 mb-3">

                                        <div class="mobile">
                                            <div class="mb-4">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label contact-label">Mobile Number</label>
                                                <input type="number" class="form-control contact-input mobile-section"
                                                    id="exampleFormControlInput1" name="mobile">
                                            </div>
                                            <div class="line d-flex justify-content-center">
                                                <hr style="width: 80%;">
                                            </div>
                                            <div class="d-flex">
                                                <p style="font-size: 18px;">Payment Details</p>
                                            </div>
                                             <div class="d-flex" style="justify-content: space-between;">
                                                <p style="font-size: 18px;">Order Subtotal</p>
                                                <p>Rs. 0</p>
                                            </div>
                                             <div class="line d-flex justify-content-center">
                                                <hr style="width: 80%;">
                                            </div>
                                            <div class="d-flex" style="justify-content: space-between;">
                                                <p style="font-size: 18px;">Total Payable</p>
                                                <p>Rs. 0.00</p>
                                            </div>
                                             <div class="mb-2 mt-4 d-flex justify-content-center">
                                                <button class="participate py-2 fs-5 text-warning"
                                                    style="background-color: #590213;">
                                                    Pay Now
                                                </button>
                                            </div>

                                        </div>



                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- <div class="col-md-1"></div> -->
                    </div>

                    <div class="row my-4">
                        <div class="col-md-5 text-end">
                            <h3 style="color: #ffffff;">Suggested Question to Explore(Pick Any)</h3>
                        </div>
                        <div class="col-md-6">
                            <hr>
                        </div>
                        <div class="col-md-1"></div>
                    </div>

                    <div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12">
        <div class="faq-container">
            <div class="faq">
                
                    <div class="faq-header">
                        <h3 >Which is the right path for me?</h3>
                        <span class="chev">+</span>
                    </div>
               
                <div class="faq-content">
                    <p>Your path depends on your interests, goals, and what you're passionate about. Explore different options and find what aligns with your core values.</p>
                </div>
            </div>

            <div class="faq">
              
                    <div class="faq-header">
                        <h3>Where and what is my potential?</h3>
                        <span class="chev">+</span>
                    </div>
            
                <div class="faq-content">
                    <p>Your potential is limitless, but it lies in areas that excite you the most. Start by discovering your strengths and weaknesses to unlock it.</p>
                </div>
            </div>

            <div class="faq">
                
                    <div class="faq-header">
                        <h3>Do people around me like me?</h3>
                        <span class="chev">+</span>
                    </div>
               
                <div class="faq-content">
                    <p>Genuine connections come from being yourself. When you're kind, respectful, and authentic, people naturally appreciate you.</p>
                </div>
            </div>

            <div class="faq">
              
                    <div class="faq-header">
                        <h3>Which gemstone is suitable for me?</h3>
                        <span class="chev">+</span>
                    </div>
              
                <div class="faq-content">
                    <p>The right gemstone depends on your zodiac sign or personal preference. Consult an astrologer or gemstone expert for personalized advice.</p>
                </div>
            </div>

            <div class="faq">
                
                    <div class="faq-header">
                        <h3>Does my future hold success?</h3>
                        <span class="chev">+</span>
                    </div>
                
                <div class="faq-content">
                    <p>Success is subjective and depends on your dedication, hard work, and how you define it. Stay focused, and your future can be as bright as you desire.</p>
                </div>
            </div>

            <div class="faq">
               
                    <div class="faq-header">
                        <h3>What do stars say about my life?</h3>
                        <span class="chev">+</span>
                    </div>
              
                <div class="faq-content">
                    <p>Astrology suggests that stars influence your life's path. However, it is essential to take control of your actions to shape your destiny.</p>
                </div>
            </div>
        </div>
    </div>
</div>







                </div>
            </div>

        </div>
    </div>

    <!-- Slider 3 end  -->


<!-- Slider 4 start  -->












@include('Frontend.layout.footer')













</body>
</html>