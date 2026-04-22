<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f8f9fa;
        color: #333;
    }

    .mb-3 {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #495057;
    }

    .form-control {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 1rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    hr {
        border: 0;
        border-top: 1px solid #dee2e6;
        margin: 1.5rem 0;
    }

    input[type="number"],
    input[type="text"] {
        width: calc(50% - 10px);
        margin-right: 10px;
        padding: 0.5rem;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }

    button {
        padding: 0.5rem 1rem;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.15s ease-in-out;
    }

    button:hover {
        background-color: #0056b3;
    }

    input:last-of-type {
        margin-right: 0;
    }
</style>




<div class="mb-3">
    <label>Regla del Sistema:</label>
    <input type="text" id="regla" class="form-control" value="puntos > 500 and pais == 'ES'">
</div>
<hr>
<input type="number" id="puntos" placeholder="Puntos">
<input type="text" id="pais" placeholder="País (Ej: ES)">
<button onclick="enviarSistema()">Ejecutar Inferencia</button>

<script>
async function enviarSistema() {
    const payload = {
        regla: document.getElementById('regla').value,
        puntos: document.getElementById('puntos').value,
        pais: document.getElementById('pais').value,
        suscripcion: 'pro' // fijo para el ejemplo
    };
    const response = await fetch('/evaluar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify(payload)
    });
    const data = await response.json();
    alert(data.resultado || data.error);}
</script>







<!--
<div class="mb-3">
    <label>Regla del Sistema:</label>
    <input type="text" id="regla" class="form-control" value="puntos > 500 and pais == 'ES'">
</div>

<hr>

<input type="number" id="puntos" placeholder="Puntos">
<input type="text" id="pais" placeholder="País (Ej: ES)">
<button onclick="enviarSistema()">Ejecutar Inferencia</button>

<script>
async function enviarSistema() {
    const payload = {
        regla: document.getElementById('regla').value,
        puntos: document.getElementById('puntos').value,
        pais: document.getElementById('pais').value,
        suscripcion: 'pro' // fijo para el ejemplo
    };

    const response = await fetch('/evaluar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify(payload)
    });
    
    const data = await response.json();
    alert(data.resultado || data.error);
}
</script>
-->