<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExerciciosController extends Controller
{
    public function abrirFormExer1(){
        return view('exer1');
    }
    public function respostaExer1(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $soma = $valor1 + $valor2;
        return view('exer1', ['soma' => $soma]);
    }

    public function abrirFormExer2(){
        return view('exer2');
    }
    public function respostaExer2(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $subt = $valor1 - $valor2;
        return view('exer2', ['subt' => $subt]);
    }

    public function abrirFormExer3(){
        return view('exer3');
    }
    public function respostaExer3(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $mult = $valor1 * $valor2;
        return view('exer3', ['mult' => $mult]);
    }

    public function abrirFormExer4(){
        return view('exer4');
    }
    public function respostaExer4(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        if($valor2 != 0){
            $divi = $valor1 / $valor2;
            return view('exer4', ['divi' => $divi]);
        }
        $erro = "Não é possível dividir por zero!";
        return view('exer4', ['erro' => $erro]);
    }

    public function abrirFormExer5(){
        return view('exer5');
    }
    public function respostaExer5(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $valor3 = $request->valor3;
        $nota = ($valor1 + $valor2 + $valor3)/3;
        return view('exer5', ['nota' => $nota]);
    }

    public function abrirFormExer6(){
        return view('exer6');
    }
    public function respostaExer6(Request $request){
        $valor1 = $request->valor1;
        $temp = ($valor1 * 9/5) + 32;
        return view('exer6', ['temp' => $temp]);
    }

    public function abrirFormExer7(){
        return view('exer7');
    }
    public function respostaExer7(Request $request){
        $valor1 = $request->valor1;
        $temp = ($valor1 - 32) * 5/9;
        return view('exer7', ['temp' => $temp]);
    }
}
