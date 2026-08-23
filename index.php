<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8 />"
        <meta name="viewport" content="width=device-width,initial-scale=1.0" />
        <title>Document</title>
        <!-- CSS External Link -->
        <link rel="stylesheet" href="style.css" />
      </head>
      <script>
           function showpass() {
               let pass = document.getElementById("password");

               if (pass.type === "password") {
                   pass.type = "text";
               } else {
                  pass.type =  "password";
               }

}
</script>
<body>
    <div class="container">
        <div class="flex-container">
            <h1 class="center">LOGIN </FORM></h1>
            <form action="check.php" method="post">
                <input type="text" name="username" placeholder="username">
                <input type="password" name="password" id="password" placeholder="password">

                <div class="options">
                    <div class="show-password">
                        <input type="checkbox" onclick="showpass()">
                        <label>showpassword</label>
                    <div>

                    <a href="forgot_password.html" class="forgot-password">
                        forgot password?

                    </a>

                  </div>

                  <button type="submit">
                      LOGIN
                  </button>

                </form>


              </div>
            </div>

          </body>
          
        

                       
           