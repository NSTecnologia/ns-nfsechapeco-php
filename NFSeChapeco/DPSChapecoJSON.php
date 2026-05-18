<?php
	class gCBS {
		public $vCBS; //String
	}

	class gIBSMunTot {
		public $vIBSMun; //String
	}

	class gIBSUFTot {
		public $vIBSUF; //String
	}

	class gIBS {
		public $vIBSTot; //String
		public $gIBSUFTot; //gIBSUFTot
		public $gIBSMunTot; //gIBSMunTot
	}

	class totCIBS {
		public $vTotNF; //String
		public $gIBS; //gIBS
		public $gCBS; //gCBS
	}

	class fed {
		public $pCBS; //String
		public $pAliqEfetCBS; //String
	}

	class mun {
		public $pIBSMun; //String
		public $pAliqEfetMun; //String
	}

	class uf {
		public $pIBSUF; //String
		public $pAliqEfetUF; //String
	}

	class valoresIBSCBS {
		public $vBC; //String
		public $uf; //uf
		public $mun; //mun
		public $fed; //fed
	}

	class IBSCBS {
		public $cLocalidadeIncid; //String
		public $xLocalidadeIncid; //String
		public $valoresIBSCBS; //valores
		public $totCIBS; //totCIBS
	}

	class Contato {
		public $Telefone; //String
		public $Email; //String
	}

	class Endereco {
		public $Endereco; //String
		public $Numero; //String
		public $Complemento; //String
		public $Bairro; //String
		public $CodigoMunicipio; //String
		public $Uf; //String
		public $Cep; //String
	}

	class IdentificacaoTomador {
		public $CpfCnpj; //CpfCnpj
	}

	class TomadorServico {
		public $IdentificacaoTomador; //IdentificacaoTomador
		public $RazaoSocial; //String
		public $Endereco; //Endereco
		public $Contato; //Contato
	}

	class CpfCnpj {
		public $Cnpj; // String
		public $Cpf; //String
	} 

	class Prestador {
		public $CpfCnpj; //CpfCnpj
		public $InscricaoMunicipal; //String 

	}

	class Valores {
		public $ValorServicos; //String
		public $ValorDeducoes; //String
		public $ValorPis; //String
		public $ValorCofins; //String
		public $ValorInss; //String
		public $ValorIr; //String
		public $ValorCsll; //String
		public $OutrasRetencoes; //String
		public $ValTotTributos; //String
		public $ValorIss; //String
		public $Aliquota; //String
		public $DescontoIncondicionado; //String
		public $DescontoCondicionado; //String

	}

	class Servico {
		public $Valores; //Valores
		public $IssRetido; //String
		public $ResponsavelRetencao; //String
		public $ItemListaServico; //String
		public $CodigoCnae; //String
		public $Discriminacao; //String
		public $CodigoMunicipio; //String
		public $CodigoPais; //String
		public $ExigibilidadeISS; //String
		public $MunicipioIncidencia; //String
		public $cNBS; //String

	}

	class IdentificacaoRps {
		public $Numero; //String
		public $Serie; //String
		public $Tipo; //String

	}
	
	class RPS {
		public $IdentificacaoRps; //IdentificacaoRps
		public $DataEmissao; //String
		public $Status; //String


	}

	class InfDeclaracaoPrestacaoServico {
		public $IBSCBS; //IBSCBS
		public $Rps; //Rps
		public $Servico; //Servico
		public $Prestador; //Prestador
		public $TomadorServico; //TomadorServico
		public $RegimeEspecialTributacao; //String
		public $OptanteSimplesNacional; //String
		public $IncentivoFiscal; //String
		public $InformacoesComplementares; //String
		public $Competencia; //String
	}

	class infRps {
		public $InfDeclaracaoPrestacaoServico; //InfDeclaracaoPrestacaoServico
	}

	class DPSChapecoJSON {
		public $DPS; //DPS
	}
?>
