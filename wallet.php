<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://credebitlending.info/assets/css/style.css">
    <link rel="stylesheet" href="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.css">
    
    <script src="https://jsuites.net/v4/jsuites.js"></script>
    <link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css">
    
    
    <title>Wallet</title>
    
</head>

<body class="style" wfd-invisible="true">
    <div class="custom-container">
    <!--start to page content-->
    
<div class="custom-container">
    
        <div class="mb-4 py-1 card-bg">
        <a href="Home.php" class="text-decoration-none">
            <i class="fa-solid fa-arrow-left gray-color fs-4 ps-2 text-white"></i>
        </a>
        <p class="d-inline-block fs-4 fw-bold mb-0 ms-2 text-white text-center small-header">Wallet</p>
    </div>
    <div class="rounded second-bg p-md-3 p-sm-2">
        <div class="row m-0 no-gutters">
            <div class="col-6 text-center">
                <canvas id="progressCanvas" width="130" height="130"></canvas>
                <div style="color:white;font-weight: bold;">
                    Credit Score
                </div>
            </div>

            <div class="col-6">
                <div class="h-50 w-100 border-bt text-white fw-bold d-flex align-items-end">
                    <p class="mb-1">
                        Phone : <br><span class="fw-bolder primary-color">123123</span>
                    </p>
                </div>
                 <div class="h-50 w-100 border-bt text-white fw-bold d-flex align-items-end">
                    <p class="mb-1">
                        Account Balance : <br><span class="fw-bolder primary-color">₱ 0</span>
                    </p>
                </div>
                <!-- <p class="pt-1 mt-0 text-white fw-bold">
                    Withdrawn Amount : <br/><span class="fw-bolder primary-color">₱ 0</span>
                </p>  -->
            </div>
        </div>
        <br>
        <div class="row m-0">
            <div class="col-6 p-1 ps-0">
                <div class="second-bg rounded p-2 card-bg ">
                    <p class=" text-center mt-2 fw-bolder primary-color">₱ 0</p>
                    <p class="text-white text-center " style="font-size: 0.8em">Account Balance</p>
                </div>
            </div>
            <!-- <div class="col-6 p-1 pe-0">
                <div class="second-bg rounded p-2 card-bg">
                    <p class=" text-center mt-2 fw-bolder primary-color">₱ 0</p>
                    <p class="text-white text-center " style="font-size: 0.8em">Current Balance</p>
                </div>
            </div> -->
            <div class="col-6 p-1 ps-0">
                <div class="second-bg rounded p-2 card-bg ">
                    <p class=" text-center mt-2 fw-bolder primary-color">₱ 0</p>
                    <p class="text-white text-center " style="font-size: 0.8em">Withdrawn Amount</p>
                </div>
            </div>
            <!-- <div class="col-6 p-1 pe-0">
                <div class="second-bg rounded py-2 px-0 card-bg">
                    <p class=" text-center mt-2 fw-bolder primary-color">₱ 0.00</p>
                    <p class="text-white text-center " style="font-size: 0.8em">Amount To Account</p>
                </div>
            </div> -->
        </div>
        <br>
        <div class="shadow py-2 text-center btn-primary rounded" data-bs-toggle="modal" data-bs-target="#WithdrawModal">
            Withdraw Fund From Wallet
        </div>
                            <div class="text-white mt-2">
                <span class=" px-3 py-1 rounded bg-primary fw-bold" style="font-size:0.9em;" data-bs-toggle="modal" data-bs-target="#transaction_">
                    <i class="fa-regular fa-hand-pointer"></i>
                    View withdraw details
                </span>
            </div>
                <br>

        
                <div class="card-bg rounded  p-2">
            <div class="row m-0" id="row">
                <div id="column"></div>
                <div class="col-8 px-0">
                    <p class="mb-2 fw-bold text-white">
                        Initial Loan Requested
                    </p>
                    <p class="mb-2 text-white">
                        Base Interest Rate
                    </p>
                    <p class="mb-2 text-white">
                        Recurring Payment
                    </p>
                    <p class="mb-2 text-white">
                        Repayment Plan
                    </p>
                    <p class="mb-0 text-white">
                        Loan application progress
                    </p>
                    <p class="mt-2 mb-0">
                        <a href="javascript: ;" data-bs-toggle="modal" data-bs-target="#ContractModal" class=" text-decoration-none bg-primary px-2  shadow rounded text-white">
                            View Contract
                        </a>
                    </p>
                </div>
                <div class="col-4 px-0">
                    <p class="mb-2">
                        <span class="bg-primary px-2 shadow rounded text-white">
                            ₱ 4,829,777.00
                        </span>
                    </p>
                    <p class="mb-2 d-flex align-items-center text-white">
                        0.5 %
                    </p>
                    <p class="mb-2 d-flex align-items-center text-white">
                        ₱ 426,630.30
                     </p>
                     <p class="mb-2 d-flex align-items-center text-white">
                        12 Months
                     </p>
                     <p class="mb-0">
                        <span class=" bg-info px-2 py-1 shadow rounded text-white fw-bold" style="font-size: 0.7em;color:red">
                            Under Review
                        </span>
                    </p>
                </div>
            </div>
        </div>
                <!-- Agreement Modal -->
 <div class="modal fade" id="ContractModal" tabindex="-1" aria-labelledby="ContractModalLabel" style="display: none;" aria-hidden="true" wfd-invisible="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header " style="background: #0f1c2c">
                <h5 class="modal-title text-center text-light" id="ContractModalLabel">
                   Loan Agreement
                </h5>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 50em;"><i class="fa fa-x"></i></button>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div class="modal-body" style="background: #0f1c2c;">
                <div class="offcanvas-body small bg-opacity-10" style="font-size: 1rem;background: #0f1c2c;color:#ffff;">
            <p>
           
           Name of the Borrower:  feaf
           <br>
