<!DOCTYPE html>
<html lang="en">

<head>
    @include('front_includes.head')
    
    <style>
        /* Float Button Container */
        .whatsapp-float {
            position: fixed;
            right: 50px;
            bottom: 100px;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Icon Image Style */
        .whatsapp-float .whatsapp-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
        }

        /* Add hover animation */
        .whatsapp-float .whatsapp-img:hover {
            /* transform: scale(1.1); */
        }

        @media (max-width: 1024px) {
            .whatsapp-float {
                right: 35px;
                bottom: 100px;
            }

            .whatsapp-float .whatsapp-img {
                width: 50px;
                height: 50px;
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .whatsapp-float {
                right: 40px;
                bottom: 100px;
            }

            .whatsapp-float .whatsapp-img {
                width: 50px;
                height: 50px;
            }
        }

        @media (max-width: 480px) {
            .whatsapp-float {
                right: 35px;
                bottom: 100px;
            }

            .whatsapp-float .whatsapp-img {
                width: 50px;
                height: 50px;
            }
        }
    </style>

    @yield('page_style')
</head>

<body>

    <!-- PAGE LOADING
    ================================================== -->
    <div id="preloader">
        <!-- Page Loader -->
        <div class="loader-mask">
            <div class="loader">
                <div class="round_loader_block">
                    <span class="round_loader"></span>

                    <img src="{{ asset('front_assets/img/logos/logo.png') }}" alt="Loader_Logo" class="loader_logo">
                </div>

                <span class="text_loader">HANCCHATE <span style="color:#2792bd;">SONS IMPEX</span></span>
            </div>
        </div>
    </div>

    <!-- MAIN WRAPPER
    ================================================== -->
    <div class="main-wrapper">

        <!-- ======= Header ======= -->
        <header class="header-style3">
            @include('front_includes.header')
        </header>


        <!-- ============================================================== -->
        <!-- Start Content here -->
        <!-- ============================================================== -->
        @yield('content')
        <!-- end main content-->

        <footer style="background: #f5f5f5;color: #000;">
            @include('front_includes.footer')
        </footer>

    </div>
    
    <a href="https://api.whatsapp.com/send?phone=+919653157077&amp;text=Recently we have seen your website.Kindly connect with us for further details.." class="whatsapp-float" target="_blank" rel="noopener noreferrer"><img class="whatsapp-img" alt="slide" src="{{asset('front_assets/img/whatsapp.gif')}}"></a>

    <!-- SCROLL TO TOP
    ================================================== -->
    <div class="scroll-top-percentage"><span id="scroll-value"></span></div>

    <!-- all js include start -->


    <script src="{{ asset('front_assets/js/jquery.min.js') }}"></script>

    <!-- popper js -->
    <script src="{{ asset('front_assets/js/popper.min.js') }}"></script>

    <!-- bootstrap -->
    <script src="{{ asset('front_assets/js/bootstrap.min.js') }}"></script>

    <!-- scroll -->
    <script src="{{ asset('front_assets/js/jquery.scrollbar.min.js') }}"></script>

    <!-- jquery -->
    <script src="{{ asset('front_assets/js/core.min.js') }}"></script>

    <!-- custom scripts -->
    <script src="{{ asset('front_assets/js/main.js') }}"></script>

    <!-- form plugins js -->
    <script src="{{ asset('front_assets/quform/js/plugins.js') }}"></script>

    <!-- form scripts js -->
    <script src="{{ asset('front_assets/quform/js/scripts.js') }}"></script>

    @yield('page_script')

</body>

</html>