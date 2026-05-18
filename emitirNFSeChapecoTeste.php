<?php
require_once(__DIR__ . '/NFSeChapecoAPI.php');
require_once(__DIR__ . '/NFSeChapeco/DPSChapecoJSON.php');

$NFSeChapecoAPI = new NFSeChapecoAPI();

// 1. Dados do RPS
$identRps = new IdentificacaoRps();
$identRps->Numero = "1";
$identRps->Serie  = "2";
$identRps->Tipo   = "1";

$rps = new Rps();
$rps->IdentificacaoRps = $identRps;
$rps->DataEmissao      = "2026-05-14";
$rps->Status           = "1";

// 2. Serviço e Valores (Incluindo os campos null do seu TXT)
$valores = new Valores();
$valores->ValorServicos          = "1.00";
$valores->ValorDeducoes          = null; // Presente no TXT [cite: 3]
$valores->ValorPis               = null; // Presente no TXT [cite: 3]
$valores->ValorCofins            = null; // Presente no TXT [cite: 4]
$valores->ValorInss              = null; // Presente no TXT [cite: 4]
$valores->ValorIr                = null; // Presente no TXT [cite: 4]
$valores->ValorCsll              = null; // Presente no TXT [cite: 4]
$valores->OutrasRetencoes        = null; // Presente no TXT [cite: 4]
$valores->ValTotTributos         = "0.00";
$valores->ValorIss               = "0.04";
$valores->Aliquota               = "4.0000";
$valores->DescontoIncondicionado = "0.00";
$valores->DescontoCondicionado   = "0.00";

$servico = new Servico();
$servico->Valores             = $valores;
$servico->IssRetido           = "2";
$servico->ResponsavelRetencao = "1";
$servico->ItemListaServico    = "14.05";
$servico->CodigoCnae          = "2539001";
$servico->Discriminacao       = "Descricao do servico de exemplo";
$servico->CodigoMunicipio     = "2925808";
$servico->CodigoPais          = null; // Presente no TXT [cite: 7]
$servico->ExigibilidadeISS    = "1";
$servico->MunicipioIncidencia = "4204202";
$servico->cNBS                = null; // Presente no TXT [cite: 7]

// 3. Prestador
$prestador = new Prestador();
$prestador->CpfCnpj = new CpfCnpj();
$prestador->CpfCnpj->Cnpj      = "00000000000000";
$prestador->CpfCnpj->Cpf       = null; // Presente no TXT [cite: 8]
$prestador->InscricaoMunicipal = "00000";

// 4. Tomador (Ajustado para incluir Cpf null e campos de endereço)
$tomador = new TomadorServico();
$tomador->IdentificacaoTomador = new IdentificacaoTomador();
$tomador->IdentificacaoTomador->CpfCnpj = new CpfCnpj();
$tomador->IdentificacaoTomador->CpfCnpj->Cnpj = "00000000000001";
$tomador->IdentificacaoTomador->CpfCnpj->Cpf  = null; // Presente no TXT 
$tomador->RazaoSocial = "TOMADOR EXEMPLO LTDA";

$endereco = new Endereco();
$endereco->Endereco        = "RUA EXEMPLO";
$endereco->Numero          = "000";
$endereco->Complemento     = null; // Presente no TXT [cite: 11]
$endereco->Bairro          = "BAIRRO EXEMPLO";
$endereco->CodigoMunicipio = "0000000";
$endereco->Uf              = "SC";
$endereco->Cep             = "00000000";

$tomador->Endereco = $endereco;
$tomador->Contato  = null; // Presente no TXT [cite: 12]

// 5. Montagem do InfDeclaracaoPrestacaoServico
$InfDeclaracaoPrestacaoServico = new InfDeclaracaoPrestacaoServico();
$InfDeclaracaoPrestacaoServico->IBSCBS                    = null; // Obrigatório conforme seu TXT 
$InfDeclaracaoPrestacaoServico->Rps                       = $rps;
$InfDeclaracaoPrestacaoServico->Servico                   = $servico;
$InfDeclaracaoPrestacaoServico->Prestador                 = $prestador;
$InfDeclaracaoPrestacaoServico->TomadorServico            = $tomador;
$InfDeclaracaoPrestacaoServico->RegimeEspecialTributacao  = null; // Presente no TXT [cite: 13]
$InfDeclaracaoPrestacaoServico->OptanteSimplesNacional    = "2";
$InfDeclaracaoPrestacaoServico->IncentivoFiscal           = "2";
$InfDeclaracaoPrestacaoServico->InformacoesComplementares = "Informacao complementar de exemplo";
$InfDeclaracaoPrestacaoServico->Competencia               = "2026-03-15";

// 6. Estrutura de Envelope (Ajuste para o padrão DPS -> infDPS)
$dpsWrapper = new stdClass();
$dpsWrapper->InfDeclaracaoPrestacaoServico = $InfDeclaracaoPrestacaoServico; 

$dadosEnvio = new stdClass();
$dadosEnvio->Rps   = $dpsWrapper; 

// Geração do JSON
$conteudoJSON = json_encode($dadosEnvio, JSON_UNESCAPED_UNICODE);

// Envio para a API
$retorno = $NFSeChapecoAPI->emitirNFSeChapecoSincrono(
    $conteudoJSON,
    'json',
    '00000000000000',
    '00000',
    2,
    __DIR__ . '/Notas/',
    false,
    true  // abre o PDF (urlImpressao) em nova guia do navegador padrão
);

echo $retorno;