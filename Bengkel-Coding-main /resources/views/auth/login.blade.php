<x-layouts.guest title="Login">
    <style>
        body {
            background-color: #FFD6E0; /* 🌸 Pink pastel lembut */
            font-family: 'Poppins', sans-serif;
        }

        .card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #FF9BB3;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            font-weight: bold;
            font-size: 1.3rem;
        }

        .btn-primary {
            background-color: #FF9BB3;
            border-color: #FF9BB3;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #FF82A9;
            border-color: #FF82A9;
        }

        .login-box {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box-msg {
            font-size: 1rem;
            color: #555;
        }

        a {
            color: #FF4E8E;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
            color: #FF1E6E;
        }
    </style>

    <div class="login-box">
        <div class="card card-outline card-primary" style="width: 360px;">
            <div class="card-header text-center">
                <b>Poli</b>klinik
            </div>
            <div class="card-body">
                <p class="login-box-msg">Login ke akun anda</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Email" name="email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Password" name="password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <p class="alert alert-danger">{{ $errors->first() }}</p>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block" name="submit">Login</button>
                        </div>
                    </div>
                </form>

                <div class="row mt-3 justify-content-center">
                    <div class="col-12 text-center">
                        <span>Belum punya akun? <a href="{{ route('register') }}">Register</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
