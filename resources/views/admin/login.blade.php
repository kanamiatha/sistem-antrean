<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}


body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    font-family:Arial, Helvetica, sans-serif;


    background-image:

    linear-gradient(
        rgba(0,72,140,0.65),
        rgba(0,72,140,0.65)
    ),

    url("{{ asset('images/background.png') }}");


    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;

}



.login-container{

    width:100%;

    max-width:420px;

    padding:20px;

}



.brand{

    text-align:center;

    color:white;

    margin-bottom:25px;

}



.brand h1{

    font-size:28px;

    font-weight:700;

    margin-bottom:8px;

    text-shadow:

    0 3px 8px rgba(0,0,0,.5);

}



.brand p{

    font-size:14px;

}




.login-card{


    background:white;


    padding:35px;


    border-radius:20px;


    box-shadow:

    0 20px 50px rgba(0,0,0,.3);


}




.login-card h2{


    text-align:center;


    font-size:23px;


    margin-bottom:8px;


}



.subtitle{


    text-align:center;


    color:#6b7280;


    font-size:14px;


    margin-bottom:25px;


}



.form-group{


    margin-bottom:18px;


}



label{


    display:block;


    margin-bottom:7px;


    font-size:14px;


    font-weight:bold;


}




input{


    width:100%;


    padding:14px;


    border-radius:10px;


    border:1px solid #d1d5db;


    font-size:15px;


}



input:focus{


    outline:none;


    border-color:#2563eb;


}



.login-button{


    width:100%;


    padding:14px;


    border:none;


    border-radius:10px;


    background:#0066cc;


    color:white;


    font-weight:bold;


    font-size:15px;


    cursor:pointer;


    margin-top:5px;


}



.login-button:hover{


    background:#004c99;


}




.error{


    background:#fee2e2;


    color:#991b1b;


    padding:12px;


    border-radius:8px;


    margin-bottom:20px;


    font-size:14px;


}




.security-info{


    margin-top:20px;


    padding-top:15px;


    border-top:1px solid #ddd;


    text-align:center;


    color:#9ca3af;


    font-size:12px;


}


</style>


</head>



<body>



<div class="login-container">



    <div class="brand">

        <h1>
            Sistem Antrean Pelayanan
        </h1>

        <p>
            Panel Administrasi
        </p>

    </div>





    <div class="login-card">


        <h2>
            Login Admin
        </h2>



        <div class="subtitle">

            Masukkan username dan password admin

        </div>





        @if ($errors->any())

        <div class="error">

            @foreach ($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

        @endif





        <form 
            action="{{ route('admin.login.process') }}" 
            method="POST"
            autocomplete="off"
            id="loginForm">


            @csrf



            <div class="form-group">


                <label>
                    Username
                </label>


                <input

                    type="text"

                    name="username"

                    id="username"

                    placeholder="Masukkan username"

                    autocomplete="new-username"

                    value=""

                    required>

            </div>







            <div class="form-group">


                <label>
                    Password
                </label>


                <input

                    type="password"

                    name="password"

                    id="password"

                    placeholder="Masukkan password"

                    autocomplete="new-password"

                    value=""

                    required>


            </div>







            <button class="login-button">

                MASUK

            </button>



        </form>






        <div class="security-info">

            Halaman khusus administrator.

        </div>



    </div>



</div>





<script>

document.addEventListener("DOMContentLoaded", function(){


    let username = document.getElementById("username");

    let password = document.getElementById("password");


    // kosongkan form saat halaman dibuka

    username.value = "";

    password.value = "";



    // hapus autofill browser

    setTimeout(function(){

        username.value = "";

        password.value = "";

    },500);



});



// cegah browser kembali ke halaman cache

window.history.replaceState(null,null,window.location.href);


</script>



</body>

</html>