<?php
include('conexao.php');

$id_paciente = $_POST['id_paciente'];
$id_medico = $_POST['id_medico'];
$data_consulta = $_POST['data_consulta'];
$decricao_sistemas = $_POST['decricao_sistemas'];
$decricao_medico = $_POST['decricao_medico'];
$prescricao = $_POST['prescricao'];
$observacao = $_POST['observacao'];
$data_registro = date("Y-m-d H:i:s");

// Gerenciar o anexo
$anexo_path = null;

if (isset($_FILES['anexo']) && $_FILES['anexo']['error'] == 0) {
    $pasta_destino = "uploads/";
    if (!is_dir($pasta_destino)) {
        mkdir($pasta_destino, 0755, true);
    }

    $nome_arquivo = uniqid() . "_" . basename($_FILES["anexo"]["name"]);
    $caminho_completo = $pasta_destino . $nome_arquivo;

    if (move_uploaded_file($_FILES["anexo"]["tmp_name"], $caminho_completo)) {
        $anexo_path = $caminho_completo;
    } else {
        echo "Erro ao fazer upload do arquivo.";
        exit;
    }
}

$sql = "INSERT INTO prontuario (
    id_paciente, id_medico, data_consulta, data_registro,
    decricao_sistemas, decricao_medico, prescricao, observacao, anexo
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iisssssss",
    $id_paciente, $id_medico, $data_consulta, $data_registro,
    $decricao_sistemas, $decricao_medico, $prescricao, $observacao, $anexo_path
);

if ($stmt->execute()) {
    echo "Prontuário salvo com sucesso!\n";
    echo '<button onclick="window.location.href=\'index.php\'"> Voltar</button>';
} else {
    echo "Erro ao salvar: " . $stmt->error;
    echo '<button onclick="window.location.href=\'index.php\'"> Voltar</button>';
}

$conn->close();
?>
