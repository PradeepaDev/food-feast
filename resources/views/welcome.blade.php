<!DOCTYPE html>
<html lang="en">
<link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amul_kitchen</title>
</head>
<style>
       body, html {
        margin: 0;
        padding: 0;
        height: 100%;
         
    }

    .welcome {
        display: flex;
        height: 100vh;
    }

    .image {
        width: 50%;     
        height: 100%;   
        object-fit: cover;
    }
   .msg{
         width:50%;
         text-align:center;
         font-size:50px;
    font-family: 'Agbalumo', sans-serif;
     display: flex;
        flex-direction: column;
        justify-content: center; 
        align-items: center;
   gap: 15px;
    }
</style>
<body>
    <div class="welcome">
<img src="{{asset('image/logo.png')}}" class='image'>
         <div class="msg">
        <p>Viviksha Shathmikasri Kitchen</p>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>

        </div>

</div>
</body>
</html>
