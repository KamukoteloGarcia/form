<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login | Hospital</title>
        <style>
                  
        *{
    margin: 0;
    padding: 0;
    list-style: none;
    text-decoration: none;
    outline: none;
}
 
body{
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    overflow: hidden;
    position: relative;
    /* background: url('/assets/img/fundo3.jpg');
    background-repeat: no-repeat;
    filter: blur(7px);
    background-position: top center;
    background-size: cover; 
    filter: blur(2px); */
}

img{
    width: 100vw;
    height: 100vh;
    filter: blur(12px);

}

form{
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    height: 45vh;
    background-color: transparent;
    box-shadow: 0px 0px 20px white;
    width: 25vw;
    padding-inline: 20px;
    padding-block: 10px;
    border-radius: 10px;
    backdrop-filter: blur(35px);
    overflow: hidden;

    &::after{
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        left: 0;
        top: -100%;
        background: linear-gradient(120deg, rgba(255, 255, 255, 0.349), transparent);
        transition: all 0.5s;
    }

    &:hover::after{
        top: 100%;
    }
    

    & h1{
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        color: rgb(226, 225, 225);
        text-align: center;
        margin-bottom: 10px;
        margin-top: 15px;
    }

    & fieldset{
        margin-top: 10px;
        border: none;
        height: 42vh;
        padding-top: 20px;
        overflow: hidden;

        & .inputBox{
            margin-bottom: 20px;
            position: relative;

            & label{
                position: absolute;
                top: 0;
                left: 0;
                color: whitesmoke;
                font-size: 17px;
            }

            
            & .inputUser{
                width: 100%;
                padding: 7px;
                padding-left: 7px;
                margin-bottom: 10px;
                font-size: 1rem;
                background: none;
                border: none;
                border-bottom: 1px solid #ffffffd0;
                color: white;
                font-family: helvetica, sans-serif;
                
                


                &:focus ~ label, &:valid ~ label{
                    transition: 500ms;
                    top: -20px;
                    pointer-events: none;
                    font-size: 11px;
                    color: dodgerblue
                }

            }
            
            
        }
        /* & a{
            margin-top: 10px;
        } */

        & .env{
            position: relative;
            /* top: 12px; */
            width: 100%;
            padding: 10px;
            border-radius: 15px;
            margin-bottom: 10px;
            
            border: none;

            &:hover{
                transition: 400ms;
                background: linear-gradient(to right, rgb(45, 74, 238), rgba(103, 34, 233, 0.781));
                color: white
                ;
            }
        }

        & .nav{

            display: flex;
            justify-content: space-between;
            
            & a{















































                color: rgb(97, 134, 236);

                &:hover{
                    color: rgb(56, 93, 196);
                    transition: color 0.3s;
                }
            }
        }

    }

}

        </style>
    </head>
    <body>
        <img src="assets/img/fundo3.jpg">
        <form action="" method="post">
            <h1>Login</h1>
            <fieldset>
                <div class="inputBox">
                    <input type="text" name="email" id="email" class="inputUser" required>
                    <label for="email" class="labelInput">E-mail</label>
                </div>

                <div class="inputBox">
                    <input type="password" name="senha" id="senha" class="inputUser" required>
                    <label for="senha" class="labelInput">Senha</label>
                </div>

                <input type="submit" value="Enviar" class="env">
                <!-- <br><br> -->
                <div class="nav">
                    <a href="#">Esqueceu a senha?</a>
                    <a href="cadastro.html">Criar conta</a>
                </div>
            </fieldset>
        </form>
        <script src="assets/js/script.js" async defer></script>
    </body>
</html>