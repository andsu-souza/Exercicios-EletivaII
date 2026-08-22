@extends('layout')
@section('titulo', 'Exercicio 9')
@section('conteudo')
        <h1>Exercício 9</h1>
        <form method="post" action="\exer9resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o Raio do circulo:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($area)
            <p>A área do circulo é: {{ $area }} </p>
        @endisset
@endsection