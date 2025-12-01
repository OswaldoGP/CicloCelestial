<?php include 'header.php'; ?>

<style>
    body {
        background: #0b0f19;
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
    }

    .card-contenedor {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #7d30ff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 0 20px #7d30ff;
        backdrop-filter: blur(10px);
    }

    h1 {
        text-shadow: 0 0 12px #c280ff;
    }

    label {
        font-weight: bold;
    }

    .btn-ciclo {
        width: 100%;
        font-size: 18px;
        font-weight: bold;
        border-radius: 12px;
        background: #7d30ff;
        border: none;
        transition: 0.3s;
    }
    .btn-ciclo:hover {
        background: #a570ff;
        transform: scale(1.05);
        box-shadow: 0 0 15px #be8cff;
    }

</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card-contenedor col-md-8 text-center">

        <h1>🌌 Maestro del Ciclo Celestial 🌌</h1>
        <hr style="border-color:#7d30ff;">

        <p><strong>
        En una aldea lejana, cada año era guiado por un Elemento Celestial que influía en las
        cosechas, el clima y el destino de sus habitantes.  
        Los elementos siguen un ciclo perfecto de 5 fuerzas:  
        **Madera → Fuego → Tierra → Metal → Agua**, cada uno de 2 años consecutivos.
        </strong></p>

        <form action="logica.php" method="post">

            <label for="anio">✨ Ingresa tu año para conocer tu elemento ✨</label>
            <input type="number" class="form-control mt-3 mb-3" id="anio" name="anio" required
                   placeholder="Ejemplo: 2024">

            <button class="btn-ciclo mt-2">Calcular Elemento</button>

        </form>

    </div>
</div>

<?php include 'footer.php'; ?>
