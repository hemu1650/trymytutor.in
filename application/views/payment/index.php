<style>
.paymet-here{
    background:#78A1B5;
    text-align: center;
    
    font-family: 'Roboto', sans-serif;
}
.paymet-here h1{
    padding-top: 50px;
    color: #fff;
}
.paymet-here P{
    padding: 30px 100px;
    font-size: 20px;
    line-height: 30px;
    color: #fff;
}
form#frm_make_payment input{
        padding: 10px 10px;
        margin: 10px;
        width: 96%;
        border: none;
        border-bottom: 1px solid #84C7EA;
    }
    form#frm_make_payment{
        background: #ffffff;
        padding:40px 60PX;
    }
    form#frm_make_payment input[type="submit"] {
        padding: 10px 20px;
        background: #6FC4FF;
        border-radius: 5px;
        border: 2px solid #6FC4FF;
        color: #fff;
        text-transform: uppercase;
        margin: 10px;
        width:auto;
        font-weight: 800;
    }
    @media only screen and (max-width: 767px){
        form#frm_make_payment{
        padding:10px 0PX;
    }
    .paymet-here P{
    padding: 10px 30px;
    font-size: 16px;
    line-height: 20px;
}
    }
</style>

<div class="banner clearfix archive">
    <div class="container">
        <div class="row ">
            <div class="col-md-8 col-md-offset-2 tmt-form">
                <form name="frm_tutor_search" class="form-inline" id="frm_tutor_search" action="search" method="get"  onsubmit="return validateForm();" >
                <span class="input-text">
                        <input type="text" class="form-control" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="Type Subject & Standard" onFocus="if(this.value=='Type Subject & Standard')this.value='';" placeholder="What service you are looking for ?">
                    </span>
                    <input type="submit" name=""  class="btn btn-primary" value="Find A Tutor" class="subbox">
                
                </form>

            </div>
        </div>
    </div>
</div>
<div class="paymet-here">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h1>Thanks for your <span>Interest !</span> </h1>
                <P>
Fill in your mobile number and the amount and then click on Pay. You will be taken to a secured page of payment provided by India's most trusted payment bank Paytm. You can pay through Paytm Wallet, Debit/Credit Card or NetBanking.
                </P>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-offset-3 col-sm-6 col-xs-12">
                <form id="frm_make_payment" name="frm_make_payment" method="post" action="payment/paymentredirect">                 
                    
                    <input type="text" id="CUST_ID" placeholder='Mobile No' tabindex="1" maxlength="12" size="12" name="CUST_ID" autocomplete="off" value="">

                    <input type="text" placeholder='Payment Amount' tabindex="2"  type="text" name="TXN_AMOUNT" value="">

                    <input type="hidden" id="ORDER_ID" maxlength="20" size="20" name="ORDER_ID" autocomplete="off" value="<?php echo  time().rand(1,9999)?>">

                    <input type="hidden" id="INDUSTRY_TYPE_ID" tabindex="4" maxlength="12" size="12" name="INDUSTRY_TYPE_ID" autocomplete="off" value="Education">

                    <input type="hidden" id="CHANNEL_ID" tabindex="4" maxlength="12" size="12" name="CHANNEL_ID" autocomplete="off" value="WEB">

                    <br>
                    <input value="Pay" type="submit">
            
                </form>
                
                
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
<p>TryMyTutor connects expert educators with students. Thousands of students, schools & institutions use our platform to connect with talented tutors, teachers, trainers & Instructors. Since 2011 over 70000 students had a lesson with our elite tutors. Chances are there, one of your friends, neighbors or classmate might be using TryMyTutor.com services!
</p>                        
            </div>
        </div>
    </div>
</div>

