<?php 
    include('../db_connection.php');
?>

<html>
    <head>
        <title>flower shop - HOME PAGE</title>
        <link rel="stylesheet" href="../css/admin1.css">
        <link rel="stylesheet" href="../css/admin.css">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">


        <style>
                   /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f0f0f0;
            color: black;
            font-family: var(--sm-font);

        }
        .navbar{
            -webkit-box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
            box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
            background: linear-gradient( 90deg, cyan, pink);
            color: black !important;
            font-size: 1rem;
        }
        
        .navbar-brand img{
            width: 70px;
        }
        .nav-link:hover{
            color: var(--pink)!important;
        }
        .navbar li a{
            color: var(--black) !important;
        }
        .navbar-brand img{
    width: 70px;
}

        .top {
            background-color: white;
            padding: 10px 0;
        }

        .top ul {
            list-style: none;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .top ul li {
            margin: 0 15px;
        }

        .top ul li a {
            text-decoration: none;
            color: black !important; 
            text-transform: uppercase;
            font-weight: bold;
            padding: 10px 15px;
            transition: background-color 0.3s, color 0.3s;
        }

        .top ul li a:hover {
            background-color: #555;
            border-radius: 5px;
            color: #fff;
        }

        /* Hamburger Menu for Mobile */
        .menu-toggle {
            display: none;
            font-size: 1rem;
            color: black;
            cursor: pointer;
            position: absolute;
            top: 15px;
            right: 20px;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .top ul {
                flex-direction: column;
                display: none;
                background-color: #333;
                position: absolute;
                top: 100%;
                width: 100%;
                left: 0;
                padding: 0;
            }

            .top ul li {
                margin: 10px 0;
                text-align: center;
            }

            .top ul.showing {
                display: flex;
            }
        }

        </style>
        
    </head>
    <body>
        <!-- TOP -->
        <nav class="navbar navbar-expand-md navbar-dark">
        <div class="container-fluid">
        <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "#">
               <a href="../index.php"  class="mx-3"> <img src = "../Cart_page/logo1.png" alt = "site icon" height="90" width="90"></a>
            </a>        <a class="navbar-brand d-sm-none d-lg-block" href="index.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse text-center" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_profile.php">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage-cateogry.php">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage-flower.php">Flowers</a></li>
                    <li class="nav-item"><a class="nav-link" href="list_orders.php">Order</a></li>
                    <li class="nav-item"><a class="nav-link" href="list_users.php">Users List</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

      <!-- Bootstrap JS and dependencies -->
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
         <script>
        function toggleMenu() {
            var menu = document.querySelector('.top ul');
            menu.classList.toggle('showing');
        }
    </script>
</body>
</html>

  