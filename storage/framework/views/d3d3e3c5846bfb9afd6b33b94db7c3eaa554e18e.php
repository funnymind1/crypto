<!doctype html>
<html class="no-js" lang="en-US">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" 
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>" rel="icon" type="image/x-icon" />
<!-- Add icon library -->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
 <!--[if lt IE 9]>
  <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  
  
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="temp/custom/css/bootstrap.min.css">


<link href="temp/custom/flaticon/flaticon.css" rel="stylesheet" />
<link href="temp/custom/themify/themify-icons.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="temp/custom/slick/slick.css">
<link rel="stylesheet" type="text/css" href="temp/custom/slick/slick-theme.css">

<!-- jQuery library -->
<script src="temp/custom/js/jquery.min.js"></script>
<!-- Popper JS -->
<script src="temp/custom/js/popper.min.js"></script>
<!-- Latest compiled JavaScript -->
<script src="temp/custom/js/bootstrap.min.js"></script>
<script src="temp/custom/js/jquery.form.js"></script>

<script src="temp/custom/js/moment.js"></script>
<script src="temp/custom/js/livestamp.min.js"></script>
<!-- <script src="404"></script> -->
<script src="temp/custom/js/imagesloaded.pkgd.min.js"></script>

<link href="temp/custom/css/main.css" rel="stylesheet"/>
<link href="temp/custom/css/animate.css" rel="stylesheet" />
<link rel="stylesheet" href="temp/custom/css/intlTelInput.css">

<title><?php echo e($settings->site_name); ?></title>
<link rel="manifest" href="temp/custom/js/manifest.json">
<meta name="theme-color" content="#FCB42D">
<meta name="msapplication-navbutton-color" content="#FCB42D">
<!-- iOS Safari -->
<meta name="apple-mobile-web-app-status-bar-style" content="#FCB42D">


<meta name="theme-color" content="#FCB42D">
<meta name="msapplication-navbutton-color" content="#FCB42D">
<!-- iOS Safari -->
<meta name="apple-mobile-web-app-status-bar-style" content="#FCB42D">

<link href="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>" rel="icon" type="image/x-icon" />
<!-- <link rel="icon" sizes="192x192" href="404"> -->

<meta name="keywords" content="<?php echo e($settings->site_name); ?>" />
<meta property="og:image" content="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>" />

<meta name="msapplication-square310x310logo" content="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>">
<meta name="msapplication-square70x70logo" content="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>">
<meta name="msapplication-square150x150logo" content="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>">
<meta name="msapplication-wide310x150logo" content="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>">

<link rel="apple-touch-icon-precomposed" href="temp/custom/images/icon/apple-touch-icon.png">
<link rel="apple-touch-icon-precomposed" sizes="57x57" href="404" />
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="404" />
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>" />
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?php echo e(asset('storage/app/public/'.$settings->favicon)); ?>" />


<meta property="og:site_name" content="<?php echo e($settings->site_name); ?>">
<meta property="og:title" content="Trading With <?php echo e($settings->site_name); ?>" />
<meta name="description" content="<?php echo e($settings->site_name); ?> LIMITED???
INVEST IN A LEADING
TRADE AND INVESTMENT
COMPANY, OPERATING IN
THE UK. 
SERVICES INCLUDE: FOREX TRADING
CRYPTOCURRENCIES, STOCKS & COMMODITIES INVESTMENTS. OIL & GAS, REAL ESTATE INVESTMENTS, MARKET
RESEARCH AND ANALYSIS:
ASSISTING BOTH INDIVIDUALS & COMPANIES INVEST IN THE 
COMMERCIAL MARKET.TRAINING CLIENTS & INVESTORS TO BECOME
EXPERTISE.???">
<meta property="og:description" content="<?php echo e($settings->site_name); ?> LIMITED???
INVEST IN A LEADING
TRADE AND INVESTMENT
COMPANY, OPERATING IN
THE UK. 
SERVICES INCLUDE: FOREX TRADING
CRYPTOCURRENCIES, STOCKS & COMMODITIES INVESTMENTS. OIL & GAS, REAL ESTATE INVESTMENTS, MARKET
RESEARCH AND ANALYSIS:
ASSISTING BOTH INDIVIDUALS & COMPANIES INVEST IN THE 
COMMERCIAL MARKET.TRAINING CLIENTS & INVESTORS TO BECOME
EXPERTISE.???">
<meta property="og:type" content="website" />

