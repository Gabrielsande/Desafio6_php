# 🐘 Funções em PHP — 4 Níveis

> Exercício prático com 16 funções organizadas por nível de complexidade

---

## 📌 Sobre o Projeto

Este projeto demonstra o uso de **funções em PHP** classificadas em 4 níveis, combinando a presença ou ausência de **parâmetros** e **retorno de valor**.

---

## 🧠 Classificação das Funções

| Nível | Parâmetro | Retorno | Descrição |
|-------|-----------|---------|-----------|
| 1     | ❌ Não    | ❌ Não  | Executa uma ação fixa |
| 2     | ✅ Sim    | ❌ Não  | Executa uma ação com dados externos |
| 3     | ❌ Não    | ✅ Sim  | Retorna um valor fixo ou calculado internamente |
| 4     | ✅ Sim    | ✅ Sim  | Recebe dados e retorna um resultado |

---

## 📋 Funções Implementadas

### Nível 1 — Sem Retorno e Sem Parâmetro

| # | Função | O que faz |
|---|--------|-----------|
| 1 | `exibirCabecalho()` | Exibe o título do sistema |
| 2 | `logSistema()` | Exibe log com a data atual |
| 3 | `divisor()` | Imprime uma linha divisória com 50 traços |
| 4 | `exibirCopyright()` | Exibe rodapé fixo com autoria e ano |

---

### Nível 2 — Sem Retorno e Com Parâmetros

| # | Função | Parâmetros | O que faz |
|---|--------|------------|-----------|
| 5 | `saudarUsuario($nome)` | `$nome` | Exibe saudação personalizada |
| 6 | `areaTriangulo($base, $altura)` | `$base`, `$altura` | Calcula e exibe a área do triângulo |
| 7 | `formatarMoeda($valor)` | `$valor` | Formata e exibe valor em R$ |
| 8 | `listaCompras($itens)` | `$itens` (array) | Exibe lista HTML com os itens |

---

### Nível 3 — Com Retorno e Sem Parâmetro

| # | Função | Retorna |
|---|--------|---------|
| 9  | `versaoSistema()` | String com a versão atual (`v1.0.2`) |
| 10 | `gerarCupom()` | Número aleatório entre 1000 e 9999 |
| 11 | `statusBanco()` | `true` ou `false` simulando conexão |
| 12 | `fusoHorario()` | Fuso horário configurado no servidor |

---

### Nível 4 — Com Retorno e Com Parâmetros

| # | Função | Parâmetros | Retorna |
|---|--------|------------|---------|
| 13 | `calcularIdade($anoNascimento)` | `$anoNascimento` | Idade calculada |
| 14 | `calcularDesconto($preco, $desconto)` | `$preco`, `$desconto` | Preço com desconto aplicado |
| 15 | `validarEmail($email)` | `$email` | `true` se contém `@`, `false` caso contrário |
| 16 | `celsiusParaFahrenheit($celsius)` | `$celsius` | Temperatura convertida em °F |

---

## 💡 Exemplos de uso

```php
// Nível 1 — simplesmente chamar
exibirCabecalho();

// Nível 2 — passar dados
areaTriangulo(10, 5);        // A área do triângulo é: 25
formatarMoeda(1500);         // Valor: R$ 1.500,00

// Nível 3 — capturar o retorno
$versao = versaoSistema();   // "v1.0.2"
$cupom  = gerarCupom();      // ex: 4823

// Nível 4 — passar dados e usar o retorno
$idade  = calcularIdade(2008);         // 17 (em 2025)
$preco  = calcularDesconto(200, 15);   // 170.0
$valido = validarEmail("a@b.com");     // true
$tempF  = celsiusParaFahrenheit(30);   // 86
```

---

## ⚙️ Como executar

### Requisitos

- PHP 7.4 ou superior
- Servidor local (XAMPP, Laragon, WAMP) ou servidor embutido do PHP

### Passos

```bash
# Navegue até a pasta do projeto
cd nome-da-pasta

# Inicie o servidor embutido
php -S localhost:8000

# Acesse no navegador
# http://localhost:8000/index.php
```

---

## 📂 Estrutura

```
/
└── index.php   ← Todas as 16 funções organizadas por nível
```

---

> 📝 Exercício de fixação — Funções em PHP por nível de complexidade
