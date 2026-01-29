<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        .head{
           background-color:#590213;
           color:white;
           
        }

        .text{
            font-size:20px;
            
            line-height:50px;
            margin-top:9px ;
            margin-left:100px;
            margin-right:100px;
            
        }
.login-text {
    text-align: center;
    color: #fe9124;
    margin-top: 18px;
    font-size: 35px;
    font-weight: 600;
}

       .container-register-form {
    width: 100%;
    height: 100vh;
    background-image: url('asset/userimage/loginbanner.png');
    background-size: 100% 100%;
    background-repeat: no-repeat;
    padding-top: 2rem;
    padding-bottom: 8rem;
}

        .inputlogin {
      color:rgba(102, 102, 102, 1);
      font-weight:bold;
      font-family:cursive;
      margin: 10px 0px;
}

.one{

        width: 100%;
    border: 1px solid rgba(102, 102, 102, 0.35);
    background-color: rgba(255, 255, 255, 1);
    height: 2.5rem;

    border-radius: 10px;
    padding-left: 1rem;


}

.htt {
    margin-top: 9%;
}

.btnlogin {
    background-color: #FE9124;
    color: rgba(255, 255, 255, 1);
    border-radius: 35px;
    width: 100%;
    height: 2.5rem;
    /* opacity: 25%; */
    font-size: 12pt;
    font-weight: 500;
    text-align: center;
    border: none;
    margin-top:20px;
}

.google,.facebook,.email {
    border: 1px solid #333333;
    border-radius: 30px;
    text-align: center;
    width: 100%;
    
}

.logo {
    height: 24px;
    width: 30px;
}

.horizontal-line1 {
    height: 250px;
    width: 1px;
    background-color: rgba(102, 102, 102, 0.25);
}

    </style>
</head>
<body>
     
<div class="head sticky sticky-top">
    <div class="container-fluid">
        <div class="row ">
            <div class="col-sm-12 d-flex justify-content-between">
            <p class="text"><a href="{{url('/')}}" class="text-white text-decoration-none"><i class="fa-solid fa-arrow-left"></i> Back</a></p>
             <p class="text"><a href="{{url('/login')}}" class="text-white text-decoration-none">Already Have an account ??</a></p>
            </div>
           
        </div>


    </div>
</div>
 

<div class="container-register-form">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <p class="login-text">Register</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-5 col-md-5 col-sm-12 pt-1">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    
                            <form action="{{route('user.store')}}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="" class="inputlogin">Name</label>
                                    <input type="text" name="name" class="form-control one">
                                </div>
                                <div class="mb-3">
                                     <label for="" class="inputlogin">Mobile Number</label>
                                    <input type="number" name="phone" class="form-control one">
                                </div>
                                <div class="mb-3">
                                      <label for="" class="inputlogin">Email</label>
                                    <input type="email" name="email" class="form-control one">
                                </div>
                                <div class="mb-3" >
                                      <label for="" class="inputlogin">Password</label>
                                    <input type="password" name="password" class="form-control one">
                                </div>
                               

                                <div class="mb-3">
                                    <button class="btn btnlogin">Submit</button>
                                </div>
                            </form>
                        </div>
                         <div class="col-lg-2 col-md-2 col-sm-12 pt-4">
                            <div align="center">
                                <div class="horizontal-line1"></div>
                                <p style="color:rgba(51, 51, 51, 1);font-size:14pt;font-weight:400;">Or</p>
                                <div class="horizontal-line1"></div>
                            </div>
                         </div>
                          <div class="col-lg-5 col-md-5 col-sm-12 pt-4 ">
                             <div class="google mb-5" align="center">
                                 <div class="d-flex justify-content-center align-items-center gap-2">
                                        <img src="{{ asset('userimage/Google__G__logo.svg-removebg-preview.png') }}" alt="User image" class="logo">
                                         <p class=" mt-3">Continue with Google</p>
                                 </div>
                             </div>
                             <div class="facebook mb-5" align="center">
                               <div class="d-flex justify-content-center align-items-center gap-2">
                                <img src="{{ asset('userimage/Facebook_f_logo__2019_.svg-removebg-preview.png') }}" alt="User image" class="logo">
                                  <p class=" mt-3" >Continue with Facebook</p>
                               </div>
                             </div>
                             <div class="email mb-5" align="center">
                               <div class="d-flex justify-content-center align-items-center gap-2">
                                 <img src="{{ asset('userimage/gmail-logo-201003176-removebg-preview.png') }}" alt="User image" class="logo">
                                 <p class=" mt-3">Sign up with email</p>
                               </div>
                             </div>
                          </div>
                    </div>
                </div>
                <div class="col-lg-2"></div>
            </div>
           
        </div>
    </div>





</body>
</html>