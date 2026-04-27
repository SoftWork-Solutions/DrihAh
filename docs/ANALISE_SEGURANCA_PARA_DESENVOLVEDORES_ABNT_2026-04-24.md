<div align="center">

NOME DA INSTITUICAO DE ENSINO  
NOME DO CURSO  
NOME DA DISCIPLINA

<br><br><br><br>

NOME DO(A) ALUNO(A)

<br><br><br>

**ANALISE DE PRATICAS DE SEGURANCA PARA DESENVOLVEDORES DE SOFTWARE**  
**ESTUDO DE CASO: PROJETO DRIHAH (LARAVEL)**

<br><br><br><br><br>

CIDADE  
2026

</div>

\newpage

<div align="center">

NOME DO(A) ALUNO(A)

<br><br><br>

**ANALISE DE PRATICAS DE SEGURANCA PARA DESENVOLVEDORES DE SOFTWARE**  
**ESTUDO DE CASO: PROJETO DRIHAH (LARAVEL)**

</div>

<br><br>

Trabalho academico apresentado a disciplina NOME DA DISCIPLINA, do curso NOME DO CURSO, da NOME DA INSTITUICAO DE ENSINO, como requisito parcial para obtencao de nota.

Orientador(a): NOME DO(A) ORIENTADOR(A)

<br><br><br><br>

<div align="center">

CIDADE  
2026

</div>

\newpage

# Resumo

Este trabalho apresenta uma analise tecnica de praticas de seguranca aplicadas no projeto DrihAh, desenvolvido com framework Laravel. O objetivo e avaliar, no contexto de desenvolvimento de software, a adocao das seguintes praticas: validacao de entrada de dados, autenticacao e autorizacao, criptografia, tratamento de erros, uso de dependencias seguras, protecao contra ataques comuns, seguranca no ciclo de vida do software (SDLC Seguro), principio do menor privilegio, revisao de codigo por pares e educacao continua. A metodologia consistiu em revisao direta de codigo-fonte, configuracoes e documentacao interna do repositorio. Como resultado, observou-se bom nivel de maturidade em controles de validacao, autenticacao, CSRF, rate limiting e hash de senhas. Em contrapartida, foram identificadas lacunas em autorizacao granular por papel, exposicao de mensagens tecnicas em erros de interface e ausencia de evidencias de automacao de seguranca no pipeline. Conclui-se que o projeto possui base consistente de seguranca, com oportunidades claras de evolucao para maior aderencia a boas praticas de engenharia segura.

**Palavras-chave:** seguranca de software; Laravel; validacao; autenticacao; SDLC seguro.

\newpage

# Sumario

