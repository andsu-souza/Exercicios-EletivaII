@extends('layout')
@section('titulo', 'Exercicio 4')
@section('conteudo')
        <h1>Exercício 4</h1>
        <form method="post" action="\exer4resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o Primeiro Valor</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            <div class="mb-3">
                <label for="valor2" class="form-label">Informe o Segundo Valor</label>
                <input type="number" id="valor2" name="valor2" class="form-control" required="">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($divi)
            <p>Divisão: {{ $divi }} </p>
        @endisset
        @isset($erro)
            <p>Erro: {{ $erro }} </p>
        @endisset
@endsection