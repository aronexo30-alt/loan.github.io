<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://credebitlending.info/assets/css/style.css">
    <link rel="stylesheet" href="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.css">
    
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css">
    
    
    <title>Bank Account</title>
    </head>

<body>
    <div class="custom-container">
    <!--start to page content-->
    <div class="mb-4 py-1 card-bg">
    <a href="information.php" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left gray-color fs-4 ps-2 text-white"></i>
    </a>
    <p class="d-inline-block fs-4 fw-bold mb-0 ms-2 text-white text-center small-header">Bank</p>
</div>
<form action="https://credebitlending.info/update/3632/bank" method="POST">
    <input type="hidden" name="_token" value="0JYzQecH8R4AyPK3lCtM6dgWS2bdGsWhfAjfTzPe">    <input type="hidden" name="_method" value="PUT">    <div class="input-caption-container">
        <span class="input-caption">Bank name</span>
        <input type="text" name="bank_name" class="form-control text-white" placeholder="Enter bank name" value="123123" disabled="">
    </div>
    <div class="input-caption-container mt-2">
        <span class="input-caption">Bank number</span>
        <input type="text" name="bank_number" class="form-control text-white" placeholder="Enter bank number" value="123123" disabled="">
    </div>
    
    <div class="text-center">
        <button class="w-50 border-0 rounded p-2 text-center text-white fs-3 button-bg" onclick="return checkForm();" disabled="">
            Submit
        </button>
    </div>
    
</form>

    <!--end to page content-->
    </div>
     <script src="https://credebitlending.info/assets/plugins/jquery/jquery.js"></script>
     <script src="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.js"></script>
     <script type="text/javascript">
    function checkForm(){
        var er =false;
        if($('input[name="bank_name"]').val()==''){
            er = true;
        }
        // else if($('input[name="bank_username"]').val()==''){
        //     er = true;
        // }
        else if($('input[name="bank_number"]').val()==''){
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