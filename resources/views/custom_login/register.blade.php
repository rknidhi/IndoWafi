
<!DOCTYPE html>
<html lang="zxx">


<head>
    
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <!-- External CSS libraries -->
    <link type="text/css" rel="stylesheet" href="{{ asset('loginassets/assets/css/bootstrap.min.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('loginassets/assets/fonts/font-awesome/css/font-awesome.min.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('loginassets/assets/fonts/flaticon/font/flaticon.css') }}">

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{ asset('loginassets/assets/img/') }}" type="image/x-icon" >

    <!-- Google fonts -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800%7CPoppins:400,500,700,800,900%7CRoboto:100,300,400,400i,500,700">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link type="text/css" rel="stylesheet" href="{{ asset('loginassets/assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" id="style_sheet" href="{{ asset('loginassets/assets/css/skins/default.css') }}">

</head>
<body id="top">


<!-- Login  start -->
<div class="login-25">
    <div class="container">
        <div class="col-md-12 pad-0">
            <div class="row login-box-9">
                <div class="col-lg-6 col-sm-12 col-pad-0 align-self-center form-column">
                    <div class="login-inner-form">
                        <div class="details">
                            <div class="logo-2 clearfix">
                                <a href="#">
                                    <img src="{{ asset('loginassets/assets/img/logos/wafi-education.png') }}" alt="logo" style="">
                                </a>
                            </div>
                            <h3>Sign Into Your Account</h3>
                            <form method="POST" action="{{ route('register') }}">
                              @csrf
                                <div class="form-group form-box">
                                    <input type="text" id="name" name="name" class="form-control" placeholder="Full Name" aria-label="Full Name" value="{{ old('name') }}" required autofocus>
                                </div>
                                <div class="form-group form-box">
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" aria-label="Email Address" value="{{ old('email') }}" required>
                                </div>
                                <div class="form-group form-box">
                                    <input type="password" name="password" class="form-control" autocomplete="off" placeholder="Password" aria-label="Password"  required>
                                </div>
                                <div class="form-group form-box">
                                    <input type="password" name="password_confirmation" class="form-control" autocomplete="off" placeholder="Confirm Password" aria-label="Confirm Password">
                                </div>
                                <div class="checkbox form-group form-box clearfix">
                                    <div class="form-check checkbox-theme">
                                        <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#">Forgot Password</a>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn-md btn-theme w-100">Login</button>
                                </div>
                            </form>
                            <p>Already a member? <a href="{{ route('login') }}"> Login here</a></p>
                        </div>
                        @if ($errors->any())
                          <div class="error">
                              @foreach ($errors->all() as $error)
                                  <p>{{ $error }}</p>
                              @endforeach
                          </div>
                      @endif
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-pad-0 bg-img align-self-center video-column">
                    <div class="inner">
                        <!-- <h3 class="animate-charcter">Welcome To Wafi Media</h3> -->
                    <div class="video-box">
            <video autoplay muted loop playsinline controls width="480" height="300">
                <source src="{{ asset('loginassets/assets/img/demo.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
                    
                    </div>
                       
                        <div class="clearfix"></div>
                        <!-- <ul class="social-list clearfix">
                            <li><a href="#" class="facebook-bg">Facebook</a></li>
                            <li><a href="#" class="twitter-bg">Twitter</a></li>
                            <li><a href="#" class="google-bg">Google</a></li>
                        </ul> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Login  end -->

<!-- External JS libraries -->
<script src="{{ asset('loginassets/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('loginassets/assets/js/popper.min.js') }}"></script>
<script src="{{ asset('loginassets/assets/js/bootstrap.bundle.min.js') }}"></script>
<!-- Custom JS Script -->

</body>


</html>