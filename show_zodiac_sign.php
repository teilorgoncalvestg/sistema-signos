<?php include('layouts/header.php'); ?>

<?php
$data_nascimento = $_POST['data_nascimento'] ?? null;
$signos = simplexml_load_file("signos.xml");

$signoEncontrado = null;

if ($data_nascimento) {
    $data = new DateTime($data_nascimento);
    $diaMesNascimento = $data->format('m-d');

    foreach ($signos->signo as $signo) {
        $inicio = DateTime::createFromFormat('d/m', (string)$signo->dataInicio)->format('m-d');
        $fim = DateTime::createFromFormat('d/m', (string)$signo->dataFim)->format('m-d');

        if ($inicio <= $fim) {
            if ($diaMesNascimento >= $inicio && $diaMesNascimento <= $fim) {
                $signoEncontrado = $signo;
                break;
            }
        } else {
            if ($diaMesNascimento >= $inicio || $diaMesNascimento <= $fim) {
                $signoEncontrado = $signo;
                break;
            }
        }
    }
}
?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card resultado-card shadow p-5 text-center">

    <?php if ($signoEncontrado): ?>

      <?php 
      $nomeSigno = strtolower((string)$signoEncontrado->signoNome);

      $nomeSigno = str_replace(
        ['á','ã','â','à','é','ê','í','ó','ô','õ','ú','ç'],
        ['a','a','a','a','e','e','i','o','o','o','u','c'],
        $nomeSigno
      );

      $imagem = "assets/imgs/signos/" . $nomeSigno . ".png";
      ?>

      <img src="<?php echo $imagem; ?>" class="signo-img" alt="<?php echo $signoEncontrado->signoNome; ?>">

      <h1><?php echo $signoEncontrado->signoNome; ?></h1>

      <p class="mt-4"><?php echo $signoEncontrado->descricao; ?></p>

    <?php else: ?>

      <h1>Erro</h1>
      <p>Não foi possível identificar o signo.</p>

    <?php endif; ?>

    <a href="index.php" class="btn btn-light mt-4">Voltar</a>
  </div>
</div>

</body>
</html>