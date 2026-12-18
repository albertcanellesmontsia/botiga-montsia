<?php

namespace App\Http\Controllers;

use App\Services\Cataleg;
use App\Services\Preus;
use Dompdf\Dompdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use InvalidArgumentException;

class BotigaController extends Controller
{
    public function __construct(
        private Cataleg $cataleg,
        private Preus $preus,
    ) {}

    public function health(): JsonResponse
    {
        return response()->json(['estat' => 'ok']);
    }

    public function productes(Request $request): JsonResponse
    {
        return response()->json($this->cataleg->llistar($request->query('ordre', 'nom')));
    }

    public function producte(int $id): JsonResponse
    {
        $producte = $this->cataleg->buscar($id);

        if ($producte === null) {
            return response()->json(['error' => 'Producte no trobat'], 404);
        }

        return response()->json([...$producte, 'preuAmbIva' => $this->preus->total($producte['preu'])]);
    }

    public function cistella(Request $request): JsonResponse
    {
        try {
            return response()->json(['total' => $this->preus->totalCistella($request->input('productes', []))]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function factura(Request $request): Response
    {
        $productes = $request->input('productes', []);

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('factura', [
            'botiga' => config('pagaments.nom_botiga'),
            'productes' => $productes,
            'total' => $this->preus->totalCistella($productes),
        ])->render());
        $dompdf->render();

        return response($dompdf->output(), 200, ['Content-Type' => 'application/pdf']);
    }
}
