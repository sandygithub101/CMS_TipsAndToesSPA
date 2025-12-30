<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<script src="<?php echo $jsUrl;?>bootstrap.bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.7.1/js/all.min.js" integrity="sha512-/Hn7mYbBR5AzOJSNR6p80QQDXFIPFKTLMak6/LyKqyCuFQU3zHqZphy8kNKwWS4BA1sDbuZ0VN/IEn3xvinJVw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/webfont/1.6.28/webfontloader.js" integrity="sha512-v/wOVTkoU7mXEJC3hXnw9AA6v32qzpknvuUF6J2Lbkasxaxn2nYcl+HGB7fr/kChGfCqubVr1n2sq1UFu3Gh1w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- 
<script src="https://cdnjs.cloudflare.com/ajax/libs/ionicons/6.0.3/esm/ionicons.min.js" integrity="sha512-qFRjtFs1SsmZHbyvBqGiM8idmNed7AmDUkHHhRSR6JD1sSmv7HsQtdVeQ2jVuTCzcstSIcd+l/2DlGEl58dMRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.linearicons.com/free/1.0.0/svgembedder.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js" integrity="sha512-eyHL1atYNycXNXZMDndxrDhNAegH2BDWt1TmkXJPoGf1WLlNYt08CSjkqF5lnCRmdm3IrkHid8s2jOUY4NIZVQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo $jsUrl;?>script.js?ver=<?php echo rand(0, 99999) ;?>"></script>


<script>

        $('#subscribe').parsley();

         // Facts counter
         $('.counter').counterUp({
            delay: 10,
            time: 2000
        });
        
       
        $(document).ready(function(){

            $("#nav-menu-item-26").mouseover(function(){
                $('#home').css("height", "auto");
                $('#home').css("visibility", "visible");
                $('#home').css("opacity", "1");
                $('#home').css("overflow", "visible");
            });
            $("#nav-menu-item-26").mouseout(function(){
                $('#home').css("height", "0px");
                $('#home').css("visibility", "hidden");
                $('#home').css("opacity", "0");
                $('#home').css("overflow", "hidden");
            });


            $("#nav-menu-item-27").mouseover(function(){
                $('#pages').css("height", "auto");
                $('#pages').css("visibility", "visible");
                $('#pages').css("opacity", "1");
                $('#pages').css("overflow", "visible");
            });
            $("#nav-menu-item-27").mouseout(function(){
                $('#pages').css("height", "0px");
                $('#pages').css("visibility", "hidden");
                $('#pages').css("opacity", "0");
                $('#pages').css("overflow", "hidden");
            });

            $("#nav-menu-item-28").mouseover(function(){
                $('#events').css("height", "auto");
                $('#events').css("visibility", "visible");
                $('#events').css("opacity", "1");
                $('#events').css("overflow", "visible");
            });
            $("#nav-menu-item-28").mouseout(function(){
                $('#events').css("height", "0px");
                $('#events').css("visibility", "hidden");
                $('#events').css("opacity", "0");
                $('#events').css("overflow", "hidden");
            });


            $("#nav-menu-item-29").mouseover(function(){
                $('#portfolio').css("height", "auto");
                $('#portfolio').css("visibility", "visible");
                $('#portfolio').css("opacity", "1");
                $('#portfolio').css("overflow", "visible");
            });
            $("#nav-menu-item-29").mouseout(function(){
                $('#portfolio').css("height", "0px");
                $('#portfolio').css("visibility", "hidden");
                $('#portfolio').css("opacity", "0");
                $('#portfolio').css("overflow", "hidden");
            });


            $("#nav-menu-item-30").mouseover(function(){
                $('#blog').css("height", "auto");
                $('#blog').css("visibility", "visible");
                $('#blog').css("opacity", "1");
                $('#blog').css("overflow", "visible");
            });
            $("#nav-menu-item-30").mouseout(function(){
                $('#blog').css("height", "0px");
                $('#blog').css("visibility", "hidden");
                $('#blog').css("opacity", "0");
                $('#blog').css("overflow", "hidden");
            });


            $("#nav-menu-item-31").mouseover(function(){
                $('#shop').css("height", "auto");
                $('#shop').css("visibility", "visible");
                $('#shop').css("opacity", "1");
                $('#shop').css("overflow", "visible");
            });
            $("#nav-menu-item-31").mouseout(function(){
                $('#shop').css("height", "0px");
                $('#shop').css("visibility", "hidden");
                $('#shop').css("opacity", "0");
                $('#shop').css("overflow", "hidden");
            });

            // $("#nav-menu-item-32").mouseover(function(){
            //     $('#elements').css("height", "auto");
            //     $('#elements').css("visibility", "visible");
            //     $('#elements').css("opacity", "1");
            //     $('#elements').css("overflow", "visible");
            // });
            // $("#nav-menu-item-32").mouseout(function(){
            //     $('#elements').css("height", "0px");
            //     $('#elements').css("visibility", "hidden");
            //     $('#elements').css("opacity", "0");
            //     $('#elements').css("overflow", "hidden");
            // });



            // $("#nav-menu-item-26").hover(function(){

            //     $('.second').css("height", "376px");
            //     $('.second').css("visibility", "visible");
            //     $('.second').css("opacity", "1");
            //     $('.second').css("overflow", "visible");
            //     }, function(){
                // $('.second').css("height", "0px");
                // $('.second').css("visibility", "hidden");
                // $('.second').css("opacity", "0");
                // $('.second').css("overflow", "hidden");

            // });


                // $('.side-menu-icon').click(function(){

                //     $('body').addClass('right-side-menu-opened');
                //     $('.side-menu-button-opener').addClass('opened');
                //     $('wrapper').addClass('cover');

                //     $('html, body').addClass('overflow-hidden');

                // });

                // $('.close-side-menu').click(function(){
                    
                //     $('body').removeClass('right-side-menu-opened');
                //     $('.side-menu-button-opener').removeClass('opened');
                //     $('wrapper').removeClass('cover');

                //     $('html, body').removeClass('overflow-hidden');

                // });

                // $(window).scroll(function() {    
                //     var scroll = $(window).scrollTop();

                //     if (scroll >= 500) {
                //         $('.side-menu-button-opener').removeClass('opened');
                //         $("body").removeClass("right-side-menu-opened");
                //     } 

                // });

               
        });


</script>

<!-- ======================== MOBILE MENU STARTS ====================== -->

<script>

    $('#mob-nav').on('click', function(){
            $('#myNav').addClass('add-nav-width');
            $('#myNav').removeClass('remove-nav-width');
            $('html, body').css('position', 'fixed');
    });

    $('.closebtn').on('click', function(){
            $('#myNav').removeClass('add-nav-width');
            $('#myNav').addClass('remove-nav-width');
            $('html, body').css('position', 'relative');
    });

</script>

<!-- ======================== MOBILE MENU ENDS ====================== -->

<script>

     $('.search-close').on("click", function(){
        $('.is-active').css({"height": "60px", "display": "none",  "opacity": "0"});
    });

    $('.search-opener').on("click", function(){
        $('.is-active').css({"height": "60px", "display": "block",  "opacity": "1"});
    });

</script>
