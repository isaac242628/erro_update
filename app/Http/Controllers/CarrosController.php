<?php

namespace App\Http\Controllers;

use App\Models\Carros;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;


class CarrosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $disponivel = Carros::all();

        $contador = $disponivel->count();

        if ($contador > 0) {
            return response()->json([
                'success' => true,
                'message' => 'Carros disponiveis!',
                'data' => $disponivel,
                'total' => $contador
            ],200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Carros indisponiveis no momento.'
            ],404);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $verificador = Validator::make($request->all(), [
            'modelo' => 'required',
            'marca' => 'required',
            'ano' => 'required',
            'potencia' => 'required'
        ]);

        if ($verificador->fails()) {
            return response()-json([
                'success' => false,
                'message' => 'Erro de cadastro.'
            ], 400);
        }

        $disponivel = Carros::create($request->all());

        if($disponivel){
            return response()->json([
                'success' => true,
                'message' =>'Carro adicionado com sucesso!',
                'data' => $disponivel
            ],201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $disponivel = Carros::find($id);

        if ($disponivel) {
            return response()->json([
                'success' => true,
                'message' => 'Carro encontrado!',
                'data' => $disponivel
            ],200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Nenhum carro cadastrado'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $verificador = Validator::make($request->all(), [
            'modelo' => 'required',
            'marca' => 'required',
            'ano' => 'required',
            'potencia' => 'required'
        ]);

        if($verificador->fails()){
            return response()->json([
                'succcess' => false,
                'message' => 'Registros inválidos',
                'errors' => $verificador->errors()
            ], 400);
        }

        $registroBanco->modelo = $request->modelo;
        $registroBanco->marca = $request->marca;
        $registroBanco->ano = $request->ano;
        $registroBanco->potencia = $request->potencia;

        if($registroBanco->save()){
            return response()->json([
                'success' => true,
                'message' => 'Atualizado com sucesso!',
                'data' => $registroBanco
            ], 200);
        } else{
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carros $id)
    {
        $disponivel = Carros::find($id);

        if(!$disponivel){
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        } elseif ($disponivel->delete()) {
            return response()->json([
                'success' => true,
                'message' => 'Carro exluido com sucesso!'
            ],200);
        } else {
            return response()-json([
                'success' => false,
                'message' => 'Erro ao excluir'
            ],500);
        }
    }
}
