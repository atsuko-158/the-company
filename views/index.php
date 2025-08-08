<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Bootstrap CDN Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div style="height: 100vh;">
        <div class="row h-100 m-0">
          <div class="card w-25 my-auto mx-auto">
               <div class="card-header bg-white border-0 py-3">
                <h1 class="text-center">LOGIN</h1>
            </div>
            <div class="card-body">
                <form action="../actions/login-action.php" method="post">
                    <input type="text" name="username" id="username" class="form-control mb-2" placeholder="USERNAME" required autofocus>
                    <input type="password" name="password" id="password" class="form-control mb-5" placeholder="PASSWORD" required>

                    <button type="submit" class="btn btn-primary w-100">LOGIN</button>
                </form>
                <p class="text-center mt-3 small"><a href="register.php">create account</a></p>

            </div>
          </div>
           

        </div>

    </div>  
</body>
</html>