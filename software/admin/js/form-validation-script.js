var Script = function () {

    $(document).ready(function() {
        /**
        * @author sandeep zala
        * A raw data add form 
        */
        $("#rawdataform").validate({
            rules:{
                rawname:"required",
                rawmobile:{
                    required:true,
                    number:true,
                    minlength:10,
                    maxlength:10
                },
                rawsubject:"required",
                rawarea:"required",
                rawpassingyear12:{
                    required:true,
                    number:true
                },
                rawqualification:"required",
                rawcharge:{
                    required:true,
                    number:true
                }
            },
            messages:{
                rawname:"Please enter name",
                rawmobile:"Please enter valid mobile number",
                rawsubject:"Please enter subject",
                rawarea:"Please enter area",
                rawpassingyear12:"Please enter the year in which tutor has pass 12th",
                rawqualification:"Please enter qualification",
                rawcharge:"Please enter hourly rate of tutor"
            },
            submitHandler:function(form){
                var raw_form_data = $(form).serialize();
                $.ajax({
                    type: "POST",
                    url: "save",
                    data: raw_form_data,
                    success: function(data){
                        $(".alert-success").show();
                        $("#rawdataform").reset();
                    }
                });
            }
        });
        // validate signup form on keyup and submit
        $("#signupForm").validate({
            rules: {
                firstname: "required",
                lastname: "required",
                username: {
                    required: true,
                    minlength: 2
                },
                password: {
                    required: true,
                    minlength: 5
                },
                confirm_password: {
                    required: true,
                    minlength: 5,
                    equalTo: "#password"
                },
                email: {
                    required: true,
                    email: true
                },
                topic: {
                    required: "#newsletter:checked",
                    minlength: 2
                },
                agree: "required"
            },
            messages: {
                firstname: "Please enter your firstname",
                lastname: "Please enter your lastname",
                username: {
                    required: "Please enter a username",
                    minlength: "Your username must consist of at least 2 characters"
                },
                password: {
                    required: "Please provide a password",
                    minlength: "Your password must be at least 5 characters long"
                },
                confirm_password: {
                    required: "Please provide a password",
                    minlength: "Your password must be at least 5 characters long",
                    equalTo: "Please enter the same password as above"
                },
                email: "Please enter a valid email address",
                agree: "Please accept our policy"
            }
        });

        // propose username by combining first- and lastname
        $("#username").focus(function() {
            var firstname = $("#firstname").val();
            var lastname = $("#lastname").val();
            if(firstname && lastname && !this.value) {
                this.value = firstname + "." + lastname;
            }
        });

        //code to hide topic selection, disable for demo
        var newsletter = $("#newsletter");
        // newsletter topics are optional, hide at first
        var inital = newsletter.is(":checked");
        var topics = $("#newsletter_topics")[inital ? "removeClass" : "addClass"]("gray");
        var topicInputs = topics.find("input").attr("disabled", !inital);
        // show when newsletter is checked
        newsletter.click(function() {
            topics[this.checked ? "removeClass" : "addClass"]("gray");
            topicInputs.attr("disabled", !this.checked);
        });
    });


}();