<script src="temp/custom/js/bootstrap-select.js"></script>
<link rel="stylesheet" type="text/css" href="temp/custom/css/bootstrap-select.css">
</head>
<body>

    
<div style="background-color: #333;">
  <div class="container small">
    <div class="d-flex align-items-center">
      <div class="mr-auto">
       
<select class="selectpicker" data-style="btn btn-link text-light btn-sm" data-width="86px" id="language" onchange="changeLanguageByButtonClick()">
          <option value="en" selected data-content="<div class='iti-flag gb d-inline-block mr-2'></div>EN">English</option>
          <option value="ar" data-content="<div class='iti-flag ar d-inline-block mr-2'></div>AR">Arabic</option>
          <option value="zh-CN" data-content="<div class='iti-flag cn d-inline-block mr-2'></div>zh-CN">Chinese (Mandarin)</option>
          <option value="da" data-content="<div class='iti-flag de d-inline-block mr-2'></div>DA">Danish</option>
          <option value="et" data-content="<div class='iti-flag et d-inline-block mr-2'></div>ET">Estonian</option>
          <option value="fi" data-content="<div class='iti-flag fi d-inline-block mr-2'></div>FI">Finnish</option>
          <option value="fr" data-content="<div class='iti-flag fr d-inline-block mr-2'></div>FR">French</option>
          <option value="de" data-content="<div class='iti-flag de d-inline-block mr-2'></div>DE">German</option>
          <option value="el" data-content="<div class='iti-flag gr d-inline-block mr-2'></div>EL">Greek</option>
          <option value="he" data-content="<div class='iti-flag il d-inline-block mr-2'></div>HE">Hebrew</option>
          <option value="hi" data-content="<div class='iti-flag in d-inline-block mr-2'></div>HI">Hindi</option>
          <option value="id" data-content="<div class='iti-flag id d-inline-block mr-2'></div>ID">Indonesian</option>
          <option value="ga" data-content="<div class='iti-flag ga d-inline-block mr-2'></div>GA">Irish</option>
          <option value="it" data-content="<div class='iti-flag it d-inline-block mr-2'></div>IT">Italian</option>
          <option value="ja" data-content="<div class='iti-flag jp d-inline-block mr-2'></div>JA">Japanese</option>
          <option value="ko" data-content="<div class='iti-flag kr d-inline-block mr-2'></div>KO">Korean</option>
          <option value="la" data-content="<div class='iti-flag la d-inline-block mr-2'></div>LA">Latin</option>
          <option value="pt" data-content="<div class='iti-flag pt d-inline-block mr-2'></div>PT">Portuguese</option>
          <option value="pa" data-content="<div class='iti-flag pa d-inline-block mr-2'></div>PA">Punjabi</option>
          <option value="ro" data-content="<div class='iti-flag ro d-inline-block mr-2'></div>RO">Romanian</option>
          <option value="ru" data-content="<div class='iti-flag ru d-inline-block mr-2'></div>RU">Russian</option>
        </select>
        

      </div>
      <div class="py-1"><a href="mailto:<?php echo e($settings->contact_email); ?>" class="text-light"><i class="fas fa-envelope"></i> <?php echo e($settings->contact_email); ?></a></div>
    </div>
  </div>
</div>
<header class="sticky-top py-2 bg-white">
  <nav class="navbar navbar-expand-md navbar-light text-dark">
    <div class="container">

      <!-- Brand -->
      <a class="navbar-brand mr-auto p-0 wow slideInLeft " href="/">
        <img src="<?php echo e(asset('storage/app/public/'.$settings->logo)); ?>" title="<?php echo e($settings->site_name); ?>" style="height: 35px"/>
      </a>
    

      <!-- Navbar links -->
      <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav mr-md-5 ml-auto wow slideInLeft">
          <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="https://www.blockchain.com/" target="_blank">Buy Crypto <span class="badge badge-danger">HOT</span></a></li>
          <li class="nav-item"><a class="nav-link" href="services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="faqs">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="contact">Contact</a></li>
        </ul>
        <form class="form-inline my-2 my-lg-0">
          
            <a href="register" class="btn btn-outline-dark my-2">GET STARTED NOW!</a>        </form>
      </div>
      
      <!-- Toggler/collapsibe Button -->
      <button class="navbar-toggler" type="button">
        <img src="temp/custom/images/menu.svg" style="height: 50px" alt="">
      </button>
    </div>
  </nav>
</header>

