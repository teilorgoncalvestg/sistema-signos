<?php include('layouts/header.php'); ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow p-4 text-center">
    <h1 class="mb-4">Descubra seu signo</h1>

    <form method="POST" action="show_zodiac_sign.php">
      <div class="mb-3">
        <label for="data_nascimento" class="form-label">Data de nascimento</label>
        <input 
          type="date" 
          name="data_nascimento" 
          id="data_nascimento" 
          class="form-control" 
          required
        >
      </div>

      <button type="submit" class="btn btn-primary w-100">
        Descobrir
      </button>
    </form>
  </div>
</div>

</body>
</html>