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

<!-- View adds to verification process while message getting lately -->
<br clear="left">
<div id="wrapper">
    <section class="middle">
    <div class="innerbox">
        <aside class="innertop"></aside>
        <div class="innermid">
            <div class="inleft">
            <h2>What tutor says about us?</h2>
            <aside>
                <h3 class="fl-right">Mr. G K Singh</h3>
                <div class="circular fl-left" style="margin-top:10px;background:url('../images/pic2.png');"></div>                
                <p>Trymytutor is the best agency I have ever come across in my life.<br /> The feedback of this agency is extremely good and appreciating. Since I got myself registered under this agency, I have been getting very good tuitions at frequent intervals.<br />They keep enthusing and motivating the tutors. This is not a compliment but a fact. I’m truly beholden to them for their healthy co-operation and timely assistance given at the time of need.</p>
                
            </aside>            
        </div>
        <div class="inright">
            <h2>Verify your mobile number</h2>
            <bdo>Enter the mobile number and verification code received by SMS</bdo>
            <?php if(!empty($verification_code_error)) { ?>
                <span class="error"><div style="margin-left:230px;"><?php echo $verification_code_error;  ?></div><br></span>
            <?php } ?>
            <form name="verification_cycle" action="verification_process" method="post" id="verification_cycle">
                <label style="width:232px;">Enter registered mobile number</label>
                <input type="text" class="textbox4" name="ext_mobile_number"  tabindex="1" value=""><br clear="all"><br>
                <input type="submit" name="get_in" class="regibtn" tabindex="6" value="Verify">
            </form>
        </div>
    </div>
    <aside class="innerbottom"></aside>
    </section>
</div>