<div class="shadow-sm bg-white">
  <script src="https://widgets.coingecko.com/coingecko-coin-price-marquee-widget.js"></script>
  <coingecko-coin-price-marquee-widget  coin-ids="bitcoin,ethereum,eos,ripple,litecoin" currency="usd" background-color="#fff" locale="en" font-color="#333"></coingecko-coin-price-marquee-widget>
  </div>
  
  <div class="overlay closeMenu"></div>
  <div class="account-sidebar udex-collapse shadow-lg p-0" id="mySidebar">
    <div class="account-header px-3 py-3">
      
        <div class="d-flex">
          <div class="font-weight-bold text-dark mr-auto" style="font-size: 20px;"><?php echo e($settings->site_name); ?></div>
          <button class="navbar-toggler btn btn-link text-dark"><i class="fas fa-times"></i></button>
        </div>
      
    </div>
    <div style="height: calc(100% - 64px); overflow:auto">
    <ul class="nav divider p-0">
    <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="https://www.blockchain.com/" target="_blank">Buy Crypto <span class="badge badge-danger">HOT</span></a></li>
            <li class="nav-item"><a class="nav-link" href="about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="faqs">FAQ</a></li>
            <li class="nav-item"><a class="nav-link" href="contact">Contact</a></li>
    </ul>
    <div class="p-3">
    
              <a href="login" class="btn btn-primary my-2 btn-block">LOGIN</a>
              <a href="register" class="btn btn-primary my-2 btn-block">SIGNUP</a>  </div>
    </div>
  </div>
  <script>
    $(".navbar-toggler").click( function(){
      $("#mySidebar").toggle({ direction: "left" }, 1000);
      $(".closeMenu").fadeToggle();
    });
    $(".closeMenu").click( function(){
      $("#mySidebar").toggle({ direction: "left" }, 1000);
      $(".closeMenu").fadeToggle();
    });
    $('#mySidebar a[href!=""]').click(function(){
      $("#mySidebar").toggle({ direction: "left" }, 1000);
      $(".closeMenu").fadeToggle();
    })
    </script>
    <style>
      .cg-container {
        border: 0 !important;
      }
      .skiptranslate {
        display: none !important;
      }
      body {
        top: 0 !important;
      }
    </style>
    <style>
    .slick-dots{bottom: 10px !important; right: 10px !important;}
    .slick-dots li button:hover:before,.slick-dots li button:focus:before{color:#05ae5a;}
    .slick-dots li button:before{font-size: 12px;}
    .slick-dots li.slick-active button:before{color:#05ae5a; font-size: 20px;}
    .slick-dots li.slick-active button:before{opacity: 1;}
    .slick-dotted.slick-slider{ margin-bottom: 0px;}
    </style>
    
    <script>
    var nav = $('.sticky-top');
    nav.addClass('py-2');
    nav.removeClass('shadow-sm');
    /*--window Scroll functions--*/
    $(window).on('scroll', function () {
      /*--show and hide scroll to top --*/
      if ($(window).scrollTop() > 100) {
        nav.removeClass('py-2');
        nav.addClass('shadow-sm');
      } else {
        nav.addClass('py-2');
        nav.removeClass('shadow-sm');
      }
    });
    </script>
    <script>
      function functionConfirm(msg, myYes, myNo) {
        var confirmBox = $("#confirm");
        confirmBox.find(".message").text(msg);
        confirmBox.find(".yes,.no").unbind().click(function() {
          confirmBox.fadeOut();
        });
        confirmBox.find(".yes").click(myYes);
        confirmBox.find(".no").click(myNo);
        confirmBox.fadeIn();
      }
    </script>
    <div id="confirm">
      <div class="shadow rounded container border">
          <div class="message p-3"></div>
          <div class="text-right border-top p-3 bg-light">
            <button aria-label="Yes" class="btn btn-primary yes">Yes</button>
            <button aria-label="No" class="btn btn-danger no">No</button>
          </div>
      </div>
    </div>
<?php echo $__env->yieldContent('content'); ?>




<footer>
	<div class="container">
    <div class="row">
      <div class="col-md-4 py-4">
        <h5><?php echo e($settings->site_name); ?></h5>
				<div class="divider"></div>
        <p class="mt-4">Sound Management Practices; Competent & Credible Traders; User Friendly Policies, Procedures and Systems;Proactive Service Philosophy and Strategy; Multiple Support Channels; </p>
      </div>
      <div class="col-md-4 py-4">
        <h5>Quick Links</h5>
				<div class="divider"></div>
        <div class="mt-4 row">
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><a href="/"><i class="fas fa-angle-double-right mr-1"></i> Home</a></li>
              <li class="mb-2"><a href="about"><i class="fas fa-angle-double-right mr-1"></i> About</a></li>
              <li class="mb-2"><a href="services"><i class="fas fa-angle-double-right mr-1"></i> Services</a></li>
              <li class="mb-2"><a href="faqs"><i class="fas fa-angle-double-right mr-1"></i> FAQ</a></li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><a href="login"><i class="fas fa-angle-double-right mr-1"></i> Login</a></li>
              <li class="mb-2"><a href="register"><i class="fas fa-angle-double-right mr-1"></i> Register</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4 py-4">
        <h5>Contact</h5>
				<div class="divider"></div>
        <ul class="list-unstyled mt-4">
          <li class="mb-2"><a href="mailto://<?php echo e($settings->contact_email); ?>" class="text-light"><i class="fas fa-envelope"></i> <?php echo e($settings->contact_email); ?></a></li>
        </ul>
      </div>
    </div>
    <hr style="border-color: #ddd;">
    <p class="mb-0 mt-4 wow slideInLeft text-center">Copyright © 2009 <?php echo e($settings->site_name); ?>, All Rights Reserved</p>
    <p class="mb-0 wow slideInLeft text-center"><a href="terms">Terms</a> <span class="mx-3">|</span> <a href="privacy">Privacy</a></p>
  </div>
</footer>
<script src="temp/custom/slick/slick.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript">
$('#slider').slick({
	slidesToShow: 1,
	lazyLoad: 'ondemand',
	slidesToScroll: 1,
	autoplay: true,
	autoplaySpeed: 3000,
	infinite: true,
	arrows: false,
	dots: true
});
$('.sliderteam').slick({
	slidesToShow: 3,
	lazyLoad: 'ondemand',
	slidesToScroll: 3,
	autoplay: false,
	autoplaySpeed: 3000,
	infinite: true,
	arrows: false,
	dots: false,
	responsive: [
    {
      breakpoint: 645,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    },]
});
$('#testimonial-slider').slick({
	slidesToShow: 1,
	lazyLoad: 'ondemand',
	slidesToScroll: 1,
	autoplay: true,
	arrows: false,
	autoplaySpeed: 3000,
	infinite: true,
	dots: true
});
</script>

<div id="google_translate_element" style="display:none"></div>
<script type="text/javascript">

function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: "en"}, 'google_translate_element');
}

