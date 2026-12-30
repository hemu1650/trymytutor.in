<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-43688115-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<br clear="left">
<div id="wrapper">
    <section class="middle">
    <div class="innerbox">
        <aside class="innertop"></aside>
        <div class="innermid">
            <div class="inleft">
            <h2>What tutor says about us?</h2>
            <!-- <aside>
                <h3 class="fl-right">Aditi Goel</h3>
                <div class="circular fl-left" style="margin-top:10px;background:url('../images/pic1.jpg');"></div>                
                <p>I am a commerce teacher and i have been dealing regularly with Trymytutor. <br />Trymytutor is helping me with new assignments nearby my area.<br />They have lots of tuitions. They provides very prompt services at very reasonable rates to the students and have very cordial relationship with the tutors. It is privilege to be part of this group.</p>
            </aside> -->
            <aside>
                <h3 class="fl-right">Mr. G K Singh</h3>
                <div class="circular fl-left" style="margin-top:10px;background:url('../images/pic2.png');"></div>                
                <p>Trymytutor is the best agency I have ever come across in my life.<br /> The feedback of this agency is extremely good and appreciating. Since I got myself registered under this agency, I have been getting very good tuitions at frequent intervals.<br />They keep enthusing and motivating the tutors. This is not a compliment but a fact. I’m truly beholden to them for their healthy co-operation and timely assistance given at the time of need.</p>
                
            </aside>            
        </div>
        <div class="inright">
            <h2>Verify your mobile number</h2>
            <bdo>Enter the verification code received by SMS</bdo><br clear="all">
            <aside style="margin-left:14px;color:black;">
                <ul>
                    <li>Do not refresh or go back.</li>
                    <li>The verification code will be delivered to your mobile number shortly.</li>
                    <li>In case you haven't receive the verification code now, you can verify it later from the option given on the login page.</li>
                </ul>   
            </aside>
            <br clear="all"><br>
            <?php if(!empty($verification_code_error)) { ?>
                <span class="error"><div style="margin-left:230px;"><?php echo $verification_code_error;  ?></div><br></span>
            <?php } ?>
            <form name="sms_vefication" action="verify_sms" method="post">
                <label style="width:232px;">Verification Code</label>
                <input type="hidden" name="hd_trcode" value="<?php echo $hd_code; ?>">
                <input type="text" class="textbox4" name="verification_code"  tabindex="1" value=""><br clear="all"><br>
                <input type="submit" name="get_in" class="regibtn" tabindex="6" value="Complete">
            </form>
            <div>
                <a href="javascript:void(0);" class="fl-left" onclick="resend_verification_code(<?php echo $hd_code; ?>);">Resend Verification Code</a><div id="resent_message"></div>
            </div>
        </div>
    </div>
    <aside class="innerbottom"></aside>
    </section>
</div>
