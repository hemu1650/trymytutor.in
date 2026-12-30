<meta http-equiv="Pragma" content="no-cache">
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-43688115-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

function validateForm()
{
var x=document.forms["frm_tutor_search"]["tutor_for"].value;
if (x==null || x=="" || x =="Type Subject")
  {
  alert("Oops! you forgot to enter text for search. Please enter subject.");
  return false;
  }
}

</script>
<style>
#country-list{float: right;
    list-style: none;
    margin-top: 3px;
    padding-top: 0px;
    margin-left: 310px;
    width: 323px;
    position: absolute;
	z-index:999;
	height:auto;
	max-height:324px;
	overflow-y:auto;
	background: #f0f0f0;
	border-radius:0 0 6px 6px;
}
#country-list::-webkit-scrollbar-track
{
	-webkit-box-shadow: inset 0 0 6px #799eb2;
	border-radius: 10px;
	background-color: #CCCCCC;
}

#country-list::-webkit-scrollbar
{
	width: 12px;
	background-color: #dbc5b0;
}

#country-list::-webkit-scrollbar-thumb
{
	border-radius: 10px;
	background-color: #decba5;
	background-image: -webkit-linear-gradient(90deg,
											  transparent,
											   80%,
											  transparent,
											  transparent)
}
#country-list li{padding:6px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;color:#000;}
#country-list li:hover{background:#ece3d2;cursor: pointer;}
#search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}
@media only screen and (max-width: 500px) {
#country-list{
	float:left;
    margin-left: 0px;
    width: 270px;
	margin-top:-25px;
   }
#suggesstion-box{margin-left:30px; background-color:#000; float:left; width:200px;margin-top:-34px;}   
#country-list li{padding: 5px; font-size:12px;}
	
}
</style>
<script>
$(document).ready(function(){
	$("#home_searchbox").keyup(function(){
		$.ajax({
		type: "POST",
		url: "https://trymytutor.com/home/skill_list",
		data:'keyword='+$(this).val(),
		beforeSend: function(){ $("#home_searchbox").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px"); },
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#home_searchbox").css("background","#FFF");
		}
		});
	});
});

function selectCountry(val) {
$("#home_searchbox").val(val);
$("#suggesstion-box").hide();
}
</script>
<div class="banner clearfix">
  <div class="container">
  <div class="row "><div class="col-sm-12">
  <div class="flexslider">
    <ul class="slides">
      <li>
        <h1>improve your grades. learn new skills</h1>
      </li>
      <li>
        <h1>The simplest way to hire Teacher</h1>
      </li>
    </ul>
  </div>
  </div></div>
  </div>


      <div class="col-md-8 col-md-offset-2 col-xs-10 col-xs-offset-1 tmt-form">
        <form name="frm_tutor_search" class="form-inline" id="frm_tutor_search" action="inquiry/register" method="post"  onsubmit="return validateForm();" >
            <h2>
                <span>I am looking for</span>
                <span class="input-text">

                    <input type="text" class="form-control" autocomplete="off" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject';" value="Type Subject" onFocus="if(this.value=='Type Subject')this.value='';" placeholder="What service you are looking for ?">
                </span>
				
                    <input type="submit" name=""  class="btn btn-primary" value="Find A Tutor" class="subbox">
             </h2>
			  <div id="suggesstion-box"></div>
        </form>
      </div>
    </div>

    <div class=" trymytutor-subject-list hidden-xs">
      <div class="container">
        <div id='cssmenu' >
          <ul>
            <li class='has-sub'>
              <a href='<?php echo base_url('inquiry/register');?>'><span>Science </span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Sub Product</span></a>
                </li>
                <li class='last'>
                  <a href='#'><span>Sub Product</span></a>
                </li>
              </ul> -->
            </li>
            <li class='has-sub'>
               <a href='<?php echo base_url('inquiry/register');?>'><span>Maths</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Sub Product</span></a>
                </li>
                <li class='last'>
                  <a href='#'><span>Sub Product</span></a>
                </li>
              </ul> -->
            </li>
            <li class='has-sub'>
               <a href='<?php echo base_url('inquiry/register');?>'><span>Commerce</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Sub ProductProductProduct</span></a>
                </li>
                <li class='last'>
                  <a href='#'><span>Sub Product</span></a>
                </li>
              </ul> -->
            </li>
            <li class='has-sub'>
               <a href='<?php echo base_url('inquiry/register');?>'><span>Humanity</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Sub Product</span></a>
                </li>
                <li class='last'>
                  <a href='#'><span>Sub Product</span></a>
                </li>
              </ul> -->
            </li>
            <li class='active has-sub'>
               <a href='<?php echo base_url('inquiry/register');?>'><span>Languages</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>

                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
              </ul> -->
            </li>
            <li class='active has-sub'>
            <a href='<?php echo base_url('inquiry/register');?>'><span>Computer</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>

                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
              </ul> -->
            </li>
            <li class='active has-sub'>
              <a href='<?php echo base_url('inquiry/register');?>'><span>Hobbies</span></a>
              <!-- <ul>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>

                <li>
                  <a href='#'><span>Product 1</span></a>
                </li>
              </ul> -->
            </li>

          </ul>
        </div>
      </div>
    </div>

    <div class="how-it-work">
      <div class="container">
        <div class="row">
          <h2  class="tmt-heading ">How it works</h2>
          <p>
            Hire a trusted professional in 3 simple steps
          </p>
        </div>
        <div class="row">
          <div class="col-sm-4 col-xs-12 tmt-step">
            <h3>Step<span>1</span></h3>
            <div class="hvr-float-shadow">
              <i class="fa fa-file-text-o "></i>
            </div>
            <h4>Choose your tutor</h4>
            <p>
              Look through the profiles of thousands of verified professionals and place a request for them.
