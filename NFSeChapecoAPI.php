<?php

require(__DIR__ . '/Compartilhados/Endpoints.php');
require(__DIR__ . '/Compartilhados/Parametros.php');
require(__DIR__ . '/Compartilhados/Genericos.php');

foreach (glob(__DIR__ . '/Requisicoes/_Genericos/*.php') as $filename) {
    include_once($filename);
}

require_once(__DIR__ . '/Requisicoes/NFSeChapeco/ConsStatusProcessamentoReqNFSeChapeco.php');

require(__DIR__ . '/Retornos/NFSeChapeco/EmitirSincronoRetNFSeChapeco.php');
require(__DIR__ . '/Retornos/NFSeChapeco/ConsStatusProcessamentoRetNFSeChapeco.php');

class NFSeChapecoAPI {

    private $token;
    private $parametros;
    private $endpoints;
    private $genericos;
    private $tpAmb = 1;

    public function __construct() {
        $this->parametros = new Parametros(1);
        $this->endpoints  = new Endpoints;
        $this->genericos  = new Genericos;
        $this->token      = '00000000-0000-0000-0000-000000000000';
    }


    // Esta funcao envia um conteudo para uma URL, em requisicoes do tipo POST
    private function enviaConteudoParaAPI($conteudoAEnviar, $url, $tpConteudo) {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $conteudoAEnviar);

