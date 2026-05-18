<?php

class ConsStatusProcessamentoRetNFSeChapeco {
    public $status;
    public $motivo;
    public $cStat;
    public $xMotivo;
    public $chave;
    public $serie;
    public $nNF;
    public $nProt;
    public $dhRecbto;
    public $urlImpressao;
    public $xml;

    public static function fromArray(array $dados): self {
        $ret = new self();
        $ret->status       = $dados['status']       ?? null;
        $ret->motivo       = $dados['motivo']        ?? null;
        $ret->cStat        = $dados['cStat']         ?? null;
        $ret->xMotivo      = $dados['xMotivo']       ?? null;
        $ret->chave        = $dados['chave']         ?? null;
        $ret->serie        = $dados['serie']         ?? null;
        $ret->nNF          = $dados['nNF']           ?? null;
        $ret->nProt        = $dados['nProt']         ?? null;
        $ret->dhRecbto     = $dados['dhRecbto']      ?? null;
        $ret->urlImpressao = $dados['urlImpressao']  ?? null;
        $ret->xml          = $dados['xml']           ?? null;
        return $ret;
    }
}
?>
