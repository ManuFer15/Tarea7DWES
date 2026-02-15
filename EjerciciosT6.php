<?php
    /**
     * Clase Libros para la gestión de autores y libros en base de datos
     * Proporciona métodos para realizar operaciones CRUD sobre autores y libros
     */
    class Libros{
        //RA06_D
        Private $host = "localhost";
        Private $usuario = "root";
        Private $password = "";
        Private $db = "libros";
        public $conn;
        /**
         * Establece la conexión con la base de datos MySQL
         * Utiliza las credenciales definidas en las propiedades de la clase
         *
         * @return mysqli|false Retorna el objeto de conexión MySQLi si es exitosa,
         *                      termina la ejecución con mensaje de error si falla
         */
        public function conexion(){
            $this->conn = mysqli_connect($this->host, $this->usuario, $this->password, $this->db);
            if ($this->conn->connect_error) {
                die("Error al conectar con la base de datos" . $this->conn->connect_error);
            }
            return $this->conn;
        }
        //RA06_E
        /**
         * Consulta un autor específico por su ID en la base de datos
         *
         * @param int $idAutor ID único del autor a consultar
         * @return array Retorna un array asociativo con los datos del autor encontrado,
         *               o un array vacío si no se encuentra o hay error
         */
        public function consultarAutores($idAutor){
            $stmt = $this->conn->prepare("SELECT * FROM autor WHERE id = ?");
            if(!$stmt){
                echo "Error en la preparación: " . $this->conn->error;
                return [];
            }
            $stmt->bind_param("i", $idAutor);
            $stmt->execute();
            $result = $stmt->get_result();
            $autores = [];

            while ($fila = $result->fetch_assoc()) {
                $autores[] = $fila;
            }
            $stmt->close();
            return $autores;
        }
        /**
         * Obtiene todos los autores registrados en la base de datos
         *
         * @return array Retorna un array multidimensional con todos los autores,
         *               cada elemento es un array asociativo con los datos de un autor,
         *               o un array vacío si hay error o no hay autores
         */
        public function todosAutores(){
            $sql = "SELECT * FROM autor";
            $result = $this->conn->query($sql);

            if ($result === false) {
                echo "Error en la consulta: " . $this->conn->error;
                return [];
            }
            $autores = [];
            while ($fila = $result->fetch_assoc()) {
                $autores[] = $fila;
            }
            return $autores;
        }
        /**
         * Consulta todos los libros de un autor específico por su ID
         *
         * @param int $idAutor ID del autor cuyos libros se quieren consultar
         * @return array Retorna un array asociativo con los libros del autor,
         *               o un array vacío si no hay libros o hay error
         */
        public function consultarLibros($idAutor){
            $stmt = $this->conn->prepare("SELECT * FROM libro WHERE id_autor = ?");
            if(!$stmt){
                echo "Error en la preparación: " . $this->conn->error;
                return [];
            }
            $stmt->bind_param("i", $idAutor);
            $stmt->execute();
            $result = $stmt->get_result();
            $libros = [];

            while ($fila = $result->fetch_assoc()) {
                $libros[] = $fila;
            }
            $stmt->close();
            return $libros;
        }
        /**
         * Obtiene todos los libros registrados en la base de datos
         *
         * @return array Retorna un array multidimensional con todos los libros,
         *               cada elemento es un array asociativo con los datos de un libro,
         *               o un array vacío si hay error o no hay libros
         */
        public function todosLibros(){
            $sql = "SELECT * FROM libro";
            $result = $this->conn->query($sql);

            if ($result === false) {
                echo "Error en la consulta: " . $this->conn->error;
                return [];
            }
            $libros = [];
            while ($fila = $result->fetch_assoc()) {
                $libros[] = $fila;
            }
            return $libros;
        }
        /**
         * Consulta los datos de un libro específico por su ID
         *
         * @param int $idLibro ID único del libro a consultar
         * @return array Retorna un array asociativo con los datos del libro encontrado,
         *               o un array vacío si no se encuentra o hay error
         */
        public function consultarDatosLibro($idLibro){
            $stmt = $this->conn->prepare("SELECT * FROM libro WHERE id = ?");
            if(!$stmt){
                echo "Error en la preparación: " . $this->conn->error;
                return [];
            }
            $stmt->bind_param("i", $idLibro);
            $stmt->execute();
            $result = $stmt->get_result();
            $libros = [];

            while ($fila = $result->fetch_assoc()) {
                $libros[] = $fila;
            }
            $stmt->close();
            return $libros;
        }
        //RA06_F
        /**
         * Elimina un autor de la base de datos por su ID
         *
         * @param int $idAutor ID del autor a eliminar
         * @return bool Retorna true si la eliminación fue exitosa, false si hubo error
         */
        public function borrarAutor($idAutor){
            $stmt = $this->conn->prepare("DELETE FROM autor WHERE id = ?");

            if ($stmt === false) {
                echo "Error en prepare: " . $this->conn->error;
                return false;
            }
            $stmt->bind_param("i", $idAutor);
            return $stmt->execute();
        }
        /**
         * Elimina un libro de la base de datos por su ID
         *
         * @param int $idLibro ID del libro a eliminar
         * @return bool Retorna true si la eliminación fue exitosa, false si hubo error
         */
        public function borrarLibro($idLibro){
            $stmt = $this->conn->prepare("DELETE FROM libro WHERE id = ?");

            if ($stmt === false) {
                echo "Error en prepare: " . $this->conn->error;
                return false;
            }
            $stmt->bind_param("i", $idLibro);
            return $stmt->execute();
        }
    }