1. [Introducao](#introducao)  
2. [Metodologia](#metodologia)  
3. [Analise das Praticas de Seguranca](#analise-das-praticas-de-seguranca)  
3.1. [Validacao de Entrada de Dados](#31-validacao-de-entrada-de-dados)  
3.2. [Gerenciamento de Autenticacao e Autorizacao](#32-gerenciamento-de-autenticacao-e-autorizacao)  
3.3. [Criptografia](#33-criptografia)  
3.4. [Tratamento Adequado de Erros](#34-tratamento-adequado-de-erros)  
3.5. [Uso de Bibliotecas e Dependencias Seguras](#35-uso-de-bibliotecas-e-dependencias-seguras)  
3.6. [Protecao Contra Ataques Comuns](#36-protecao-contra-ataques-comuns)  
3.7. [Seguranca no Ciclo de Vida do Software](#37-seguranca-no-ciclo-de-vida-do-software-sdlc-seguro)  
3.8. [Principio do Menor Privilegio](#38-principio-do-menor-privilegio)  
3.9. [Revisao de Codigo e Pares](#39-revisao-de-codigo-e-pares)  
3.10. [Educacao Continua](#310-educacao-continua)  
4. [Consideracoes Finais](#consideracoes-finais)  
5. [Referencias](#referencias)  
6. [Apendice A - Evidencias Tecnicas](#apendice-a---evidencias-tecnicas)

\newpage

# Introducao

A seguranca de software constitui requisito essencial para aplicacoes modernas, especialmente em sistemas que tratam autenticacao de usuarios, dados pessoais e operacoes de negocio. Nesse contexto, este trabalho realiza uma analise aplicada sobre o projeto DrihAh, com foco em identificar praticas de seguranca adotadas na implementacao e em apontar lacunas tecnicas relevantes.

O recorte analitico considera dez eixos fundamentais para desenvolvedores: validacao de dados, autenticacao e autorizacao, criptografia, tratamento de erros, uso de dependencias, protecao contra ataques comuns, SDLC Seguro, menor privilegio, revisao por pares e educacao continua.

# Metodologia

A pesquisa possui natureza qualitativa e exploratoria, baseada em inspeção tecnica do repositorio. Foram avaliados:

- controllers e actions de autenticacao e negocio;
- arquivos de rotas web e API;
- configuracoes de seguranca (Fortify, Sanctum, sessao);
- models e regras de serializacao;
- documentacao interna do projeto.

A classificacao dos achados foi realizada em tres niveis:

- **Aplicado**: pratica identificada de forma objetiva no codigo/configuracao;
- **Parcialmente aplicado**: ha implementacao inicial, mas com lacunas relevantes;
- **Nao identificado**: nao foi encontrada evidencia tecnica suficiente.

# Analise das Praticas de Seguranca

## 3.1 Validacao de Entrada de Dados

**Status:** Aplicado (com melhorias possiveis)

### Evidencias principais
- Arquivo: app/Actions/Fortify/CreateNewUser.php  
- Arquivo: app/Http/Controllers/Financeiro/RecebimentoRecorrenteController.php  
- Arquivo: app/Http/Controllers/ClienteController.php

### Trechos representativos

```php
Validator::make($input, [
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    'password' => $this->passwordRules(),
])->validate();
```

```php
$validated = $request->validate([
    'descricao' => 'required|string|max:255',
    'total' => 'required|numeric|min:0.01',
    'tipo_pagamento' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
    'qtd_parcelas' => 'required|integer|min:1|max:360',
]);
```

```php
$request->merge([
    'telefone' => preg_replace('/\D+/', '', (string) $request->input('telefone')),
]);
```

### Analise
Observa-se validacao consistente com uso de regras de tipo, tamanho, faixa e whitelist. Em alguns fluxos ha saneamento previo da entrada antes da validacao. Como melhoria, recomenda-se consolidar validacoes sensiveis em FormRequest para elevar rastreabilidade e padronizacao.

## 3.2 Gerenciamento de Autenticacao e Autorizacao

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: routes/web.php  
- Arquivo: routes/api.php  
- Arquivo: config/fortify.php

### Trechos representativos

```php
Route::group(['middleware' => ['auth']], function () {
```

```php
})->middleware('auth:sanctum');
```

```php
Features::twoFactorAuthentication([
    'confirm' => true,
    'confirmPassword' => true,
]),
```

### Analise
A autenticacao esta adequadamente estruturada com Fortify/Sanctum e 2FA habilitado. Entretanto, nao foi identificada camada robusta de autorizacao por papel/permissao (Policies/Gates em uso amplo), o que limita controle de acesso fino.

## 3.3 Criptografia

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: app/Actions/Fortify/CreateNewUser.php  
- Arquivo: app/Models/User.php

### Trechos representativos

```php
'password' => Hash::make($input['password']),
```

```php
'password' => 'hashed',
```

```php
protected $hidden = [
    'password',
    'remember_token',
    'two_factor_recovery_codes',
    'two_factor_secret',
];
```

### Analise
As praticas para credenciais estao corretas (hash e ocultacao de campos sensiveis). Contudo, nao foram identificadas evidencias de criptografia aplicada a dados sensiveis de dominio (alem de senha).

## 3.4 Tratamento Adequado de Erros

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: app/Http/Controllers/Financeiro/RecebimentoRecorrenteController.php

### Trecho representativo

```php
} catch (\Exception $e) {
    return back()
        ->withInput()
        ->with('error', 'Erro ao cadastrar recebimento recorrente: ' . $e->getMessage());
}
```

### Analise
Existe captura de excecao e preservacao do contexto do formulario. Entretanto, a exibicao de `$e->getMessage()` pode expor detalhes internos para o usuario final. A boa pratica e retornar mensagem generica na interface e registrar detalhes em log interno.

## 3.5 Uso de Bibliotecas e Dependencias Seguras

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: composer.json  
- Arquivo: package.json

### Analise
Foram identificadas dependencias modernas e consolidadas do ecossistema Laravel. Nao foi identificada evidencia de auditoria automatica recorrente de vulnerabilidades no fluxo de entrega (por exemplo, em pipeline CI/CD).

## 3.6 Protecao Contra Ataques Comuns

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: resources/views/layouts/app.blade.php  
- Arquivo: app/Providers/FortifyServiceProvider.php  
- Arquivo: resources/views/clientes/index.blade.php  
- Arquivo: routes/web.php

### Trechos representativos

```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

```php
RateLimiter::for('login', function (Request $request) {
    return Limit::perMinute(5)->by($throttleKey);
});
```

```php
{{ $cliente->nome }}
```

```php
Route::get('/servicos/{id}/delete', ...)
Route::get('/{id}/delete', ...)
Route::get('/{id}/destroy', ...)
```

### Analise
Foram encontradas medidas importantes contra CSRF, brute force e XSS. Como fragilidade, existem rotas de exclusao via GET, o que diverge de boas praticas de seguranca e semantica HTTP para acoes destrutivas.

## 3.7 Seguranca no Ciclo de Vida do Software (SDLC Seguro)

**Status:** Parcialmente aplicado

### Evidencias principais
- Arquivo: docs/RESUMO_PR_feature-multiplos-servicos-os.md

### Analise
A documentacao interna de PR demonstra preocupacao com revisao tecnica e evolucao de qualidade. Contudo, nao foram encontradas evidencias de controles automatizados de seguranca (SAST/DAST/dependency scanning como gate de merge).

## 3.8 Principio do Menor Privilegio

**Status:** Parcialmente aplicado

### Evidencia principal
- Arquivo: routes/web.php (uso de middleware de autenticacao)

### Analise
A restricao por autenticacao existe, porem sem evidencia de perfis/permissoes granulares para limitar acoes por responsabilidade. Isso reduz aderencia ao principio do menor privilegio.

## 3.9 Revisao de Codigo e Pares

**Status:** Parcialmente aplicado

### Evidencia principal
- Arquivo: docs/RESUMO_PR_feature-multiplos-servicos-os.md

### Analise
Ha indicios de cultura de revisao por meio de documentacao de PR e pontos de atencao. Nao foi identificada evidencia tecnica de obrigatoriedade de aprovacao por pares dentro do repositorio.

## 3.10 Educacao Continua

**Status:** Parcialmente aplicado

### Evidencia principal
- Arquivo: README.md (referencias de estudo e documentacao)

### Analise
Existem referencias a materiais de aprendizagem. Nao foi identificado programa formal de capacitacao continua em seguranca para equipe.

# Consideracoes Finais

A analise aponta que o projeto DrihAh apresenta base solida de seguranca em aspectos essenciais do ecossistema Laravel, principalmente em validacao de entrada, autenticacao, protecao CSRF, rate limiting e tratamento seguro de senhas. Por outro lado, o nivel de maturidade pode ser significativamente ampliado com a implementacao de autorizacao granular, eliminacao de acoes destrutivas via GET, endurecimento de tratamento de erros e formalizacao de praticas de seguranca no ciclo de vida de desenvolvimento.

Como plano de acao prioritario, recomenda-se: (1) migrar exclusoes para metodos HTTP apropriados com validacao de autorizacao; (2) substituir mensagens tecnicas ao usuario por respostas genericas com logs internos; (3) adotar Policies/Gates para recursos criticos; (4) incluir auditoria automatizada de dependencias no pipeline; e (5) estabelecer checklist de seguranca em PR com trilha de educacao continua.

# Referencias

BRASIL. Associacao Brasileira de Normas Tecnicas. **ABNT NBR 6023:2018** - Informacao e documentacao - Referencias - Elaboracao. Rio de Janeiro, 2018.

BRASIL. Associacao Brasileira de Normas Tecnicas. **ABNT NBR 14724:2011** - Informacao e documentacao - Trabalhos academicos - Apresentacao. Rio de Janeiro, 2011.

LARAVEL. **Laravel Documentation**. Disponivel em: https://laravel.com/docs. Acesso em: 24 abr. 2026.

OWASP FOUNDATION. **OWASP Top 10 - 2021**. Disponivel em: https://owasp.org/www-project-top-ten/. Acesso em: 24 abr. 2026.

NATIONAL INSTITUTE OF STANDARDS AND TECHNOLOGY (NIST). **Secure Software Development Framework (SSDF)**. Disponivel em: https://csrc.nist.gov/Projects/ssdf. Acesso em: 24 abr. 2026.

# Apendice A - Evidencias Tecnicas

## A.1 Arquivos principais analisados

- app/Actions/Fortify/CreateNewUser.php
- app/Actions/Fortify/UpdateUserPassword.php
- app/Providers/FortifyServiceProvider.php
- app/Models/User.php
- app/Http/Controllers/ClienteController.php
- app/Http/Controllers/Financeiro/RecebimentoRecorrenteController.php
- routes/web.php
- routes/api.php
- config/fortify.php
- resources/views/layouts/app.blade.php
- composer.json
- package.json
- docs/RESUMO_PR_feature-multiplos-servicos-os.md
- README.md

## A.2 Sintese dos status por criterio

- Validacao de entrada de dados: **Aplicado**
- Autenticacao e autorizacao: **Parcialmente aplicado**
- Criptografia: **Parcialmente aplicado**
- Tratamento adequado de erros: **Parcialmente aplicado**
- Bibliotecas/dependencias seguras: **Parcialmente aplicado**
- Protecao contra ataques comuns: **Parcialmente aplicado**
- SDLC seguro: **Parcialmente aplicado**
- Menor privilegio: **Parcialmente aplicado**
- Revisao de codigo e pares: **Parcialmente aplicado**
- Educacao continua: **Parcialmente aplicado**