Or call us at  <a href="https://wa.me/919911699699"> +91 9911699699 </a>  to make it quick, we will help you have only best fit tutors to contact you!
Our Education Consultant will reach out to you with the profile of the prospective tutor and their prices that suits your budget
            </p>
          </div>

          <div class="col-sm-4 col-xs-12 tmt-step">
            <h3>Step<span>2</span></h3>
            <div class="hvr-float-shadow">
              <i class="fa fa-user"></i>
            </div>
            <h4>Communicate with tutor</h4>
            <p>
              Communicate with tutor over phone prior to calling them for first class.
Discuss scheduling, teaching styles and more to ensure you find the perfect fit.
            </p>
          </div>

          <div class="col-sm-4 col-xs-12 tmt-step">
            <h3>Step<span>3</span></h3>
            <div class="hvr-float-shadow">
              <i class="fa fa-comments-o"></i>
            </div>
            <h4>Hassle-free payment</h4>
            <p>
              No extra payment. You pay only for the sessions you take.
              No commitments. No scheduling restrictions. You are never required to commit to any minimum number of sessions. Get great tutoring when you need it.
              Only after finalization of the best fit tutor you have to pay 1 month's fee as upfront payment (minimum 8hrs of fee).
              Rest of the payments you pay directly to the tutor after the class.
              Still have questions? View <a href="https://trymytutor.com/info/faq">FAQs.</a>
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="why-trymytutor">
      <div class="container">
        <div class="row">
          <h2>Why TryMyTutor?</h2>
          <p>
            Hire a trusted professional in 3 simple steps
          </p>
        </div>
        <div class="row">

          <div class="item  col-md-4 col-xs-12">
            <span class="icon "><i class="fa fa-users"></i></span><h4 class="title">We Match Your Needs</h4>
            <p class="desc">
              From the right professional to the right budget
            </p>
          </div>
          <div class="item col-md-4 col-xs-12">
            <span class="icon"><i class="fa fa-leaf"></i></span><h4 class="title">Trusted Professionals</h4>
            <p class="desc">
              We partner with trusted professionals who meet our high quality standard.
            </p>
          </div>
          <div class="item col-md-4 col-xs-12">
            <span class="icon"><i class="fa fa-check-circle-o"></i></span><h4 class="title">Guaranteed Service</h4>
            <p class="desc">
              We ensure a hassle free process from booking to delivery of the service.
            </p>
          </div>

        </div>
      </div>
    </div>
    <div class="how-it-work">
      <div class="container">
        <div class="row">
          <h2  class="tmt-heading ">Achievements</h2>
          <p>

          </p>
        </div>
        <div class="row">
          <div class="col-sm-4 col-xs-12 tmt-step">
            <div class="hvr-float-shadow">
              <i class="fa fa-users "></i>
            </div>
            <h4>We are a team of <br /><span style='font-size: 36px;color:#6FC4FF;'><?php //echo $statistics['tutors']; ?>49673</span><br />Verified & Tested Tutors</h4>
          </div>

          <div class="col-sm-4 col-xs-12 tmt-step">
            <div class="hvr-float-shadow">
              <i class="fa fa-university"></i>
            </div>
            <h4>Our Students are from <br /><span style='font-size: 36px;color:#6FC4FF;'><?php //echo $statistics['schools']; ?>2589</span><br /> Schools of India & Abroad</h4>
          </div>

          <div class="col-sm-4 col-xs-12 tmt-step">
            <div class="hvr-float-shadow">
              <i class="fa fa-smile-o"></i>
            </div>
            <h4>Inquiries Posted by <br /><span style='font-size: 36px;color:#6FC4FF;'><?php //echo $statistics['leads']; ?>138352</span><br /> Students</h4>
            <p>

            </p>
          </div>
        </div>
      </div>
    </div>
    <textarea style="display: none;" id="all_sub_list"><?php echo isset($statistics['all_skill_list']) ? $statistics['all_skill_list'] : ''; ?></textarea>
    <style type="text/css">
    .ui-helper-hidden-accessible{
        display: none;
    }0
    .ui-autocomplete {
        background-color: white;
        list-style-type: none;
        padding: 5px;
        width: 100%;
        z-index: 999;
        cursor: pointer;
    }
    .ui-autocomplete li a {
        background-color: white;
        cursor: pointer;
    }
    .slides li {
      list-style-type: none;
    }
    @media only screen and (max-width: 768px) {
       .ui-autocomplete {
            background-color: white;
            list-style-type: none;
            padding: 5px;
            width: 150px;
            z-index: 999;
        }
        .ui-helper-hidden-accessible{
            display: none;
        }
        .slides li {
          list-style-type: none;
        }
    }
    </style>
    <script type="text/javascript">
  $(window).load(function() {
  $('.flexslider').flexslider({
    animation: "fade",
     controlNav: false,
     directionNav:false
  });
  //$( '#sb-container' ).swatchbook();

});
</script>
