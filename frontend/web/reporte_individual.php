<?php
set_time_limit(360); // Set max execution time 3 minutes.
	//PARA BASE DE DATOS
	require_once '../../common/config/db_pdf.php';

	//PARA PLUGIN TCPDF
	require_once $_SERVER['DOCUMENT_ROOT'].'/frontend/web/plugin/tcpdf/tcpdf.php';
    // require_once Yii::$app->basePath.'/web/plugin/tcpdf/tcpdf.php';
  	//require_once('plugin/tcpdf/tcpdf.php');

		//Revisar existencia del archivo con ese nombre
		// file_exists($modelResultado->getUrl($_POST['filename']));
		//Guardar archivo
		// move_uploaded_file($sourcePath,$targetPath)
		// //Eliminar archivo
		// unlink($this->getPath($filename))

  	// $id_usuario = $_GET['id'];
  	// $id_cliente = '1';
		$cont = 0;
		$val = $_POST['contenido'];


  	$content = '';
		$content .= '<div class="row"> <div class="col-lg-3"> <h2>LLLLLLLLLLLLLL</h2> </div> <div class="col-lg-3"> <h2>6666666666666666</h2> </div> </div>';

	//OBTENCION DE UNA UNICA FILA
  // 	$consulta_usuario = $conn->query("SELECT nombre, apellido FROM usuarios_clientes WHERE id = ".$id_usuario." AND status = 10 LIMIT 1;");
	// $usuario = $consulta_usuario->fetch_row();


	// $content .= '<div>Usuario:'.$usuario[0].' '.$usuario[1].'</div>';

	$content .= '


	<div class="row main_row">
		  <div class="col-lg-12">
		    <div id="prueba2">
		        <div class="invoice-box">
							<table cellspacing="0" cellpadding="0">
			                <tbody>
												<tr class="top">
			                    <td class="title text-left">
			                        <img id="primer_logo" src="/images/clientes/18/logo.jpg?t=1590166092" style="width:100%; max-width:100px;">
			                    </td>
			                    <td class="text-center texto-superior">
			                        <b>Diagnóstico empresarial</b><br>
			                        <p class="subtitulo_tipo mb-0">Reporte personal</p>
			                        <p class="nombre_empresa mb-0">Correduria Publica 42 de Jalisco S.C. </p>
			                        <table class="fechas_encabezado">
			                            <tbody>
																		<tr>
			                                <td class="text-left">Planeación de Enero-2020 al Diciembre-2020</td>
			                                <td class="text-right">22 de mayo del 2020</td>
			                            	</tr>
			                        		</tbody>
															</table>
			                    </td>
			                    <td class="title text-right">
			                        <img id="segundo_logo" src="http://hiker11.com/backend/web/images/logos/frontend/oscuro.jpg?t=1590166092" style="width:100%; max-width:100px;">
			                    </td>
			                	</tr>
			            		</tbody>
								</table>

							<div class="card-header bg-warning">Perfil y resúmen</div>


		        <!-- Cierre invoice-box -->
		        </div>
		    <!-- Cierre Prueba2 -->
		    </div>
			</div>
	</div>';


	//OBTENCION DE MULTIPLES FILAS
	$consulta_usuarios = $conn->query("SELECT nombre, apellido FROM usuarios_clientes WHERE id_cliente = ".$_POST['contenido']." AND status = 10;");
	for ($i = 0; $i < $consulta_usuarios->num_rows; $i++) {
		$usuario_fila = $consulta_usuarios->fetch_row();

		// $content .= '<div>Usuario ('.($i + 1).'):'.$usuario_fila[0].' '.$usuario_fila[1].'</div>';
		$content .= '<h2>LLLLLLLLLLLLLL</h2>';
	}

  	$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

  	$pdf->SetCreator(PDF_CREATOR);
  	$pdf->SetAuthor('Miguel Caro');
  	$pdf->SetTitle('Reporte general personal');

  	$pdf->setPrintHeader(false);
  	$pdf->setPrintFooter(false);
  	$pdf->SetMargins(20, 20, 20, false);
  	$pdf->SetAutoPageBreak(true, 20);
  	$pdf->SetFont('Helvetica', '', 10);
  	$pdf->addPage();

  	$pdf->writeHTML(utf8_encode($content), true, 0, true, 0);

  	$pdf->lastPage();

  	$pdf->output('Reporte.pdf', 'I');

?>
