<?php
//Esta es una prueba para probar git en la nueva computadora, espero que funcione correctamente.

require_once "conection.php";

//READ OPERATION
$query = $conn->prepare("SELECT * FROM usuarios");
$query->execute();
$usuarios = $query->fetchAll();
//END READ OPERATION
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
        <h3 class="text-center">Listado de usuarios (READ)</h3>
        <br><br />

        <a name="" id="" class="btn btn-primary" href="create.php" role="button">Crear Usuario</a>
        <br><br />
        <div
            class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">NOMBRES</th>
                        <th scope="col">CORREO</th>
                        <th scope="col">TELEFONO</th>
                        <th scope="col">DIRECCION</th>
                        <th scope="col">FECHA</th>
                        <th scope="col">ACCIONES</th>

                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $user): ?>
                        <tr>
                            <td><?php echo $user['ID']; ?></td>
                            <td><?php echo $user['NOMBRES']; ?></td>
                            <td><?php echo $user['CORREO']; ?></td>
                            <td><?php echo $user['TELEFONO']; ?></td>
                            <td><?php echo $user['DIRECCION']; ?></td>
                            <td><?php echo $user['FECHA_REGISTRO']; ?></td>
                            <td>
                                
                                <a name=""
                                    id=""
                                    class="btn btn-success"
                                    href="edit.php?id=<?php echo $user['ID']; ?>"
                                    role="button">Editar</a >

                                <a name=""
                                    id=""
                                    class="btn btn-danger"
                                    href="delete.php?id=<?php echo $user['ID']; ?>"
                                    role="button">Eliminar</a>
                            </td>
                                
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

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