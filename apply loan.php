<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://credebitlending.info/assets/css/style.css">
    <link rel="stylesheet" href="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.css">
    
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css">
    
    
    <title>Apply Loan</title>
    
</head>

<body>
    <div class="custom-container">
    <!--start to page content-->
     <div class="mb-4 py-1 card-bg">
    <a href="Home.php" class="text-decoration-none">
        <i class="fa-solid fa-arrow-left gray-color fs-4 ps-2 text-white"></i>
    </a>
    <p class="d-inline-block fs-4 fw-bold mb-0 ms-2 text-white text-center small-header">Apply loan</p>
</div>
<h4 class="text-center text-white">
    Quick cash loan online
</h4>
<p class="text-center text-white">
    Apply from PHP 80,000 up to PHP 5,000,000
</p>
<form action="https://credebitlending.info/loan/3632/money" method="POST" id="app" class="mt-3" data-v-app="">
    <input type="hidden" name="_token" value="eX666YDDFqwGFVgEF4AKgwhL4sieSxtJSCj9y9d9"> 
    <input type="text" name="amount" value="80000" style="display: none;">
    <input type="text" name="interest_rate" value="0.005" style="display: none;">
    <input type="text" name="monthly" value="12" style="display: none;">
    <div class="input-caption-container mt-2" style="margin-bottom: 5px !important;">
        <span class="input-caption">I am applying for</span>
        <input type="text" name="present_address" class="form-control text-white" 
        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="80000">
    </div>
        <div class="tran-bg p-2 rounded"><input type="range" class="w-100" id="slider" min="80000" max="5000000" value="80000">
        <div class="row mb-2"><div class="col-6 text-white"><small>80,000</small>
    </div><div class="col-6 text-end text-white"><small>5,000,000</small>
    </div></div>
    <div class="row m-0"><div class="col-3 p-1"><button type="button" class="rounded main-bg btn-months active" data-month="12"> 12 Months </button>
</div><div class="col-3 p-1"><button type="button" class="rounded main-bg btn-months text-white" data-month="24"> 24 Months </button>
</div><div class="col-3 p-1"><button type="button" class="rounded main-bg btn-months text-white" data-month="36"> 36 Months </button></div><div class="col-3 p-1">
    <button type="button" class="rounded main-bg btn-months text-white" data-month="48"> 48 Months </button>
</div></div>
<div class="main-border rounded p-2 mt-2"><div class="row m-0"><div class="col-7 p-0"><p class="text-white mb-0">Initial Loan Requested</p>
</div><div class="col-5 p-0"><p class="text-white fw-bold">: ₱ 80000</p></div></div><div class="row m-0"><div class="col-7 p-0"><p class="text-white mb-0">Base Interest Rate</p>
</div><div class="col-5 p-0"><p class="text-white fw-bold">: 0.5%</p></div></div><div class="row m-0"><div class="col-7 p-0"><p class="text-white mb-0">Recurring Payment</p>
</div><div class="col-5 p-0"><p class="text-white fw-bold">: ₱ 7066.67</p>
</div></div>
<div class="row m-0"><div class="col-7 p-0"><p class="text-white mb-0">Repayment Plan</p>
</div><div class="col-5 p-0"><p class="text-white fw-bold mb-1">: 12 months</p>
</div></div>
</div><div class="text-center mt-2"><p><input type="checkbox" checked="" id="agree">
<span class="text-white" data-bs-toggle="modal" data-bs-target="#agreement">I Agree User Agreement</span></p></div><div class="text-center mt-2">
    <div class="rounded bg-primary px-5 py-2 text-white btn" id="apply" data-bs-toggle="modal" data-bs-target="#LoanModal"> Apply Now </div>
</div><div class="main-border rounded p-2 mt-2"><p class="fw-bolder primary-color" style="margin-bottom: 0px;">Notice:</p>
<p class="primary-color"><small> Before applying for loan make sure that you complete the information requirements. </small>
</p></div></div>
<div class="modal fade" id="LoanModal" tabindex="-1" aria-labelledby="LoanModalLabel" aria-hidden="true"><div class="modal-dialog modal-fullscreen-sm-down">
    <div class="modal-content" style="background-color: rgb(15, 28, 44);"><!-- <div class="row"> --><h1 class="text-light text-center digit txt-account pt-2">
    </h1><div class="card shadow device-desk-account mb-5 text-white" style="padding-top: 0px; margin-top: 0.7%; background: rgba(0, 0, 0, 0.1);"><div class="header-account">
        <div class="modal-header text-white">
            <h2 class="modal-title text-center" id="exampleModalToggleLabel2"> Loan Application </h2>
        <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div style="height: 15px;"></div><span class="fs-fw text-center w-100" style="font-size: 18px; font-weight: 600; display: inline-block;">Loan amount applied</span>
    <div class="txt-amount mt-2 text-white"><h6 id="loan_amount" class="text-white text-center">₱ 80000</h6>
