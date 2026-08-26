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

    public function abrirFormExer8(){
        return view('exer8');
    }
    public function respostaExer8(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $mult = $valor1 * $valor2;
        return view('exer8', ['mult' => $mult]);
    }

    public function abrirFormExer9(){
        return view('exer9');
    }
    public function respostaExer9(Request $request){
        $valor1 = $request->valor1;
        $area = M_PI * ($valor1 ** 2);
        return view('exer9', ['area' => $area]);
    }

    public function abrirFormExer10(){
        return view('exer10');
    }
    public function respostaExer10(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $mult = $valor1 * 2 + 2 * $valor2;
        return view('exer10', ['mult' => $mult]);
    }

    public function abrirFormExer11(){
        return view('exer11');
    }
    public function respostaExer11(Request $request){
        $valor1 = $request->valor1;
        $peri = M_PI * $valor1 * 2;
        return view('exer11', ['peri' => $peri]);
    }

    public function abrirFormExer12(){
        return view('exer12');
    }
    public function respostaExer12(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $elev = $valor1 ** $valor2;
        return view('exer12', ['elev' => $elev]);
    }

    public function abrirFormExer13(){
        return view('exer13');
    }
    public function respostaExer13(Request $request){
        $valor1 = $request->valor1;
        $cent = $valor1 * 100;
        return view('exer13', ['cent' => $cent]);
    }

    public function abrirFormExer14(){
        return view('exer14');
    }
    public function respostaExer14(Request $request){
        $valor1 = $request->valor1;
        $milha = $valor1 * 0.621371;
        return view('exer14', ['milha' => $milha]);
    }

    public function abrirFormExer15(){
        return view('exer15');
    }
    public function respostaExer15(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $imc = $valor1 / $valor2 ** 2;
        return view('exer15', ['imc' => $imc]);
    }

    public function abrirFormExer16(){
        return view('exer16');
    }
    public function respostaExer16(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $desc = 1 - ($valor2 / 100);
        $att = $valor1 * $desc;
        return view('exer16', ['att' => $att]);
    }

    public function abrirFormExer17(){
        return view('exer17');
    }
    public function respostaExer17(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $valor3 = $request->valor3;
        $juros = $valor2 /100;
        $total = $valor1 + ($valor1 * $juros * $valor3);
        return view('exer17', ['total' => $total]);
    }

    public function abrirFormExer18(){
        return view('exer18');
    }
    public function respostaExer18(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $valor3 = $request->valor3;
        $juros = $valor2 /100;
        $total = $valor1 * (1 + $juros) ** $valor3;
        return view('exer18', ['total' => $total]);
    }

    public function abrirFormExer19(){
        return view('exer19');
    }
    public function respostaExer19(Request $request){
        $valor1 = $request->valor1;
        $horas = $valor1 * 24;
        $minu = $valor1 * 1440;
        $seg = $valor1 * 86400;
        return view('exer19', ['horas' => $horas, 'minu' => $minu, 'seg' => $seg]);
    }

    public function abrirFormExer20(){
        return view('exer20');
    }
    public function respostaExer20(Request $request){
        $valor1 = $request->valor1;
        $valor2 = $request->valor2;
        $velo = $valor1 / $valor2;
        return view('exer20', ['velo' => $velo]);
}
