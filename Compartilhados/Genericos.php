<?php
class Genericos{

	public function gravarLinhaLog($modelo, $msg){
		$dir = './log/';
		date_default_timezone_set(timezoneId: "America/Sao_Paulo");
		if(!file_exists($dir)) mkdir($dir);
		$arq = fopen($dir.date('Ymd').'.log', 'a+');
		$today = date('Y/m/d H:i:s');
	    $msg = sprintf("[%s][%s]: %s%s", $today, $modelo, $msg, PHP_EOL);
	    fwrite($arq, $msg);
	    fclose($arq);
	}
	
    public function salvaJSON($json, $caminho, $nome){
        $localSalvar = $caminho . $nome . '.json';
		$fp = fopen($localSalvar, 'w+');
		fwrite($fp, json_encode($json));
		fclose($fp);
    }
    
    public function salvaPDF($pdf, $caminho, $nome){
        $localSalvar = $caminho . $nome . '.pdf';
		$fp = fopen($localSalvar, 'w+');
		fwrite($fp, base64_decode($pdf));
		fclose($fp);
    }

    public function salvarPdfDaUrl($url, $caminhoCompleto) {
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $dir = dirname($caminhoCompleto);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $conteudo = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($conteudo === false || $httpCode >= 400) {
            return false;
        }

        return file_put_contents($caminhoCompleto, $conteudo) !== false;
    }
    
    public function salvaXML($xml, $caminho, $nome){
        $localSalvar = $caminho . $nome . '.xml';
		$fp = fopen($localSalvar, 'w+');
		fwrite($fp, $xml);
		fclose($fp);
    }

    public function exibirNaTela($caminho, $nome) {
        $filename = $nome . '.pdf';
		$file = $caminho . $filename;		
		header('Content-type: application/pdf');
		header('Content-Disposition: inline; filename="' . $filename . '"');
		header('Content-Transfer-Encoding: binary');
		header('Content-Length: ' . filesize($file));
		header('Accept-Ranges: bytes');

		@readfile($file);
	}

	public function dhEmiGet() {

		date_default_timezone_set("America/Sao_Paulo");
    	$date = date("Y-m-d");
    	$time = date("H:i:s");
    	$today = $date."T".$time."-03:00";

    	return $today;
	}

	public function abrirUrlNoNavegador($url) {
		if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
			return false;
		}

		if (php_sapi_name() !== 'cli') {
			$urlJs = json_encode($url, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
			echo '<script>window.open(' . $urlJs . ", '_blank');</script>\n";
			return true;
		}

		if (PHP_OS_FAMILY === 'Windows') {
			$cmd = 'cmd /c start "" ' . escapeshellarg($url);
		} elseif (PHP_OS_FAMILY === 'Darwin') {
			$cmd = 'open ' . escapeshellarg($url);
		} else {
			$cmd = 'xdg-open ' . escapeshellarg($url);
		}

		exec($cmd);
		return true;
	}
}
?>