ID Number: efdae<br>
Registered Phone Number:   123123<br>
Loan Amount Applied:  4,829,777.00 ₱<br>
Repayment Period:  12 Months<br>
Interest Rate:  0.5%<br>
Monthly Repayment:  402,722.91 ₱<br>
Beneficiary Name:  123123<br>

<br>
Parties; Party A as the “Lender” and Party B as the “Borrower”.
<br><br>
The Party A agrees loaning certain monies (the “Loan”) to the Party B, and the Party B repaying the Loan to the Party A, the Parties agree to keep, perform and fulfil the promises and conditions set out in this Loan Agreement.
<br><br>
“Loan Agreement”, both Parties agree to and jointly abide by this agreement. adhering to the principles of equity, voluntary, honesty and reputation, there is no consensus, this Loan Agreement is signed and ensures compliance and performance by the parties.
<br><br>
Article 1
<br><br>
Loan Form: Use an unsecured ID card to request a loan.
<br><br>
Article 2
<br><br>
Premium interest rate:<br>
Interest rates, fines, service charges or any fees. Total not more than 25% per year.
<br>
Article 3
<br><br>
During the loan tenure, the Party B has to:<br>
   (1)   Pay interest at the same time;<br>
   (2)   To give principal on time;<br>
   (3)   If it is not possible to borrow money from the account due to the Party B problem, the Party B should cooperate with the Party A to finalize the payment;<br>
   (4)   Comply with all the terms of the contract.<br>
<br>
Article 4
<br><br>
   (1)   In case the Party B borrows online without using collateral, the Party A is at risk of lending. The Party B must have a borrower risk coverage fee to check the liquidity of the Party B's personal loan minimum repayment. Must be verified for financial liquidity;
<br><br>
   (2)   In the case of online Party B without collateral, The Party A run the risk of lending. Party B must show their financial status to the Party A to confirm their ability to repay their debts. The Party B will withdraw the full amount of the loan account;
<br><br>
   (3)   In the event that the credit transfer cannot be resolved due to the problems of the Party B, the Party A has the right to request the Party B to assist in handling it. After completing this operation, the Party A has to transfer the funds;