        if ($tpConteudo == 'json')
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'X-AUTH-TOKEN: ' . $this->token, 'tpAmb: ' . $this->tpAmb));
        else if ($tpConteudo == 'xml')
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/xml', 'X-AUTH-TOKEN: ' . $this->token, 'tpAmb: ' . $this->tpAmb));
        else
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/plain', 'X-AUTH-TOKEN: ' . $this->token, 'tpAmb: ' . $this->tpAmb));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result   = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $erroCurl = curl_error($ch);
            return [
                'status' => -1,
                'motivo' => 'Erro de Conexão cURL: ' . $erroCurl,
                'erros'  => []
            ];
        }

        $json_response = json_decode($result, true);

        if ($json_response === null && json_last_error() !== JSON_ERROR_NONE) {
            return [
                'status' => $httpCode,
                'motivo' => 'Erro ao decodificar JSON ou resposta vazia. Raw: ' . $result,
                'erros'  => []
            ];
        }

        return $json_response;
    }


    // Metodos especificos de NFSeChapeco
    public function emitirNFSeChapecoSincrono($conteudo, $tpConteudo, $CNPJ, $IM, $tpAmb, $caminho, $exibeNaTela, $abrirPdfNoNavegador = false) {

        $statusEnvio    = null;
        $statusConsulta = null;
        $motivo         = null;
        $nsNRec         = null;
        $chave          = null;
        $nProt          = null;
        $cStat          = null;
        $erros          = null;
        $urlImpressao   = null;

        $this->genericos->gravarLinhaLog("NFSeChapeco: ", '[EMISSAO_SINCRONA_INICIO]');

        $resposta = $this->emitirDocumento($conteudo, $tpConteudo);

        if (!is_array($resposta) || !isset($resposta['status'])) {
            $statusEnvio = -1;
            $motivo      = isset($resposta['motivo']) ? $resposta['motivo'] : "A API não retornou uma resposta válida.";
        } else {
            $statusEnvio = $resposta['status'];
        }

        if ($statusEnvio == 200 || $statusEnvio == -6) {

            $nsNRec = $resposta['nsNRec'];

            sleep($this->parametros->TEMPO_ESPERA);

            $consStatusProcessamentoReqNFSeChapeco         = new ConsStatusProcessamentoReqNFSeChapeco();
            $consStatusProcessamentoReqNFSeChapeco->CNPJ   = $CNPJ;
            $consStatusProcessamentoReqNFSeChapeco->IM      = $IM;
            $consStatusProcessamentoReqNFSeChapeco->nsNRec  = $nsNRec;
            $consStatusProcessamentoReqNFSeChapeco->tpAmb   = $tpAmb;

            $respostaConsulta = $this->consultarStatusProcessamento($consStatusProcessamentoReqNFSeChapeco);
            $statusConsulta   = $respostaConsulta['status'];

            if ($statusConsulta == 200) {

                $retConsulta = ConsStatusProcessamentoRetNFSeChapeco::fromArray($respostaConsulta);
                $cStat  = $retConsulta->cStat;
                $motivo = $retConsulta->xMotivo;
                $nProt  = $retConsulta->nProt;
                $chave  = $retConsulta->chave;
                $serie  = $retConsulta->serie;
                $nNF    = $retConsulta->nNF;
                $nProt  = $retConsulta->nProt;
                $dhRecbto = $retConsulta->dhRecbto;
                $urlImpressao = $retConsulta->urlImpressao;
                $xml      = $retConsulta->xml;

                if ($cStat == 100 || $cStat == 150) {

                    if (!empty($retConsulta->xml)) {
                        $nomeArquivo = $caminho . $chave . '-NFSeChapeco.xml';
                        $salvou = file_put_contents($nomeArquivo, $retConsulta->xml);

                        if ($salvou === false) {
                            $motivo = 'Nota autorizada, porém não foi possível salvar o XML em: ' . $nomeArquivo;
                        }

                        if ($exibeNaTela) {
                            echo $retConsulta->xml;
                        }
                    } else {
                        $motivo = 'Nota autorizada, porém o XML não veio no retorno da consulta.';
                    }

                    if (!empty($urlImpressao)) {
                        $nomeArquivoPdf = $caminho . $chave . '-NFSeChapeco.pdf';
                        if (!$this->genericos->salvarPdfDaUrl($urlImpressao, $nomeArquivoPdf)) {
                            $this->genericos->gravarLinhaLog("NFSeChapeco: ", 'Nao foi possivel salvar o PDF em: ' . $nomeArquivoPdf);
                        }

                        if ($abrirPdfNoNavegador) {
                            $this->genericos->abrirUrlNoNavegador($urlImpressao);
                        }
                    }
                }

            } else if ($statusConsulta == -2) {

                $cStat  = $respostaConsulta['cStat'];
                $motivo = $respostaConsulta['erro']['xMotivo'];

            } else {
                $motivo = $respostaConsulta['motivo'];
            }

        } else if ($statusEnvio == -7) {

            $motivo = $resposta['motivo'];
            $nsNRec = $resposta['nsNRec'];

        } else if ($statusEnvio == -4 || $statusEnvio == -2) {

            $motivo = $resposta['motivo'];
            $erros  = $resposta['erros'];

        } else if ($statusEnvio == -999 || $statusEnvio == -5) {

            $motivo = isset($resposta['erro']['xMotivo'])
                ? $resposta['erro']['xMotivo']
                : ($resposta['motivo'] ?? 'Erro desconhecido');

        } else {
            try {
                $motivo = $resposta['motivo'];
            } catch (Exception $ex) {
                $motivo = $resposta;
            }
        }

        $emitirSincronoRetNFSeChapeco                 = new EmitirSincronoRetNFSeChapeco();
        $emitirSincronoRetNFSeChapeco->statusEnvio    = $statusEnvio;
        $emitirSincronoRetNFSeChapeco->statusConsulta = $statusConsulta;
        $emitirSincronoRetNFSeChapeco->statusDownload = null; // Não aplicável — download embutido na consulta
        $emitirSincronoRetNFSeChapeco->cStat          = $cStat;
        $emitirSincronoRetNFSeChapeco->chNFSe         = $chave;
        $emitirSincronoRetNFSeChapeco->chDPS          = null; // Não retornado por Chapecó
        $emitirSincronoRetNFSeChapeco->nProt          = $nProt;
        $emitirSincronoRetNFSeChapeco->motivo         = $motivo;
        $emitirSincronoRetNFSeChapeco->nsNRec         = $nsNRec;
        $emitirSincronoRetNFSeChapeco->urlImpressao  = $urlImpressao;
        $emitirSincronoRetNFSeChapeco->erros          = $erros;

        $emitirSincronoRetNFSeChapeco = array_filter((array) $emitirSincronoRetNFSeChapeco);

        $retorno = json_encode($emitirSincronoRetNFSeChapeco, JSON_UNESCAPED_UNICODE);

        $this->genericos->gravarLinhaLog("NFSeChapeco: ", '[JSON_RETORNO]');
        $this->genericos->gravarLinhaLog("NFSeChapeco: ", $retorno);
        $this->genericos->gravarLinhaLog("NFSeChapeco: ", '[EMISSAO_SINCRONA_FIM]');

        return $retorno;
    }


    // Métodos genéricos, compartilhados entre diversas funções
    public function emitirDocumento($conteudo, $tpConteudo) {

        $urlEnvio = $this->endpoints->NFSeChapecoEnvio;

        $this->genericos->gravarLinhaLog("NFSeChapeco", '[ENVIA_DADOS]');
        $this->genericos->gravarLinhaLog("NFSeChapeco", $conteudo);

        $resposta = $this->enviaConteudoParaAPI($conteudo, $urlEnvio, $tpConteudo);

        $this->genericos->gravarLinhaLog("NFSeChapeco", '[ENVIA_RESPOSTA]');
        $this->genericos->gravarLinhaLog("NFSeChapeco", json_encode($resposta));

        return $resposta;
    }

    public function consultarStatusProcessamento($consStatusProcessamentoReq) {

        $urlConsulta = $this->endpoints->NFSeChapecoConsStatusProcessamento;

        $json = json_encode((array) $consStatusProcessamentoReq, JSON_UNESCAPED_UNICODE);

        $this->genericos->gravarLinhaLog("NFSeChapeco: ", '[CONSULTA_DADOS]');
        $this->genericos->gravarLinhaLog("NFSeChapeco: ", $json);

        $resposta = $this->enviaConteudoParaAPI($json, $urlConsulta, 'json');

        $this->genericos->gravarLinhaLog("NFSeChapeco: ", '[CONSULTA_RESPOSTA]');
        $this->genericos->gravarLinhaLog("NFSeChapeco: ", json_encode($resposta));

        return $resposta;
    }
}
?>
