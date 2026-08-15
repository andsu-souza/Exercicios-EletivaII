@extends('layout')
@section('titulo', 'Exercicio 6')
@section('conteudo')
        <h1>Exercício 6</h1>
        <form method="post" action="\exer6resp">
            <div class="mb-3">
                <label for="valor1" class="form-label">Informe o Primeiro Valor</label>
                <input type="number" id="valor1" name="valor1" class="form-control" required="">
            </div>
            
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
        @isset($temp)
            <p>Fahrenheit: {{ $temp }} </p>
        @endisset
@endsection