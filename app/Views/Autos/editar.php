<h1>Editar Autos</h1>
<form action="<?= BASE_URL ?>/autos/actualizar/<?= $auto->Id; ?>" method="POST">
    Marca: <input name="marca" value="<?= $auto->Marca; ?>"><br>
    Modelo: <input name="modelo" value="<?= $auto->Modelo; ?>"><br>
    Anio: <input name="anio" value="<?= $auto->anio; ?>"><br>
    Color: <input name="color" value="<?= $auto->color; ?>"><br>
    <button type="submit">Actualizar</button>
</form>