</div></div>
<hr>
<div class="main-border rounded p-3"><p class="text-white mb-0">Borrower</p><p><small class="primary-color">feaf</small></p>
<p class="text-white mb-0">Beneficiary Bank</p>
<p><small class="primary-color">123123</small></p><p class="text-white mb-0">Recurring Payment</p><p>
    <small class="primary-color" id="repayment_amount"> ₱ 7066.67</small></p><p class="text-white mb-0">Repayment Plan
    </p>
    <p><small class="primary-color repayment_period" id="repayment_period">12 months</small>
</p><p class="text-white mb-0">Date</p><p class="mb-0">
    <small class="primary-color repayment_period" id="repayment_period">31-08-2024</small>
</p></div>
<div class="btn-submit text-center text-center"><button type="submit" class="w-50 rounded py-3 text-white bg-primary border-0">Confirm</button>
</div><br><!-- </div> --></div></div></div></div></form>
<div class="modal fade" id="agreement" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" 
aria-labelledby="staticBackdropLabel" aria-hidden="true" style="margin:0 auto;height:90%;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header--sticky" style="background-color:#0f1c2c;color:white;">
                <h1 class="modal-title text-center" id="staticBackdropLabel" style="color:white;font-size: 16px;text-align: center;;">
                    &nbsp;
                    Policy Conditions
                </h1>
                <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" x-init="" style="background-color:#0f1c2c;color:#ffff;overflow: scroll;">
                
            

                <h6>Loan Agreement</h6>

                        1. Conditions and Contracts:
                        <br><br>
                        (1) After the borrower receives the loan balance, it is not applicable to illegal things / gambling / drug bad behavior, etc.
                        <br><br>
                        (2) The proof of matter must be completed within 1 day. , if the borrower fails to buy insurance certification within the specified time.
                        Companies must submit documents for lawyers to intervene in the preliminary investigation. and will contact the guarantor in advance for investigation.
                        <br><br>
                        (3) After the new borrower is approved, it must have a guaranteed reserve fund or purchase credit insurance from the company.
                        In order to check whether the new customer can pay off the debt after getting the loan amount.
                        (For borrowers who have paid installments with the company, no mortgage or credit insurance is required.)
                        <br><br>
                        (4) After signing the contract If the company finds any abnormal behavior or blacklist.
                        The company will have the right to suspend the borrower's loan. and within 3 days to check and find a solution to the internal problem,
                        Otherwise, the company has the right to refuse this contract.
                        <br><br>
                        (5) Results from bank approval, if it is not convenient for each borrower to use the securities as collateral for the loan.
                        The company will be exposed to the risk of making loans to borrowers.<br>
                        Therefore, the financial liquidity of the "borrower" needs to be checked.
                        Lenders must submit a loan amount deposit, which is approximately 5% - 10% of the loan amount.
                        <br>
                        (depending on the credit department again) to create a credit history that demonstrates the lender's ability to pay off the loan.
                        <br><br>
                        (6) The Borrower undertakes that, if the Borrower agrees to the Agreement, if the Borrower fails to comply with the contract, for whatever reason,
                        The lender has the right to terminate the contract and require the borrower to pay principal and interest.
                        Borrowers are required to pay damages in various court costs including attorney fees and litigation.
                        If the borrower cancels the contract must pay 30% - 50% of the loan amount. paid to the lender.
                <br><br>

            </div>
            <div class="d-grid modal-footer modal-footer--sticky " style="background:#0f1c2c;margin:0 auto;width:100%;padding-top:0px; padding-bottom: 0px;display: inherit !important;box-shadow: 0px 1px 5px 0px #000000;">
                <button class="btn bg-primary rounded-3 text-white" data-bs-dismiss="modal" aria-label="Close" style="width:100%;">DONE</button>
            </div>
    </div>
    </div>
</div>
<!-- 
<script>
  jSuites.notification({
        error: 1,
        name: '',
        message: 'xxxxxxxxxxxxxx  ',
    });
</script> -->
<!-- 
 -->
    <!--end to page content-->
    </div>
     <script src="https://credebitlending.info/assets/plugins/jquery/jquery.js"></script>
     <script src="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.js"></script>
     <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<script>
       
    const app = Vue.createApp({
        delimiters: ['[[', ']]'],
        data() {
            return {
                initAmount:'80000',
                month:12,
                activeMonth: 12,
                repayment:((80000/12)+(80000*0.5/100)).toFixed(2),

            }
        },
        methods : {
            inputRange(event) {
                this.initAmount=event.target.value;
                if(this.initAmount>5000000){
                    this.initAmount = 5000000;
                    jSuites.notification({
                        error: 1,
                        name: '',
                        message: "Loan amount should be between 80,000-5,000,000 ₱",
                    });
                }
                this.repayment=((event.target.value/this.month)+(event.target.value*0.5/100)).toFixed(2);
            },
            setMonth(month){
                this.month=month;
                this.activeMonth=month;
                this.repayment=((this.initAmount/this.month)+(this.initAmount*0.5/100)).toFixed(2);
            }
        }
    })
    app.mount('#app')
</script>


</body></html>