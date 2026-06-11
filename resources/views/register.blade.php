<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

</head>
<style>
    body{
        background-color:brown;
        align-items:center;
        justify-content:center;
        height:100vh; 
        display: flex;

    }
   .reg_container{
    background:white;
    max-width:360px;
    width: 100%;
    padding:2rem;
    border-radius:17px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0,1);

   }
   .logo-circle{
           width:250px;
           height:250px;
           border-radius:100%;
           object-fit:cover;
}

input[type='text'],input[type='email'],input[type='password']{
        width:100%;
          padding:10px;
          margin-bottom:1rem;
          border:1px solid #ddd;;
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
        .login-subheading {
    font-size: 18px;
    color: #777;
    margin-bottom: 1.5rem;
}
   
</style>
  
<body>
    <div class="reg_container">
        <img src="{{asset('image/logo.png')}}" class="logo-circle">
        <h1 class="login-heading">Welcome</h1>
    <p class="login-subheading">Create your account</p>
      <form action="{{route('register.add')}}" method='POST'>
        @csrf
        <label>Username:</label>
        <input type="text" name="username"><br>
        <label>Email:</label>
        <input type="email" name="email"><br>
        <label>Password:</label>
        <input type="password" name="password"><br>
        <button type='submit'>Register</button>
      </form> 
      <p>Already have an account?</p>
      <a href="{{route('login')}}">login</a>
    </div>   
    @if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Invalid',
        html: "{!! implode('<br>', $errors->all()) !!}",
        timer: 3000,
        showConfirmButton: true
    });
</script>
@endif
</body>

    


</html>
