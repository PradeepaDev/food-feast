<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
/* body { margin: 0; font-family: Arial, sans-serif; } */

        /* Header bar */
        .header {
            background-color: #216bb0ff; /* teal-blue gradient */ 
            display: flex;
            justify-content: space-between;  /* logo left, links right */
            align-items: center;
            padding: 10px 20px;
        } 
        /* logo */
        .header img {
          margin-left: 0;
          border-radius:100%;
          object-fit:cover;
        }

        /* Navigation links */
         .nav-links {
            display:flex;
            gap: 25px;
         }
         .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            text-align: center;
            margin-left: 25px;
            display: flex;
            flex-direction: column; /* icon on top, text at bottom */
           align-items: center;
        }

        .nav-links a span {
            font-size: 12px; /* smaller text under icon */
            margin-top: 4px;
        } 

         .nav-links a:hover {
            opacity: 0.9;
        } 
        h1{
            text-align:center;
        }
    </style>
<body>

    <!-- ---headers---  -->
   <div class='header'>
        <img src="{{asset('image/logo.png')}}" alt='logo' width=90>
        <div class='nav-links'>
        <a href="#"><div>🏠</div><span>Home</span></a>
        <a href="#"><div>🔍</div><span>Search</span></a>
        <a href="#"><div>🛒</div><span>Cart</span></a>
        <a href="#"><div>👤</div><span>Profile</span></a>
        <a href="#"><div>🚪➡️</div><span>Logout</span></a>
        </div>
    </div>


     <!-- welcome -->
    <h1>welcome,{{Auth::user()->name}}👋<h1>

    <h3>Special Offers</h3>    
    <h3>Availble Restaurants</h3>
    <h3>Popular Dishes</h3>
    
       
</body>
</html>
