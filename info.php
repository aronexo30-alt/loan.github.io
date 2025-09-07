<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://credebitlending.info/assets/css/style.css">
    <link rel="stylesheet" href="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.css">
    
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css">
    
    
    <title>Information</title>
    
</head>

<body>
    <div class="custom-container">
    <!--start to page content-->
    
<div class="mb-4 py-1 card-bg">
    <a href="information.php" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left gray-color fs-4 ps-2 text-white"></i>
    </a>
    <p class="d-inline-block fs-4 fw-bold mb-0 ms-2 text-white text-center small-header">Information</p>
</div>
<form action="https://credebitlending.info/update/3632/info" method="POST">
    <input type="hidden" name="_token" value="0JYzQecH8R4AyPK3lCtM6dgWS2bdGsWhfAjfTzPe">    <input type="hidden" name="_method" value="PUT">    <div class="input-caption-container">
        <span class="input-caption">Present address</span>
        <input type="text" name="present_address" class="form-control text-white" placeholder="Enter present address" value="dfae" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Unit name</span>
        <input type="text" name="unit_name" class="form-control text-white" placeholder="Enter unit name" value="eafd" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Unit address</span>
        <input type="text" name="unit_address" class="form-control text-white" placeholder="Enter unit address" value="faef" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Company name</span>
        <input type="text" name="company_name" class="form-control text-white" placeholder="Enter company name" value="dafefd" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Position</span>
        <input type="text" name="position" class="form-control text-white" placeholder="Enter position" value="asef" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Purpose of appling loan</span>
        <input type="text" name="purpose_of_apply_loan" class="form-control text-white" placeholder="Enter purpose of applying loan" value="asdfae" disabled="">
    </div>
    <p class="my-3 text-white">
        1. Person to notify in case of emergency
    </p>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Name</span>
        <input type="text" name="relative_name_1" class="form-control text-white" placeholder="Enter name" value="dfa" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Relativity</span>
        <input type="text" name="relativity_1" class="form-control text-white" placeholder="Relativity" value="efd" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Contact</span>
        <input type="text" name="relative_contact_1" class="form-control text-white" placeholder="Contact" value="ae" disabled="">
    </div>

    <p class="my-3 text-white">
        2. Person to notify in case of emergency
    </p>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Name</span>
        <input type="text" name="relative_name_2" class="form-control text-white" placeholder="Enter name" value="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Relativity</span>
        <input type="text" name="relativity_2" class="form-control text-white" placeholder="Relativity" value="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Contact</span>
        <input type="text" name="relative_contact_2" class="form-control text-white" placeholder="Contact" value="a" disabled="">
    </div>
    <div class="text-center">
        <button class="w-50 border-0 rounded p-2 text-center text-white fs-3 button-bg" onclick="return checkForm();" disabled="">
            Submit
        </button>
    </div>
</form>


<!--    -->
    <!--end to page content-->
    </div>
     <script src="https://credebitlending.info/assets/plugins/jquery/jquery.js"></script>
     <script src="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.js"></script>
     <script type="text/javascript">
    function checkForm(){
        var er =false;
        // if(parseInt($('input[name="monthly_income"]').val())<=0){
        //     er = true;
        // }
        // else 
        if($('input[name="present_address"]').val()==''){
            er = true;
        }
        // if($('input[name="facebook_name"]').val()==''){
        //     er = true;
        // }
        else if($('input[name="unit_name"]').val()==''){
            er = true;
        }
        else if($('input[name="unit_address"]').val()==''){
            er = true;
        }
        else if($('input[name="company_name"]').val()==''){
            er = true;
        }
        else if($('input[name="position"]').val()==''){
            er = true;
        }
        // else if($('input[name="working_year"]').val()==''){
        //     er = true;
        // }
        else if($('input[name="purpose_of_apply_loan"]').val()==''){
            er = true;
        }
        else if($('input[name="relative_name_1"]').val()==''){
            er = true;
        }
        else if($('input[name="relativity_1"]').val()==''){
            er = true;
        }
        else if($('input[name="relative_contact_1"]').val()==''){
            er = true;
        }
        if(er) {
            jSuites.notification({
                error: 1,
                name: '',
                message: 'Please Fill Your Information.',
            });
        }
        return !er ;

    }
</script>


</body></html>