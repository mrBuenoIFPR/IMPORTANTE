<?php 

//menu();

megasena();
function menu(): void {
    
    $cont = true;
    
    do{
        
        print("=========<>=========\nEscolha uma loteria: \n[1] -> Mega sena\n[2] -> Quina\n[0] -> Sair\n=========<>=========\n");
        $opcao = trim(readline("Opção: "));

        
        switch ($opcao)
        {
            case 1:
                print("Mega-sena escolhida\n");
                megasena();
                break;
                
            case 2: 
                print("Quina escolhida\n");
                break;
                
            case 0:
                print("Você escolheu sair\n");
                $cont = false;
                break;

            default:
                print("Opção inválida\n");
                break;
        }
    }while ($cont);
    
}

function megasena() :void
{
    $qtdJogos = readline("Quantos jogos deseja? ");
    $qtdDezenas = readline("Quantas dezenas para cada jogo? ");
    
    $sorteados = [];
    
    while(count($sorteados) < $qtdDezenas)
    {
        $dezenaSorteada = rand(1, 60);
        
        if(!in_array($dezenaSorteada, $sorteados))
        {
            $sorteados[] = $dezenaSorteada;
        }
    }
    sort($sorteados);
    
    print_r($sorteados);
}
