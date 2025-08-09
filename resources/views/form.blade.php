<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela da rodada</title>
</head>
<body style="background-color: #228B22;">
    <div style="font-size: 300%; font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif; color: #ffffffff; text-align: center;">
        <p>
            <b>TIMES</b>
        </p>
    </div>

    

    <p align="center" style="color: rgba(255, 255, 255, 1); font-size: 200%; font-family: 'Lucida Sans Regular'; font-weight: bold;">Partidas</p>
    <table border="1" width="100%">
        <tr>
            <td align="center"> 
                <img src="vaticano.png" alt= "image" height="100" width="100">   
                <img src="vozao.JPG" alt= "image" height="100" width="100"> 
                <img src="churras.JPG" alt= "image" height="100" width="100">                
                <img src="RDR2.png" alt= "image" height="100" width="100"> 
                <img src="btc.jpg" alt= "image" height="100" width="100"> 
            </td>
            <td align="center"> 
                <img src="guit.png" height="100" widght="100">
                <img src="bic.jpg" height="100" widght="100">
                <img src="net1.png" height="100" widght="100">
                <img src="travel.jpg" height="100" widght="100"> 
            </td>
        </tr>
    
    <div style="display: flex; align-items: center; justify-content: flex-start;">
        <button style="border: none; background: none; padding: 0; cursor: pointer; margin-right: 200px;">
            <!-- link para outro site -->
            <a href="{{ url('/') }}" rel="stylesheet">           
                <img src="{{ asset('/img/campo.jpg') }}" alt="Home" width="300" height="300">
            </a>
        </button>
        <button style="border: none; background: none; padding: 0; cursor: pointer; margin-right: 20px;">
            <a href='/partidas'>
                <img src="voltar.png" alt="Partidas" width="300" height="300">
            </a>
        </button>
        <button style="border: none; background: none; padding: 0; cursor: pointer; margin-right: 20px;">
            <a href=https://pt.wikipedia.org/wiki/Campeonato_Paulista_de_Futebol#Campe%C3%B5es>
                <img src="voltar.png" alt="Campeões" width="300" height="300">
            </a>
        </button>
    </div>

<!--<footer style="background-color: #040404; color: white; text-align: center; padding: 10px;">
    <p>&copy; 2024 ETEC</p>
</footer>-->
</body>
</html>