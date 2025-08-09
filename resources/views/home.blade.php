<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campeonato Paulista teste</title>
<!-- Link para css -->
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet">

</head>
<body>
    <div class="header">
        <p>
            <b>Bem vindo(a) ao site do Campeonato Paulista (teste)<br><br>
            Tudo sobre o maior campeonato estadual do Brasil!</b><br>
        </p>
    </div>

    <div class="image-container">
        <p>
            <!-- colocar imagem -->
            <img src="{{ asset('assets/img/campo.jpg') }}" alt="campo" width="700" height="400">
        </p>
    </div>

    <div class="description">
        <p>O <b>Campeonato Paulista de Futebol</b>, mais conhecido como <b>Campeonato Paulista</b> ou ainda <b>Paulistão</b>, 
        é a competição profissional desse esporte no estado de São Paulo. Organizada pela Federação Paulista de Futebol desde 1941,
        é a liga de futebol mais antiga do Brasil, sendo realizada ininterruptamente desde 1902. 
        Teve como primeiro campeão o São Paulo Athletic. Seu atual campeão é o Corinthians, 
        vencedor da edição de 2025, quando conquistou seu trigésimo primeiro título na competição.</p>
    </div>
    
    <div class="button-container">
        <button>
            <a href="{{ url('/formulario') }}" rel="stylesheet">           
                <img src="{{ asset('assets/img/timesp.png') }}" alt="Times">
            </a>
        </button>        
    </div>
</body>
</html>