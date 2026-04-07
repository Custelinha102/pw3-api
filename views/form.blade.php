<head>
<title>Formulário</title>
@vite('resources/css/app.css')
</head>

<body class="bg-gray-200 flex items-center justify-center min-h-screen">

<div class="card">

    <div class="form-area">

        <h2 class="title">Cadastrar</h2>

        <form method="POST" action="/salvar">
        @csrf

        <div class="input-group">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>

            <input type="text" name="nome" placeholder="Nome">
        </div>


        <div class="input-group">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>

            <input type="email" name="email" placeholder="Email">
        </div>

        <div class="input-group">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-10 0v4H6a2 2 0 00-2 2v6a2 2 0 002 2zm3-10V7a3 3 0 016 0v4H9z"/>
            </svg>

    <input type="password" name="password" placeholder="Senha">
</div>


        <div class="input-group">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-10 0v4H6a2 2 0 00-2 2v6a2 2 0 002 2zm3-10V7a3 3 0 016 0v4H9z"/>
            </svg>

    <input type="password" name="password_confirmation" placeholder="Confirme sua senha">
</div>
        
        <div class="centralizar">
            <button type="submit">Cadastrar</button>

            <a href="/login" class="botao-link">Já tenho Login</a>
        </div>


@error('password')
    <span style="color:red">{{ $message }}</span>
@enderror
        
        </form>

    </div>


    <div class="side-area">

        <h3>TO-DO LIST</h3>
        <img src="./images/listimg.png" class="imagemT" alt="">

    </div>

</div>

</body>