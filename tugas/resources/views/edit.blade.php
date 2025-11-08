<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;1,500&display=swap');
        *{
            margin: 0;
            padding: 0;
            font-family: "poppins";
        }
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(45deg ,#996d43,60% ,#3b2106);
        }
        h2{
            color: #333;
            font-size: 32px;
        }
        h2 span{
            color: #996d43;
            margin-left: 7px;
        }
        .container{
            height: auto;
            width: 410px;
            background: #eee;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            margin-top: 80px;
            padding: 20px 0;
        }
        .Form{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .input-box{
            margin: 38px 0;
            height: 40px;
            width: 300px;
            border-bottom: 2px solid rgba(0,0,0,.5);
            position: relative;
        }
        .input-box input{
            width: 90%;
            height: 100%;
            float: right;
            border: none;
            outline: none;
            font-size: 15px;
            color: rgba(0,0,0,.9);
            padding: 5px 0;
            background: transparent;
        }
        .input-box label{
            position: absolute;
            left: 0;
            transform: translateY(-56%);
            font-size: 15px;
            font-weight: 500;
            color: #333;
        }
        .input-box i{
            position: absolute;
            left: 0px;
            transform: translateY(75%);
            font-size: 22px;
            color: rgba(0,0,0,.5);
        }
        input::placeholder{
            font-size: 13px;
        }
        .btn{
            width: 100%;
            height: 40px;
            margin-top: 20px;
            border-radius: 50px;
            border: none;
            outline: none;
            background: linear-gradient(45deg ,#996d43,60% ,#562f05);
            font-size: 19px;
            font-weight: 500;
            color: #eee;
            position: relative;
            cursor: pointer;
            z-index: 1;
            overflow: hidden;
        }
        .btn::before{
            content: "";
            position: absolute;
            left: 0;
            top: 0%;
            height: 100%;
            width: 0%;
            background: linear-gradient(45deg ,#562f05,60% ,#996d43);
            transition: .5s ease;
            z-index: -1;
        }
        .btn:hover{
            color: #eee;
        }
        .btn:hover:before{
            width: 100%;
        }
        p{
            color: rgba(0,0,0,.5);
            font-size: 13px;
            font-weight: 500;
            margin: 25px 0;
        }
        .RegisteBtn a{
            text-decoration: none;
            font-size: 14px;
        }
        .back {
            padding-top: 20px;
        }
        .back a{
            text-decoration: none;
            color: #996d43;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="Form login-form">
            <h2>Edit<span>User</span></h2>
            <form action="{{ route('update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="input-box">
                    <i class='bx bxs-user'></i>
                    <label for="#">Nama</label>
                    <input type="text" name="name" value="{{ $user->name }}" placeholder="Masukan nama" required>
                </div>
                <div class="input-box">
                    <i class='bx bxs-envelope' ></i>
                    <label for="#">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" placeholder="Masukan email" required>
                </div>
                <input class="btn" type="submit" value="Simpan">
            </form>
            <div class="back">
                <a href="{{ route('home') }}">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
