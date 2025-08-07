<div class="card text-center col-sm-3 mx-auto m-5">
    <h2><?php echo($productos['tipo_de_producto'])  ?></h2>
    <h4 class="text">$<?php echo($productos['precio'])  ?></h4>
    <img class="img-fluid" src="<?php echo($productos['foto_url'])?>" alt="">
    <p class="m-3">
        <?php echo($productos['detalle'])  ?>
    </p>
</div>