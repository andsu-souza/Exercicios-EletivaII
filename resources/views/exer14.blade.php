@extends('layout')
@section('titulo', 'Exercicio 14')
@section('conteudo')
        <h1>Exercício 14</h1>
        <form method="post" action="\exer14resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe a distância em quilometros:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($milha)
            <p>A distancia em milhas é: {{ $milha }} </p>
        @endisset
@endsection