<br><br>
   (4)   The Party B shall repay the loan principal and interest within the period specified in the contract. If the Party B wants to apply for loan extension, he/she has to disburse it 5 days before the contract period;
<br><br>
   (5)   If the Party B does not repay on time on the stipulated repayment date, penalty interest will be calculated after three days at 0.5% per day.
<br><br>
Article 5
<br><br>
Party A: Before granting a loan, the Party A has the right to consider the following matters and take a decision to grant the loan as a result of the review:
<br><br>
   (1)   The Party B has entered into this Loan Agreement completion of legal formalities (if any) relating to the loan under the act, such as regulatory delivery of government permits, approvals, registrations and relevant laws;
<br>
   (2)   Whether the Party B has paid the costs associated with this Loan Agreement (if any);
<br>
   (3)   Whether the Party B has complied with the loan terms specified in this Loan Agreement;
<br>
   (4)   Whether the business and financial position of the Party B has changed adversely;
<br>&lt;
   (5)   If the Party B breaches the terms specified in this Loan Agreement.
<br>
Article 6<br>
   (1)   The Party B cannot use the loan for illegal activities. Otherwise, the Party A reserves the right to require the Party B to repay the principal and interest promptly and the legal consequences shall be borne by the Borrower;
<br><br>
   (2)   The Party B shall repay the principal and interest within the period specified in the contract. For the overdue portion, the Party A is entitled to recover the loan and collect 5% of the total amount due.
<br><br>
Article 7
<br><br>
Modification or termination of contract: In all of the above provisions, neither Party is permitted to modify or terminate the contract without permission. When either Party wishes to bring to the fore such facts in accordance with the provisions of the law, he/she must notify the other party in writing in time for the settlement. After this Loan Agreement is modified or terminated, the Party B shall repay 30% to the principal and interest in accordance with the terms of this Loan Agreement.
<br><br>
Article 8
<br><br>
Dispute Resolution: Both Parties agree to amend the terms of this Loan Agreement through negotiation. If the negotiations do not agree, you can ask the local arbitration committee to mediate or bring the matter to a local court.<br><br>

Article 9
<br><br>
The Party A assumes the credit risk of the Party B. Due to the "new corona pandemic", the central office requires Party B to purchase personal accident insurance. If the Party B is unable to repay the loan on time due to force mature, the lender may ask the insurance company to assist in the payment of the Party B's loan and the loan should be transferred to the Party B's account. Borrowing is specified in the internal contract. Half an hour after the purchase, if the Party B signs the contract but does not comply with the terms, the Party A considers it a serious fraud and will take the credit dispute to the local court. The alternative contract proposal is also presented. After purchase, if the Party A does not provide on time of promise, the Party B has the right to sue directly in the local court.
<br><br>
Article 10
<br><br>
This Loan Agreement takes effect from the date of its signing by any party (including the electronic agreement). The context of the contract has the same legal effect. The both Party keep a copy of the contract.
<br><br>
Party A: Credit provider.
<br><br>
Party B: Credit receiver. 
<br><br>

        <img src="https://credebitlending.info/signatures/2408270208131724695573.png" alt="signature" class="w-100" style="width:200px !important;  "><br>
        </p><p>
            <br>
        </p>    <br>
                    <p></p>
        </div>

            </div>
            <div class="modal-footer" style="background: #0f1c2c;">
                <button type="button" class="btn text-white" data-bs-dismiss="modal" style="width: 100%; background: #11253f;">DONE</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div>
    </div>
</div>        <!-- Agreement Modal -->
 <div class="modal fade" id="transaction_" tabindex="-1" aria-labelledby="ContractModalLabel" style="display: none;" aria-hidden="true" wfd-invisible="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header  border-bt" style="background:#0f1c2c;">
                <h5 class="modal-title text-center text-light" id="ContractModalLabel">
                   Withdraw List
                </h5>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 50em;"><i class="fa fa-x"></i></button>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
                        <div class="modal-body   primary-color" style="background:#0f1c2c;">
                   
                     <p class="mb-0 py-3 text-center text-danger">
                           No data
                           <br>
                           <i class="fa fa-circle-info fa-4x mt-1" style="color: blue"></i>
                     </p>
                                  
            </div>
            <div class="modal-footer primary-bg custom-shadow" style="border-top: none !important;background:#0f1c2c;">
                <button type="button" class="py-3 rounded border-0 text-white bg-primary " data-bs-dismiss="modal" style="width: 100%;">DONE</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div>
    </div>
