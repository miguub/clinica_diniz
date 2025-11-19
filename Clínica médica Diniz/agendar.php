<?php
// Configuração da conexão
$host = "localhost";
$user = "root";     // ajuste se tiver outro usuário
$pass = "";         // coloque a senha do seu MySQL
$db   = "clinica_diniz";

// Criar conexão
$conn = new mysqli($host, $user, $pass, $db);

// Checar conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Receber dados do formulário
$specialty = $_POST['specialty'] ?? '';
$date      = $_POST['date'] ?? '';
$time      = $_POST['time'] ?? '';

// Validar campos
if (!empty($specialty) && !empty($date) && !empty($time)) {
    $stmt = $conn->prepare("INSERT INTO consultas (especialidade, data_consulta, horario) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $specialty, $date, $time);

    if ($stmt->execute()) {
        echo "<script>alert('Consulta agendada com sucesso!'); window.location.href='index.html';</script>";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Por favor, preencha todos os campos.";
}

$conn->close();
?>
