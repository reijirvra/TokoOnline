<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Http; 
 
class RajaOngkirController extends Controller 
{ 
    // ========================= 
    // GET PROVINCES 
    // ========================= 
    public function getProvinces() 
    { 
        $response = Http::withHeaders([ 
            'key' => env('RAJAONGKIR_API_KEY') 
        ])->get(env('RAJAONGKIR_BASE_URL') . '/destination/province'); 
 
        return response()->json($response->json()); 
    }
     // ========================= 
    // GET CITIES 
    // ========================= 
    public function getCities(Request $request) 
{ 
    $search = $request->search; 
 
    $response = Http::withHeaders([ 
        'key' => env('RAJAONGKIR_API_KEY') 
    ])->get( 
        env('RAJAONGKIR_BASE_URL') . '/destination/domestic-destination', 
        [ 
            'search' => $search, 
            'limit' => 50, 
            'offset' => 0 
        ] 
    ); 
 
    return response()->json($response->json()); 
} 
 
    // ========================= 
    // GET COST 
    // ========================= 
  public function getCost(Request $request) 
{ 
    $response = Http::withHeaders([ 
        'key' => env('RAJAONGKIR_API_KEY'), 
        'Content-Type' => 'application/x-www-form-urlencoded' 
    ])->asForm()->post( 
        'https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost', 
        [ 
            'origin' => $request->origin, 
            'destination' => $request->destination, 
            'weight' => $request->weight, 
            'courier' => $request->courier, 
            'price' => 'lowest' 
        ] 
    ); 
 
    return response()->json($response->json()); 
} 
}