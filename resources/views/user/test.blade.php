
@include('user.header')
<style>
  #owl-demo .item{
  margin: 3px;
}
#owl-demo .item img{
  display: block;
  width: 100%;
  height: auto;
}
  </style>
<div id="owl-demo" class="owl-carousel owl-theme">
          
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image">Test</div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
  <div class="item"><img src="{{ url('/') }}/img/Director.jpeg" alt="Owl Image"></div>
 
</div>
@include('user.footer');

<script>
  $(document).ready(function () {
    $("#owl-demo").owlCarousel({
      loop: true,
      margin: 10,
      nav: false,
  
      autoplay: true,
      autoplayTimeout: 2000,   // 2 seconds
      autoplayHoverPause: true,
  
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });
  });
  </script>
  