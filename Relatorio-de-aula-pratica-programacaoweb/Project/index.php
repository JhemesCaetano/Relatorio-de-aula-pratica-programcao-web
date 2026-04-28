<?php include('layouts/header.php'); ?>

<div class="container-box">
    <h2>🔮 Descubra seu signo</h2>

    <form method="POST" action="show_zodiac_sign.php">
        <div class="mb-3">
            <input type="date" name="data_nascimento" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-dark w-100">
            Descobrir
        </button>
    </form>
</div>

</body>
</html>