</div>    </div>
        <div class="modal fade" id="WithdrawModal" tabindex="-1" aria-labelledby="WithdrawModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                   
                    <div class="modal-body card-bg">
                        <form action="https://credebitlending.info/member/3632/withdraw" method="POST" autocomplete="off">
                            <input type="hidden" name="_token" value="eX666YDDFqwGFVgEF4AKgwhL4sieSxtJSCj9y9d9" wfd-invisible="true">                            
                                <div class="form-gorup">
                                    <p class="mb-0 text-white">Account Balance</p>
                                    <input type="number" class="form-control gray-border w-100 rounded " id="amount" name="amount" min="1" required="" max="0" value="0" placeholder="Enter Amount" style="border-radius: 20em;  color: #fff;">
                                </div>
                                <div class="form-gorup">
                                    <p class="mb-0 text-white">Withdrawal Code</p>
                                    <input type="password" id="pwdcode" name="withdrawal_code" class="form-control w-100 rounded gray-border" required="" placeholder="Enter Withdrawal Code" style="color: #fff;">
                                </div>
                        </form></div>
                        <div class="modal-footer card-bg" style="justify-content: center;border-top:none !important">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="padding: 10px 25px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn bg-primary text-white" style="padding: 10px 25px">
                                Confirm
                            </button>
                            <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                        </div>
                    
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
 -->    <!--end to page content-->
    </div>
     <script src="https://credebitlending.info/assets/plugins/jquery/jquery.js" wfd-invisible="true"></script>
     <script src="https://credebitlending.info/assets/plugins/bootstrap/bootstrap.min.js" wfd-invisible="true"></script>
     <script wfd-invisible="true">
    // Get the canvas element and its 2D drawing context
    const canvas = document.getElementById('progressCanvas');
    const ctx = canvas.getContext('2d');

    // Set the canvas size and center coordinates
    const canvasWidth = canvas.width;
    const canvasHeight = canvas.height;
    const centerX = canvasWidth / 2;
    const centerY = canvasHeight / 2;

    // Function to draw the 80% circular progress bar
    function drawCircularProgress(progress) {
        // Clear the canvas
        ctx.clearRect(0, 0, canvasWidth, canvasHeight);
        ctx.fillStyle = '#FFFFFF'; // White color
        ctx.font = 'bold 18px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(`500`, centerX, centerY+5);
        // Draw the background circle
        drawCircle(centerX, centerY, centerX - 10, '#e0e0e0');

        // Calculate the angles for the progress bar (80% of the circle)
        const startAngle = Math.PI / 2;  // -90 degrees
        const endAngle = startAngle + (progress / 100) * (Math.PI * 1.6);  // 80% of 2 * PI

        // Draw the progress bar
        drawArc(centerX, centerY, centerX - 10, startAngle, endAngle, '#007BFF');
    }

    // Function to draw a circle
    function drawCircle(x, y, radius, color) {
        ctx.beginPath();
        ctx.arc(x, y, radius, 0, Math.PI * 2);
        ctx.strokeStyle = color;
        ctx.lineWidth = 20;
        ctx.stroke();
        
    }

    // Function to draw an arc
    function drawArc(x, y, radius, startAngle, endAngle, color) {
        ctx.beginPath();
        ctx.arc(x, y, radius, startAngle, endAngle);
        ctx.strokeStyle = color;
        ctx.lineWidth = 20;
        ctx.stroke();
    }

    // Initial progress value
    let progress = 63;

    // Draw the initial 80% circular progress bar
    drawCircularProgress(progress);
</script>


</body></html>