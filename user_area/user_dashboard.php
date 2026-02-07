<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="user_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <link rel="stylesheet" href="../bootstrap.min.css">
</head>
<body>
    <div class="main-container d-flex">
        <div class="side-bar" id="side-nav">
            <div class="header-box px-2 pt-3 pb-4 d-flex justify-content-between">
                <h1 class="fs-4"><span class="bg-white text-dark rounded shadow px-2 me-2"><img src="../images/flower-logo.png" alt="" style="width:100px;"></span><span class="text-white">BLOOMS</span></h1>
                <button class="btn d-md-none d-block close-btn px-1 py-0 text-white"><i class="fa-solid fa-bars-staggered"></i></button>
            </div>
            <ul class="list-unstyled px-2">
                <!-- Set Profile as active by default -->
                <li class="active"><a href="#" class="text-decoration-none px-3 py-2 d-block" data-target="profile"><i class="fa-solid fa-user mx-3"></i>Profile</a></li>
                <li class=""><a href="#" class="text-decoration-none px-3 py-2 d-block" data-target="orders"><i class="fa-solid fa-cart-shopping mx-3"></i>My Orders</a></li>
                <li class=""><a href="#" class="text-decoration-none px-3 py-2 d-block" data-target="history"><i class="fa-solid fa-book mx-3"></i>Order History</a></li>
                <li class=""><a href="#" class="text-decoration-none px-3 py-2 d-block" data-target="delete"><i class="fa-solid fa-circle-xmark mx-3"></i>Delete Account</a></li>
                <hr class="h-color mx-2">
                <li class=""><a href="#" class="text-decoration-none px-3 py-2 d-block" data-target="services"><i class="fa-solid fa-taxi mx-3"></i>Services</a></li>
                <li class=""><a href="logout.php" class="text-decoration-none px-3 py-2 d-block"><i class="fa-solid fa-right-from-bracket mx-3"></i>Log out</a></li>
            </ul>
        </div>
        <div class="content">
            <nav class="navbar navbar-expand-md navbar-light bg-light shadow">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between d-md-none d-block">
                        <a class="navbar-brand fs-4" href="#">Bloom</a>
                        <button class="btn px-1 py-0 open-btn"><i class="fa-solid fa-bars-staggered"></i></button>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-round mx-5" id="navbarSupportedContent">
                        <ul class="navbar-nav mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="home" href="../index.html">Home</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Set the Profile section as active by default -->
            <div id="profile" class="dashboard-content px-3 pt-4 section-content active">
    <h2 class="fs-5">Profile</h2>
    <p></p>
</div>


            <div id="orders" class="dashboard-content px-3 pt-4 section-content">
                <h2 class="fs-5">My Orders</h2>
                <p>This is the orders section.</p>
                <?php include 'cart.php'; ?>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script>
        $(".side-bar ul li a").on('click', function(){
            var target = $(this).data('target');
            $(".section-content").removeClass('active');
            $("#" + target).addClass('active');

            $(".side-bar ul li.active").removeClass('active');
            $(this).parent().addClass('active');
        });

        $('.open-btn').on('click', function(){
          $('#side-nav').addClass('active');
        });

        $('.close-btn').on('click', function(){
          $('#side-nav').removeClass('active');
        });
    </script>
</body>
</html>