?>
<html>
    <head>
        <title>EjerciciosT6</title>
        <link href="style/estiloTarea6.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <header>
            <h1>Gestión de Autores</h1>
            <nav>
                <a href="#autores">Consultar Autor</a> |
                <a href="#libros">Consultar Libros por Autor</a> |
                <a href="#datosLibro">Consultar Datos de un Libro</a> |
                <a href="#borrador">Borrar Autor o Libro</a>
            </nav>
        </header>
        <hr>
        <div>
            <h2>Base de datos Libros</h2>
            <?php
            $libros = new Libros();
            $conn = $libros->conexion();
            $autores = $libros->todosAutores();
            $librosList = $libros->todosLibros();
            if(!empty($librosList) || !empty($autores)){
                echo "<table border='1'>";
                echo "<tr><th>ID_Libro</th><th>titulo</th><th>Fecha_Publicacion</th><th>ID_Autor</th><th>Nombre</th><th>Apellidos</th><th>Nacionalidad</th></tr>";
                foreach($librosList as $libro){
                    foreach($autores as $autor){
                        if($libro['id_autor'] == $autor['id']){
                            echo "<tr><td>" . $libro['id'] . "</td><td>" . $libro['titulo'] . "</td><td>" . $libro['f_publicacion'] . "</td><td>" .
                                $libro['id_autor'] . "</td><td>" . $autor['Nombre'] . "</td><td>" . $autor['Apellidos'] . "</td><td>" . $autor['Nacionalidad'] . "</td></tr>";
                        }
                    }
                }
                echo "</table>";
            }else{
                echo "La base de datos está vacía.<br>";
            }
            ?>
        </div>
        <hr>
        <div class="autores" id="autores">
            <h2>Consultar Autor:</h2>
            <form method="POST" action="">
                ID: <input type="number" name="idAutor"><br>
                <input type="submit" value="Consultar">
            </form>
            <?php
            $libros = new Libros();
            $conn = $libros->conexion();
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                if(empty($_POST["idAutor"])){
                    $autores = $libros->todosAutores();
                    if(!empty($autores)){
                        echo "<table border='1'>";
                        echo "<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Nacionalidad</th></tr>";
                        foreach($autores as $autor){
                            echo "<tr><td>" . $autor['id'] . "</td><td>" . $autor['Nombre'] . "</td><td>" .
                                $autor['Apellidos'] . "</td><td>" . $autor['Nacionalidad'] . "</td></tr>";
                        }
                        echo "</table>";
                    }else{
                        echo "No hay autores en la base de datos.<br>";
                    }
                }else {
                    $idAutor = $_POST["idAutor"];
                    $autores = $libros->consultarAutores($idAutor);
                    if (!empty($autores)) {
                        echo "<table border='1'>";
                        echo "<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Nacionalidad</th></tr>";
                        foreach ($autores as $autor) {
                            echo "<tr><td>" . $autor['id'] . "</td><td>" . $autor['Nombre'] . "</td><td>" .
                                $autor['Apellidos'] . "</td><td>" . $autor['Nacionalidad'] . "</td></tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "Autor no encontrado.<br>";
                    }
                }
            }
            ?>
        </div>
        <hr>
        <div class="libros" id="libros">
            <h2>Consultar Libros por Autor:</h2>
            <form method="POST" action="">
                ID Autor: <input type="number" name="idAutorLibro"><br>
                <input type="submit" value="Consultar Libros">
            </form>
            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                if(isset($_POST["idAutorLibro"])){
                    if(empty($_POST["idAutorLibro"])){
                        $librosList = $libros->todosLibros();
                        if(!empty($librosList)){
                            echo "<table border='1'>";
                            echo "<tr><th>ID_Libro</th><th>titulo</th><th>Fecha_Publicacion</th><th>ID_Autor</th></tr>";
                            foreach($librosList as $libro){
                                echo "<tr><td>" . $libro['id'] . "</td><td>" . $libro['titulo'] . "</td><td>" . $libro['f_publicacion'] . "</td><td>" .
                                    $libro['id_autor'] . "</td></tr>";
                            }
                            echo "</table>";
                        }else{
                            echo "No hay libros.<br>";
                        }
                    }else {
                        $idAutorLibro = $_POST["idAutorLibro"];
                        $librosPorAutor = $libros->consultarLibros($idAutorLibro);
                        if (!empty($librosPorAutor)) {
                            echo "<table border='1'>";
                            echo "<tr><th>ID_Libro</th><th>titulo</th><th>Fecha_Publicacion</th><th>ID_Autor</th></tr>";
                            foreach ($librosPorAutor as $libro) {
                                echo "<tr><td>" . $libro['id'] . "</td><td>" . $libro['titulo'] . "</td><td>" . $libro['f_publicacion'] . "</td><td>" .
                                    $libro['id_autor'] . "</td></tr>";
                            }
                            echo "</table>";
                        } else {
                            echo "No se encontraron libros con esa ID del autor.<br>";
                        }
                    }
                }
            }
            ?>
        </div>
        <hr>
        <div class="datosLibro" id="datosLibro">
            <h2>Consultar Datos de un Libro:</h2>
            <form method="POST" action="">
                ID Libro: <input type="number" name="idLibro"><br>
                <input type="submit" value="Consultar Datos">
            </form>
            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                if(isset($_POST["idLibro"])){
                    $idLibro = $_POST["idLibro"];
                    $datosLibro = $libros->consultarDatosLibro($idLibro);
                    if (!empty($datosLibro)) {
                        echo "<table border='1'>";
                        echo "<tr><th>ID_Libro</th><th>titulo</th><th>Fecha_Publicacion</th><th>ID_Autor</th></tr>";
                        foreach ($datosLibro as $libro) {
                            echo "<tr><td>" . $libro['id'] . "</td><td>" . $libro['titulo'] . "</td><td>" . $libro['f_publicacion'] . "</td><td>" .
                                $libro['id_autor'] . "</td></tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "Libro no encontrado.<br>";
                    }
                }
            }
            ?>
        </div>
        <hr>
        <div class="borrador" id="borrador">
            <form method="POST" action="">
                <h2>Borrar Autor o Libro:</h2>
                <select name="borrarOpcion">
                    <option value="borrarAutor">Autor por ID</option>
                    <option value="borrarLibro">Libro por ID</option>
                </select><br>
                ID: <input type="number" name="idBorrar"><br>
                <input type="submit" value="Borrar" name="submitBorrar">
            </form>
            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submitBorrar"])){
                if(isset($_POST["idBorrar"]) && !empty($_POST["idBorrar"])){
                    $idBorrar = $_POST["idBorrar"];
                    $opcion = $_POST["borrarOpcion"] ?? '';

                    if($opcion == 'borrarAutor'){
                        $resultado = $libros->borrarAutor($idBorrar);
                        if($resultado){
                            echo "Autor con ID $idBorrar borrado correctamente.<br>";
                        }else{
                            echo "Error al borrar el autor.<br>";
                        }
                    }elseif($opcion == 'borrarLibro'){
                        $resultado = $libros->borrarLibro($idBorrar);
                        if($resultado){
                            echo "Libro con ID $idBorrar borrado correctamente.<br>";
                        }else{
                            echo "Error al borrar el libro.<br>";
                        }
                    }else{
                        echo "Selecciona una opción válida.<br>";
                    }
                }else{
                    echo "Introduce un ID válido.<br>";
                }
            }
            ?>
        </div>
        <hr>
        <footer>
            <p>&copy; - ManuFer</p>
        </footer>
    </body>
</html>