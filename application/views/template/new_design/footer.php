<footer>
			<div class="container">
				<div class="row">
					<div class="item col-md-4 col-xs-12">
						<a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo-1.png" alt="" /></a>
						<p>
							To provide the most transparent, honest and efficient services for prospective students and to represent a highly qualified teacher with a commitment to excellence.
						</p>
					</div>
					<div class="item col-md-4 col-xs-12">
						<h3>Area of work</h3>
						<ul>
							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in India</a>
							</li>
							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in United States</a>
							</li>

							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in Canada</a>
							</li>

							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in Europe</a>
							</li>
							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in Australia</a>
							</li>
							<li>
								<a href="<?php echo base_url('inquiry/register');?>">Tutors in Middle East</a>
							</li>

						</ul>
					</div>
					<div class="item col-md-4 col-xs-12">
						<h3> Information</h3>
						<ul>
							<li>
								<a href="<?php echo base_url(); ?>info/aboutus">About Us </a>
							</li>
							
							<li>
								<a href="<?php echo base_url(); ?>info/faq">FAQ </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/terms_and_conditions">Terms of use </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/terms_and_conditions"> Privacy Policy </a>
							</li>
                            <li> <a href="<?php echo base_url(); ?>terms">Terms For Tutors </a>     </li>
							
						</ul>
					</div>
				</div>
			</div>
			<div class="container-fluid">
				<div class="row footer-copyright">
					<p>
						&copy; 2011-2024 TRYMYTUTOR. ALL RIGHTS RESERVED. | Proudly Made in India
					</p>
				</div>
			</div>

		</footer>
		<script src="<?php echo base_url(); ?>assets/new_design/js/jquery.js"></script>
		<script src="<?php echo base_url(); ?>assets/new_design/js/custom.js"></script>
		<script src="<?php echo base_url(); ?>assets/new_design/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/new_design/js/script.js"></script>
		<script src="<?php echo base_url(); ?>assets/new_design/js/jquery.form.js"></script>
		<script src="<?php echo base_url(); ?>assets/new_design/js/validate.js"></script>
		<script type="text/javascript">
		$(document).ready(function(){
			jQuery("#frm_make_payment").validate({
	        	rules: {
				    "CUST_ID": {
				    	required: true,
				    	minlength:10
				    },
				    "TXN_AMOUNT": {
				    	required: true,
				    	number:true
				    }
				},
				messages: {
				    "CUST_ID": {
				    	required: "Please enter mobile no.",
				    	minlength:"Please enter 10 digit no."
				    },
				    "TXN_AMOUNT": {
				    	required: "Please enter payment amount",
				    	number:"Please enter amount"
				    }
				},
				submitHandler:function(form) { // for demo
					$('#frm_make_payment')[0].submit();
		            return false;
		        }
			});
		});
		</script>
		<script src="https://trymytutor.com/js/1.10.2-jquery-ui.js"></script>
		<!-- <script src="<?php echo base_url();?>/assets/new_design/js/home-page.js"></script> -->
		<!-- <script type="text/javascript" src="<?php echo base_url();?>assets/new_design/js/tutor.js?v=<?php echo time(); ?>"></script> -->
		<script src="<?php echo base_url();?>assets/new_design/js/jquery.flexslider-min.js"></script>
		<script type="text/javascript">
		     $(window).load(function() {
			 	$('.flexslider').flexslider({
			 		animation: "fade",
			  		controlNav: false,
			  		directionNav:false
			 	});
			 });
	    </script>
		<script type="text/javascript">
    $(document).ready(function(){
    	$(".disqus-footer").hide();
        $(window).scroll(function(){
            if ($(window).scrollTop() > 1200 ){
                if($("#stop_further_lazyload").val() == 0){
                    load_new_profiles();
                }  else {
                    $("#msg_search_limit").show();
                }
            }
        });

        $("#t_login_btn").click(function(){
			alert("hello");
			var mobile = 	$("#mobile").val();
			
			var data="mobile="+mobile;
			
			if(mobile) {
			
				$.ajax({
					url: getBaseUrl()+"login/sign_in",
					type: "post",
					data: data,
					success: function(result){
						$("#loginform").hide();
						$("#otp_div").show();
						$("#tutor_id").val(result);
					}
				
				
				});
			}		
		});
    });
    function load_new_profiles(){
        var lazyload_request_status = parseInt($("#lazyload_request_status").val());
        if(lazyload_request_status == 0) {
            $("#lazyload_request_status").val(1);
            var record_start_from =parseInt($("#selection_start_from").val());
            $("#img_lazy_load").show();
            $.ajax({
                    type: "GET",
                    url: "search/getDataForLazyLoad",
                    data: {record_start_from:record_start_from},
                    success: function(data){
                        if(data == ""){
                            $("#stop_further_lazyload").val(1);
                        }
                        $("#selection_start_from").val(record_start_from+(12*1));
                        $("#search_content:last").append(data);
                        $("#img_lazy_load").hide();
                        $("#lazyload_request_status").val(0);
                    }
                });
        }
    }
    </script>

    <div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = "//connect.facebook.net/en_US/all.js#xfbml=1&appId=622197551140159";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
    </script>
		<script type="text/javascript">
			/* <![CDATA[ */
			var google_conversion_id = 933683172;
			var google_custom_params = window.google_tag_params;
			var google_remarketing_only = true;
			/* ]]> */
		</script>
		<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
		</script>
		<noscript>
		<div style="display:inline;">
			<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/933683172/?value=0&amp;guid=ON&amp;script=0"/>
		</div>
		</noscript>
	</body>
</html>
