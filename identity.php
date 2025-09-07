<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://credebitlending.info/assets/css/style.css">
    <link rel="stylesheet" href="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.css">
    
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css">
    
    
    <title>Identify</title>
    
</head>

<body>
    <div class="custom-container">
    <!--start to page content-->
            <div class="mb-4 py-1 card-bg">
            <a href="information.php" class="text-decoration-none">
                <i class="fa-solid fa-arrow-left gray-color fs-4 ps-2 text-white"></i>
            </a>
            <p class="d-inline-block fs-4 fw-bold mb-0 ms-2 text-white text-center small-header">Wallet</p>
        </div>
        <form action="https://credebitlending.info/update/3632/identify" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="0JYzQecH8R4AyPK3lCtM6dgWS2bdGsWhfAjfTzPe">            <input type="hidden" name="_method" value="PUT">            <div class="input-caption-container">
                <span class="input-caption">Actual Name</span>
                <input type="text" name="actual_name" class="form-control text-white" value="feaf" disabled="" required="" placeholder="Enter your actual name">
            </div>
            <div class="input-caption-container mt-2">
                <span class="input-caption">ID Number</span>
                <input type="text" name="id_card_number" class="form-control text-white" value="efdae" disabled="" required="" placeholder="Enter ID number">
            </div>
            <br>
            <h5 class=" px-3  text-white">Upload ID Photo</h5>
            <div class="row px-3 ">
                <div class="col-12 mt-2">
                    <div class="img-id-container "> 
                        <label for="" class="text-white fw-bold">Front ID Card</label>
                        <img src="https://credebitlending.info/images/1808475110078686.png" alt="" class="img-placeholder custom-border">
                        <input type="file" name="id_card_front" hidden="" id="front_id" disabled="" class="img">
                    </div>
                </div>
                <div class="col-12 mt-5">
                    <div class="img-id-container">
                        <label for="" class="text-white fw-bold">Back ID Card</label>
                        <img src="https://credebitlending.info/images/1808475110216341.png" alt="" class="img-placeholder custom-border">
                        <input type="file" hidden="" name="id_card_back" id="back_id" class="img" disabled="">
                    </div>
                </div>
                <div class="col-12 mt-5">
                    <div class="img-id-container">
                        <label for="" class="text-white fw-bold">Selfie photo</label>
                        <img src="https://credebitlending.info/images/1808475110317925.png" alt="" class="img-placeholder custom-border">
                        <input type="file" hidden="" name="selfie_photo" id="selfie" class="img" disabled="">
                    </div>
                </div>
            </div>
            <br>
            <br>
            <div class="text-center">
                <button class="btn-primary py-3 text-white rounded w-50 fw-bold">
                    Submit
                </button>
            </div>
        </form>
            <!--end to page content-->
    </div>
     <script src="https://credebitlending.info/assets/plugins/jquery/jquery.js"></script>
     <script src="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.js"></script>
     <script>
    $(function(){
        $('.img-placeholder').on('click', function() {
            var imgplaceholder = $(this);
            var imgElement = $(this).closest('div').find('.img'); // Cache a reference to .img

            imgElement.trigger('click'); // Trigger click on the img element

            imgElement.on('change', function() {
                var file = this.files[0];
                var myreader = new FileReader();
                
                myreader.readAsDataURL(file);
                
                myreader.onload = function() {
                    var dataURL = myreader.result;
                    imgplaceholder.attr('src', dataURL); // Use imgplaceholder to set src
                };
            });
        });
    });
</script>



</body></html>