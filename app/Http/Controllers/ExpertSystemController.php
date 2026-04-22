<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\ExpressionLanguage\ExpressionLanguage;

class ExpertSystemController extends Controller
{
    public function evaluate(Request $request)
    {
        $expressionLanguage = new ExpressionLanguage();

        // La regla 
        $reglaVip = 'puntos > 500 and (pais == "ES" or suscripcion == "pro")';

        
        $datosUsuario = [
            'puntos'      => (int) $request->input('puntos'),
            'pais'        => $request->input('pais'),
            'suscripcion' => $request->input('suscripcion'),
        ];

        try {
            //metodo evaluate procesa la regla con los datos
            $esVip = $expressionLanguage->evaluate($reglaVip, $datosUsuario);

            return response()->json([
                'resultado' => $esVip ? '¡Usuario VIP detectado!' : 'Usuario estándar.',
                'es_vip'    => $esVip
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en la regla: ' . $e->getMessage()], 400);
        }
    }
}


















/*use RulerZ\RulerZ;
use RulerZ\Compiler\EvalCompiler;
use RulerZ\Target\Native\Native;

$rulerz = new RulerZ(
    new EvalCompiler(),
    [new Native()] // Indica que trabajaremos con objetos/arrays nativos de PHP
);

// Definición de la regla (puedes guardarla en una BD)
$reglaVip = 'puntos > 500 AND (pais == "ES" OR suscripcion == "pro")';

// Nuestros datos (Hechos)
$usuarios = [
    ['puntos' => 600, 'pais' => 'ES', 'suscripcion' => 'free'],
    ['puntos' => 100, 'pais' => 'MX', 'suscripcion' => 'pro'],
];

// El motor filtra automáticamente quién cumple la regla
$vips = $rulerz->filter($usuarios, $reglaVip); */