<?php
$titulo = 'Login';
require_once __DIR__ . '/includes/head.php';
?>

<div class="login">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4">
                <div class="card">
                    <div class="card-body">

                        <h1>Entre em Ações Fácil</h1>

                        <form action="/acoes/login/autenticar" method="post">

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Senha</label>
                                <input type="password" name="senha" class="form-control">
                            </div>

                            <div class="mb-3">
                                <button type="submit" onclick="" class="btn btn-primary">
                                    Enviar
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


</body>

</html>