function changeLanguageByButtonClick() {
  var language = document.getElementById("language").value;
  var selectField = document.querySelector("#google_translate_element select");
  for(var i=0; i < selectField.children.length; i++){
    var option = selectField.children[i];
    // find desired langauge and change the former language of the hidden selection-field 
    if(option.value==language){
       selectField.selectedIndex = i;
       // trigger change event afterwards to make google-lib translate this side
       selectField.dispatchEvent(new Event('change'));
       break;
    }
  }
}

function changeLanguageByButtonClick2() {
  var language = document.getElementById("language2").value;
  var selectField = document.querySelector("#google_translate_element select");
  for(var i=0; i < selectField.children.length; i++){
    var option = selectField.children[i];
    // find desired langauge and change the former language of the hidden selection-field 
    if(option.value==language){
       selectField.selectedIndex = i;
       // trigger change event afterwards to make google-lib translate this side
       selectField.dispatchEvent(new Event('change'));
       break;
    }
  }
}
</script>





<script type="text/javascript" src="https://translate.google.com/translate_a/elementa0d8.js?cb=googleTranslateElementInit"></script>

<?php if($settings->whatsapp): ?>
    <script type="text/javascript">
        (function () {
            var options = {
                whatsapp: "<?php echo e($settings->whatsapp); ?>", // WhatsApp number
                call_to_action: "Message us", // Call to action
                position: "left", // Position may be 'right' or 'left'
                pre_filled_message: "Hello I am", // WhatsApp pre-filled message
            };
            var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
            var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
            s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
            var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
        })();
    </script>
    <?php endif; ?>
    <?php if($settings->tido): ?>
    <script src="//code.tidio.co/<?php echo e($settings->tido); ?>" async></script>
    <?php endif; ?>






<!--<script type="text/javascript">-->
<!--function googleTranslateElementInit() {-->
<!--  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');-->
<!--}-->
<!--</script>-->

<!--<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>-->

</body>


</html><?php /**PATH /home/u215313542/domains/remedycodes.info/public_html/traded/resources/views/layouts/base.blade.php ENDPATH**/ ?>