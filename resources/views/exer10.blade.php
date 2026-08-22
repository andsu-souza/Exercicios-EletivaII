@extends('layout')
@section('titulo', 'Exercicio 10')
@section('conteudo')
        <h1>Exercício 10</h1>
        <form method="post" action="\exer10resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe a Largura:</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="valor2" class="form-label">Informe a Altura:</label>
                <input type="number" id="valor2" name="valor2" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($mult)
            <p>O perímetro do retângulo é: {{ $mult }} </p>
        @endisset
@endsection