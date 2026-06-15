<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm" id="mainNav">
            <div class="container px-5">
                <a class="navbar-brand fw-bold" href="index.php">S. A. U.</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="bi-list"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto me-4 my-3 my-lg-0">

                        <!-- <li class="nav-item"><a href="index.php" class="nav-link me-lg-3">Current Accounts</a></li>
                        <li class="nav-item"><a href="collection.php" class="nav-link me-lg-3">Collections</a></li>
                        <li class="nav-item"><a href="paymentlist.php" class="nav-link me-lg-3">Payment List</a></li>
                        <li class="nav-item"><a href="ds.php" class="nav-link me-lg-3">OR & Distribution</a></li>
                        <li class="nav-item"><a href="students.status.php" class="nav-link me-lg-3">Students</a></li>
                        <li class="nav-item"><a href="students.details.php" class="nav-link me-lg-3">Students Contact Details</a></li> -->

                        <div class="dropdown px-3">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                                Accounting
                            </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="student.emails.php">Students' Email</a></li>
                                    <li><a class="dropdown-item" href="full.paid.students.php">Fully Paid Students<span class="badge bg-danger rounded-pill float-end">Discontinued</span></a></li>
									<li><a class="dropdown-item" href="student.discounts.php">Student Discounts</a></li>
									<li><a class="dropdown-item" href="or.php">Official Receipts</a></li>
									<li><a class="dropdown-item" href="cancelled.or.php">Cancelled OR</a></li>
									<li><a class="dropdown-item" href="all.tellers.php">All Tellers</a></li>
									<li><a class="dropdown-item" href="monthly.summary.receipts_v0.php">MSR</a></li>
									<li><a class="dropdown-item" href="otherfees.php">Other Payments</a></li>
									<li><a class="dropdown-item" href="daterange.or.php">OR by Chronological Order</a></li>
									<li><a class="dropdown-item" href="filterbyspn.php">Filter by SPN<span class="badge bg-danger rounded-pill float-end">Discontinued</span></a></li>
									<li><a class="dropdown-item" href="overpayments.php">Over Payments</a></li>
                                </ul>
                        </div>
                        
                        <div class="dropdown px-3">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                                Record's
                            </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="student.info.php">Students Contact Details</a></li>
                                </ul>
                        </div>
						
						<div class="dropdown px-3">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                                IT
                            </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="withoutchinese.php">Students without Chinese Name</a></li>
									<li><a class="dropdown-item" href="withoutlrn.php">Students without LRN</a></li>
                                    <li><a class="dropdown-item" href="strandvssection.php">SHS Strand VS Section</a></li>
                                </ul>
                        </div>

                    </ul>
                    <button class="btn btn-primary rounded-pill px-3 mb-2 mb-lg-0" onclick="printContent('printarea')" data-bs-toggle="modal" data-bs-target="#feedbackModal">
                        <span class="d-flex align-items-center">
                        <i class="fa-solid fa-print"></i>&nbsp;&nbsp;
                            <span class="small">Print</span>
                        </span>
                    </button>
                </div>
            </div>
        </nav>