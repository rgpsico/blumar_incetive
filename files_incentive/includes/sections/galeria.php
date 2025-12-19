<?php

ini_set('display_errors', 1);
error_reporting(~0);

if (isset($_SESSION)) {
} else {
    session_start();
}




echo '

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta name="robots" content="noindex, nofollow">
<title>Image Bank Blumar</title>

<!-- Google Tag Manager - Vini GTM 25-11-2024-->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({\'gtm.start\': 
new Date().getTime(),event:\'gtm.js\'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';j.async=true;j.src=
\'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,\'script\',\'dataLayer\',\'GTM-TPX3NFS\');
</script>
<!-- End Google Tag Manager -->

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/jquery-1.8.2.min.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/ui/jquery.ui.core.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/ui/jquery.ui.widget.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/ui/jquery.ui.position.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/ui/jquery.ui.autocomplete.js"></script>

<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/ui/jquery.ui.accordion.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/jquery/jquery.maskedinput.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/js/jquery.simplemodal.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/util/js/jquery.ui.dialog.js"></script>
<script type="text/javascript" src="https://www.blumar.com.br/_blumarcustomtags/boxover/boxover.js"></script>
 <link rel="icon" href="images/favicon_nacional.png" type="image/png" sizes="16x16">
<script type="text/javascript" src="js/banco_imagem.js?v=1.7"></script>
<script type="text/javascript" src="js/show-layer.js"></script>
<link rel="stylesheet" type="text/css" href="https://www.blumar.com.br/util/css/jquery.ui.autocomplete.css" />
<link rel="stylesheet" type="text/css" href="css/padrao.css?v=1.3">
<style>
.ui-autocomplete         {  margin:  25px 10px 0px 740px;   padding-right: 10px;  background-color:#F6F4E8;   border: solid 1px #C7C7C5;  position:absolute; z-index:4000 !important; }
</style>



</head> ';






echo '<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TPX3NFS"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

 <div id="box_linha_laranja"></div>
 <div id="box_linha_azul">
		 <div id="box_topo_azul"> 
		 <div id="box_logo"><img src="https://www.bebrazildmc.com.br/client_area/images/be_brazil_logo_branco.png"></div> 
		 <div id="box_txt1">PHOTO GALLERY</div> 
         <div id="box_txt2">
               <div id="box_busca_reserva2"><input type="text" id="busca"  name="busca" class="busca-file"  placeholder=" Search Hotels & cities" /></div>
               <div id="box_busca_reserva3"><button type="submit" name="myButton" value="foo"   onClick="javascript:busca_imagem();" ></button></div>
         </div> 
			 <div id="diplay_banco1">
					<div id="miolo_nav">';
require_once 'miolo_navegacao.php';
echo '</div>
			 </div>
		</div>
</div>

 <div id="container">
		<div id="loading"  ><img src="https://www.blumar.com.br/images/site/loadingBar.gif" /></div>
    
		<div id="diplay_banco2">

  <p><strong>Welcome to our Image Bank.</strong></p>

  <p>
    Most images in this bank were provided by the hotels, tourist organizations, and suppliers we work with.
    Our primary objective is to offer you a curated selection of high-quality photos of specific subjects,
    destinations, and hotels. The gallery contains both low-resolution (72 dpi) and high-resolution (300 dpi) images.
  </p>

  <p>The images are divided into two categories:</p>
  <ul>
    <li>Cities &amp; Tours</li>
    <li>Hotels</li>
  </ul>

  <h3>INSTRUCTIONS</h3>

  <p>
    Whenever the author of a photo is informed, <strong>credit must be given</strong> when using that image.
  </p>

  <ol>
    <li>
      Select one of the categories—<em>Hotels</em> or <em>Cities &amp; Tours</em>—and then choose the city.
      Photos are listed alphabetically.
    </li>
    <li>
      Use the search bar to find a specific photo within each city.
      Examples: <code>#cookingclass</code>, <code>#church</code>, <code>#downtown</code>, <code>#pelourinho</code>.
    </li>
    <li>
      After selecting a picture, a new screen will appear where you can choose the desired download size.
    </li>
    <li>
      To download a high-resolution image, click the <em>Original Compressed file</em> option
      and then the <strong>Download</strong> button.  
      Unzip the file before using it.
    </li>
  </ol>

  <h3>QUESTIONS</h3>

  <p>
    If you have any questions about this gallery, please contact our Product Department:
    <a href="mailto:produtos@blumar.com.br">produtos@blumar.com.br</a>.
  </p>

</div>
		
		
 		
		
		
		
		
		</div>
	</div> 
</body>
</html> ';




if (isset($_POST["joga_busca"])) {

    $joga_busca = pg_escape_string($_POST["joga_busca"]);

    echo '<input type="hidden" id="joga_busca" name="joga_busca" value="' . $joga_busca . '">
<script type="text/javascript">
   joga_busca_imagem();
</script> ';
}



if (isset($_POST["joga_cidade_cod10"])) {

    $joga_cidade_cod10 = pg_escape_string($_POST["joga_cidade_cod10"]);

    echo '<input type="hidden" id="joga_cidade_cod10" name="joga_cidade_cod10" value="' . $joga_cidade_cod10 . '">
<script type="text/javascript">
   joga_cidade_cod10();
</script> ';
}



if (isset($_POST["joga_tpmneu_for1"])) {

    $joga_tpmneu_for1 = pg_escape_string($_POST["joga_tpmneu_for1"]);

    echo '<input type="hidden" id="joga_tpmneu_for1" name="joga_tpmneu_for1" value="' . $joga_tpmneu_for1 . '">
<script type="text/javascript">
   joga_tpmneu_for1();
</script> ';
}
