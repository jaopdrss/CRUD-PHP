<?php
// Configurações de conexão de resposta da api
    header("Content-Type: application/json; charset=UTF-8");
    // Permitir acesso de qualquer origem (CORS)
    header("Access-Control-Allow-Origin: *");
    // Permitir métodos HTTP específicos
    header("Access-Control-Allow-Methods: POST, PUT, GET, DELETE");
    // Permitir cabeçalhos específicos
    header("Access-Control-Allow-Headers: Content-Type");
    // Verificar o método HTTP da requisição

    include("conexao.php");
    global $conn;
    $method = $_SERVER['REQUEST_METHOD'];

    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    } else {
        $id = null;
    }

    
    // POST /cliente.php — Cria um novo usuário
    
    if ($method == 'POST'){
        $data = json_decode(file_get_contents("php://input"), true);
        if(isset(
            $data['nome'],
            $data['sobrenome'],
            $data['email'],
            $data['telefone']
        )){
            $nome = $data['nome'];
            $sobrenome = $data['sobrenome'];
            $email = $data['email'];
            $telefone = $data['telefone'];

            $sql = "INSERT INTO usuarios
            (nome, sobrenome, email, telefone)
            VALUES
            ('$nome', '$sobrenome', '$email', '$telefone')";
            $result = mysqli_query($conn, $sql);
            
            if ($result){
                $idCliente = mysqli_insert_id($conn);
                http_response_code(201);
                echo json_encode([
                    'message' => "Cliente criado com sucesso.",
                    'id' => $idCliente
                ], JSON_UNESCAPED_UNICODE);
            }else {
                http_response_code(500);
                echo json_encode(['error' => 'Erro ao criar cliente.'], JSON_UNESCAPED_UNICODE);
            }
            
        }else {
            http_response_code(400);
            echo json_encode(['error' => 'Todos os campos são obrigatórios.'], JSON_UNESCAPED_UNICODE);
            exit();
        }
    }

    
    // GET /cliente.php — Retorna todos os usuários
    
    if($method == 'GET' && $id == null){
        $sql = "SELECT * FROM usuarios";
        $result = mysqli_query($conn, $sql);

        $clientes = [];
        while($cliente = mysqli_fetch_assoc($result)){
            $clientes[] = $cliente;
        }
        http_response_code(200);
        echo json_encode($clientes, JSON_UNESCAPED_UNICODE);
        exit();
    }

    
    // GET /cliente.php?id=1 — Retorna um usuário pelo ID
    
    if($method == 'GET' && $id != null){

        $sql = "SELECT * FROM usuarios WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);

        // Verifica se o usuário existe no banco
        if(mysqli_num_rows($result) == 0){
            http_response_code(404);
            echo json_encode(['error' => 'Usuário não encontrado.'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $cliente = mysqli_fetch_assoc($result);
        http_response_code(200);
        echo json_encode($cliente, JSON_UNESCAPED_UNICODE);
        exit();
    }

    
    // PUT /cliente.php?id=1 — Atualiza um usuário pelo ID
    
    if($method == 'PUT'){

        // Valida se o ID foi informado na URL
        if($id == null){
            http_response_code(400);
            echo json_encode(['error' => 'ID obrigatório.'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        // Verifica se o usuário existe no banco
        $check = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$id'");
        if(mysqli_num_rows($check) == 0){
            http_response_code(404);
            echo json_encode(['error' => 'Usuário não encontrado.'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $data = json_decode(file_get_contents("php://input"), true);
        if(isset(
            $data['nome'],
            $data['sobrenome'],
            $data['email'],
            $data['telefone']
        )){
            $nome = $data['nome'];
            $sobrenome = $data['sobrenome'];
            $email = $data['email'];
            $telefone = $data['telefone'];

            $sql = "UPDATE usuarios SET
                nome = '$nome',
                sobrenome = '$sobrenome',
                email = '$email',
                telefone = '$telefone'
            WHERE id = '$id'";
            $result = mysqli_query($conn, $sql);

            if($result){
                http_response_code(200);
                echo json_encode(['message' => 'Usuário atualizado com sucesso.'], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Erro ao atualizar usuário.'], JSON_UNESCAPED_UNICODE);
            }

        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Todos os campos são obrigatórios.'], JSON_UNESCAPED_UNICODE);
            exit();
        }
    }

    
    // DELETE /cliente.php?id=1 — Remove um usuário pelo ID
    
    if($method == 'DELETE'){

        // Valida se o ID foi informado na URL
        if($id == null){
            http_response_code(400);
            echo json_encode(['error' => 'ID obrigatório.'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        // Verifica se o usuário existe no banco
        $check = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = '$id'");
        if(mysqli_num_rows($check) == 0){
            http_response_code(404);
            echo json_encode(['error' => 'Usuário não encontrado.'], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $sql = "DELETE FROM usuarios WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);

        if($result){
            http_response_code(200);
            echo json_encode(['message' => 'Usuário deletado com sucesso.'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao deletar usuário.'], JSON_UNESCAPED_UNICODE);
        }
    }
?>
