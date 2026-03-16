<?php

echo "<h2>NÍVEL 1: SEM RETORNO E SEM PARÂMETRO</h2>";

// 1. Mensagem de Boas-Vindas
function exibirCabecalho(){
    echo "<h1>Sistema de Gestão Escolar</h1>";
}
exibirCabecalho();


// 2. Log Simples
function logSistema(){
    echo "Log: O sistema iniciou com sucesso em: " . date('d/m/Y') . "<br>";
}
logSistema();


// 3. Divisor Visual
function divisor(){
    echo "<br>";
    for($i=0; $i<50; $i++){
        echo "-";
    }
    echo "<br>";
}
divisor();


// 4. Rodapé Fixo
function exibirCopyright(){
    echo "<br>© 2026 - Desenvolvido por Gabriel Santos de Sandes<br>";
}
exibirCopyright();



echo "<hr><h2>NÍVEL 2: SEM RETORNO E COM PARÂMETROS</h2>";

// 5. Saudação Personalizada
function saudarUsuario($nome){
    echo "Olá, $nome, seja bem-vindo ao painel!<br>";
}
saudarUsuario("Gabriel");


// 6. Cálculo de Área do Triângulo
function areaTriangulo($base, $altura){
    $area = ($base * $altura) / 2;
    echo "A área do triângulo é: $area<br>";
}
areaTriangulo(10, 5);


// 7. Formatação de Moeda
function formatarMoeda($valor){
    $valorFormatado = number_format($valor, 2, ',', '.');
    echo "Valor: R$ $valorFormatado<br>";
}
formatarMoeda(1500);


// 8. Lista de Compras
function listaCompras($itens){
    echo "<ul>";
    foreach($itens as $item){
        echo "<li>$item</li>";
    }
    echo "</ul>";
}

$compras = ["Arroz", "Feijão", "Leite", "Café"];
listaCompras($compras);



echo "<hr><h2>NÍVEL 3: COM RETORNO E SEM PARÂMETRO</h2>";

// 9. Versão do Sistema
function versaoSistema(){
    return "v1.0.2";
}

$versao = versaoSistema();
echo "Versão do sistema: $versao <br>";


// 10. Gerador de Cupom
function gerarCupom(){
    return rand(1000, 9999);
}

$cupom = gerarCupom();
echo "Código promocional: $cupom <br>";


// 11. Status do Banco
function statusBanco(){
    $conexao = true; // simulação
    return $conexao;
}

if(statusBanco()){
    echo "Conectado<br>";
}else{
    echo "Erro<br>";
}


// 12. Configuração Global
function fusoHorario(){
    return date_default_timezone_get();
}

echo "Fuso horário do servidor: " . fusoHorario() . "<br>";



echo "<hr><h2>NÍVEL 4: COM RETORNO E COM PARÂMETROS</h2>";

// 13. Verificação de Idade
function calcularIdade($anoNascimento){
    $anoAtual = date("Y");
    return $anoAtual - $anoNascimento;
}

$idade = calcularIdade(2008);
echo "Você tem $idade anos<br>";


// 14. Calculadora de Desconto
function calcularDesconto($preco, $desconto){
    $valorDesconto = $preco * ($desconto / 100);
    return $preco - $valorDesconto;
}

$novoPreco = calcularDesconto(200, 15);
echo "Preço com desconto: R$ " . number_format($novoPreco,2,",",".") . "<br>";


// 15. Validação de Email
function validarEmail($email){
    return str_contains($email, "@");
}

$email = "teste@email.com";

if(validarEmail($email)){
    echo "Email válido<br>";
}else{
    echo "Email inválido<br>";
}


// 16. Conversão Celsius → Fahrenheit
function celsiusParaFahrenheit($celsius){
    return ($celsius * 9/5) + 32;
}

$temp = celsiusParaFahrenheit(30);
echo "Temperatura em Fahrenheit: $temp °F<br>";

?>