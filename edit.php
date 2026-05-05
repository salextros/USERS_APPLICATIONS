<?php
require_once "conection.php";
//print_r($_POST);

//OPERACION UPDATE DEL CRUD
$id = $_GET["id"];

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $NOMBRES = ($_POST["NOMBRES"] ?? "Sin nombre");
    $CORREO = ($_POST["CORREO"] ?? "Sin correo");
    $TELEFONO = ($_POST["TELEFONO"] ?? "Sin telefono");
    $DIRECCION = ($_POST["DIRECCION"] ?? "Sin direccion");

    $query = $conn->prepare("UPDATE usuarios SET NOMBRES = :NOMBRES, CORREO = :CORREO, TELEFONO = :TELEFONO, DIRECCION = :DIRECCION WHERE id = :id");
    
    $query->bindParam(":NOMBRES", $NOMBRES);
    $query->bindParam(":CORREO", $CORREO);
    $query->bindParam(":TELEFONO", $TELEFONO);
    $query->bindParam(":DIRECCION", $DIRECCION);
    $query->bindParam(":id", $id);
    
    $query->execute();

    header("Location: index.php");
    exit();
}


//FIN OPERACION UPDATE DEL CRUD



?>

<!doctype html>
<html lang="en">

<head>
    <title>USERS_APPLICATIONS</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main class="container">
        <br><br />
        <h1 class="text-center">USERS_APPLICATIONS</h1>
        <h3 class="text-center">Ediccion de usuarios (UPDATE)</h3>
        <br><br />
        <form action="" method="post">

            <div class="mb-3">
                <label for="NOMBRES" class="form-label">Nombre</label>
                <input
                    type="text"
                    class="form-control"
                    name="NOMBRES"
                    id="NOMBRES"
                    aria-describedby="helpId"
                    placeholder="Digite su nombre completo" required />
            </div>

            <div class="mb-3">
                <label for="CORREO" class="form-label">Correo</label>
                <input
                    type="text"
                    class="form-control"
                    name="CORREO"
                    id="CORREO"
                    aria-describedby="helpId"
                    placeholder="Digite su correo instituccional" required/>
            </div>

            <div class="mb-3">
                <label for="TELEFONO" class="form-label">Telefono</label>
                <input
                    type="text"
                    class="form-control"
                    name="TELEFONO"
                    id="TELEFONO"
                    aria-describedby="helpId"
                    placeholder="Digite su telefono" required />
            </div>

            <div class="mb-3">
                <label for="DIRECCION" class="form-label">Direccion</label>
                <input
                    type="text"
                    class="form-control"
                    name="DIRECCION"
                    id="DIRECCION"
                    aria-describedby="helpId"
                    placeholder="Digite su direccion" required/>
            </div>
            <br><br />
            <div class="text-center">
                <button
                    type="submit"
                    class="btn btn-warning">
                    Actualizar
                </button>

                <a name=""
                    id=""
                    class="btn btn-danger"
                    href="index.php"
                    role="button">Cancelar</a>
            </div>
        </form>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>