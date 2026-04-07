<head>
<title>To Do List</title>
@vite('resources/css/app.css')
</head>

<h2>To Do List</h2>

<form method="POST" action="/tarefas/criar">
@csrf

<input type="hidden" name="user_id" value="{{$user_id}}">

<input type="text" name="titulo" placeholder="Nova tarefa" class="inputTarefa">

<button type="submit" class="botaoCriar">Criar</button>

</form>

<hr>

@foreach($tarefas as $t)

<div class="tarefa">

<p>{{$t->titulo}}</p>

<form method="POST" action="/tarefas/status/{{$t->id}}">
@csrf

<select name="status" onchange="this.form.submit()">

<option value="nula" {{$t->status=='nula'?'selected':''}}>Nula</option>

<option value="em andamento" {{$t->status=='em andamento'?'selected':''}}>Em andamento</option>

<option value="concluida" {{$t->status=='concluida'?'selected':''}}>Concluída</option>

</select>

</form>

<a href="/tarefas/excluir/{{$t->id}}">
<button class="botaoExcluir">Excluir</button>
</a>

</div>

@endforeach