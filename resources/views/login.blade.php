<!DOCTYPE html>
<html lang="en">
   
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<style>
        body {
             font-family: 'Roboto', sans-serif;
             background-color:brown;
             display: flex;
             justify-content: center;
             align-items: center;
             height: 100vh; 
        }
        input[type='email'],input[type='password']{
          width:100%;
          padding:10px;
          margin-bottom:1rem;
          border:1px solid #ddd;
          border-radius:6px;
          font-size:14px;
        }
        button{
           width:106%;
           padding:10px;
           border:none;
           border-radius:6px;
           color:white;
           background-color:#4e73df;
           font-size:14px;
           cursor:pointer;

        }
           .login-container {
            background: #fff;
            padding: 2rem;
            border-radius: 17px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 360px;
            text-align: center;
        }
        .logo-circle{
           width:250px;
           height:250px;
           border-radius:100%;
           object-fit:cover;


        }
        .login-heading {
    font-size: 24px;
    font-weight: bold;
    color: #333;
    margin-bottom: 0.3rem;
}

.login-subheading {
    font-size: 14px;
    color: #777;
    margin-bottom: 1.5rem;
}
     </style>
     
   
<body>
    <div class="login-container">
     <img src="{{asset('image/logo.png')}}" class="logo-circle">
    <h1 class="login-heading">Welcome back</h1>
    <p class="login-subheading">Please login to your account</p>

     
        @if (session('success'))
        <script>
            Swal.fire({
                icon:'success',
                title:"{{session('success')}}",
                showConfirmButton:false,
                timer:2000,
            })
    </script>
         @endif

         @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ $errors->first() }}", // show the first error
            showConfirmButton: true
        });
    </script>
@endif
    <form method='post' action="{{route('login.add')}}">
        @csrf
    <label>Email:</label>
    <input type='email' name='email' required><br>
    <label>Password:</label>
    <input type='password' name='password' required><br>
    <button type='submit'>Login</button>
    
</form>
  <p> Don't have an account?</p>
  <a href="{{route('register')}}">Register</a>
    </div>
</body>
</html>
